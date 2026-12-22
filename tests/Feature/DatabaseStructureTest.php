<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\TestResponse;
use Laravel\Sanctum\Sanctum;
use Modules\Cart\Models\CartMenu;
use Modules\Menu\Database\Seeders\MenuDatabaseSeeder;
use Modules\Menu\Models\Menu;
use Modules\Order\Models\SavedCard;
use Modules\Store\Models\CafeSetting;
use Modules\Store\Models\DiningTable;
use Modules\User\Models\User;
use Tests\TestCase;

class DatabaseStructureTest extends TestCase
{
    use RefreshDatabase;

    private function graphql(string $query): TestResponse
    {
        return $this->postJson('/graphql', ['query' => $query])->assertOk();
    }

    public function test_menu_listing_keeps_the_fields_the_website_reads(): void
    {
        $this->seed(MenuDatabaseSeeder::class);

        $this->graphql('{ menuListing(input: {keyword: "pizza"}) { menu_id menu_name menu_description menu_price_cents menu_image menu_image_thumb menu_type } }')
            ->assertJsonMissingPath('errors')
            ->assertJsonCount(2, 'data.menuListing')
            ->assertJsonPath('data.menuListing.0.menu_name', 'Margherita Pizza')
            ->assertJsonPath('data.menuListing.0.menu_price_cents', 2490)
            ->assertJsonPath('data.menuListing.0.menu_type', 'PIZZA');
    }

    public function test_menu_items_can_be_created_updated_and_deleted(): void
    {
        $create = 'mutation { createMenu(input: {menu_name: "Tart", menu_slug: "tart", menu_type: DESSERT, menu_price_cents: 900, menu_status: ACTIVE}) { status message } }';
        $this->graphql($create)->assertJsonPath('data.createMenu.status', true);

        $menu = Menu::sole();
        $this->assertSame('dessert', $menu->menu_type);

        $this->graphql("mutation { updateMenu(menu_id: {$menu->id}, input: {menu_id: {$menu->id}, menu_slug: \"tart\", menu_price_cents: 950}) { status } }")
            ->assertJsonPath('data.updateMenu.status', true);
        $this->assertSame(950, $menu->refresh()->price_sen);
        $this->assertSame('Tart', $menu->name);

        $this->graphql("mutation { deleteMenu(menu_id: {$menu->id}) { status } }")
            ->assertJsonPath('data.deleteMenu.status', true);
        $this->assertSoftDeleted($menu);

        // The slug is free again.
        $this->graphql($create)->assertJsonPath('data.createMenu.status', true);
    }

    public function test_iced_costs_extra_only_on_items_sold_hot_or_iced(): void
    {
        $this->seed(MenuDatabaseSeeder::class);
        Sanctum::actingAs($user = User::factory()->create());

        $latte = Menu::where('slug', 'caffe-latte')->sole();
        $milo = Menu::where('slug', 'iced-milo')->sole();
        $add = fn (Menu $menu, string $extra = '') => $this->graphql(
            "mutation { addToCart(input: {menu_id: {$menu->id}, quantity: 1 {$extra}}) { status } }"
        );

        $add($latte)->assertJsonPath('errors.0.extensions.validation.temperature.0', 'Please choose hot or iced.');
        $add($latte, 'temperature: HOT');
        $add($latte, 'temperature: ICED');
        $add($latte, 'temperature: ICED');
        $add($milo);

        $totals = CartMenu::orderBy('id')->get()->map->total_price->all();
        $this->assertEquals([9.90, 21.80, 7.90], $totals);

        // Emptying the cart keeps the cart row.
        $line = CartMenu::first();
        $this->graphql("mutation { updateCartItem(input: {id: {$line->id}, quantity: 0}) { status } }")
            ->assertJsonPath('data.updateCartItem.status', true);
        $this->graphql('{ cartListing(first: 10) { data { cart_id quantity total_price menu { menu_name } user { id } } } }')
            ->assertJsonMissingPath('errors')
            ->assertJsonCount(2, 'data.cartListing.data');
        $user->cart->items->each->delete();
        $this->assertNotNull($user->cart()->first());
    }

    public function test_register_login_and_verify_with_a_hashed_code(): void
    {
        $register = fn (string $email) => $this->graphql(
            'mutation { register(input: {name: "Ana", email: "'.$email.'", password: "secret123", password_confirmation: "secret123", phone_code: "+60", phone_number: "121234567"}) { status } }'
        );
        $register('ana@example.com')->assertJsonPath('data.register.status', true);
        $register('other@example.com')->assertJsonStructure(['errors' => [['extensions' => ['validation' => ['phone_number']]]]]);

        $this->graphql('mutation { login(input: {email: "ana@example.com", password: "secret123"}) { token } }')
            ->assertJsonMissingPath('errors');

        $user = User::sole();
        Sanctum::actingAs($user);
        $code = $this->graphql('mutation { sendEmailVerification { data } }')->json('data.sendEmailVerification.data.code');
        $this->assertNotSame($code, $user->verificationCodes()->sole()->code_hash);

        $this->graphql('mutation { verifyEmail(input: {code: "000000"}) { status } }')->assertJsonStructure(['errors']);
        $this->assertSame(1, $user->verificationCodes()->sole()->attempts);

        $this->graphql('mutation { verifyEmail(input: {code: "'.$code.'"}) { status } }')
            ->assertJsonPath('data.verifyEmail.status', true);
        $this->assertNotNull($user->refresh()->email_verified_at);
    }

    public function test_a_verification_code_stops_working_after_five_wrong_tries(): void
    {
        Sanctum::actingAs(User::factory()->create());
        $code = $this->graphql('mutation { sendPhoneVerification { data } }')->json('data.sendPhoneVerification.data.code');

        foreach (range(1, 5) as $try) {
            $this->graphql('mutation { verifyPhone(input: {code: "000000"}) { status } }');
        }

        $this->graphql('mutation { verifyPhone(input: {code: "'.$code.'"}) { status } }')->assertJsonStructure(['errors']);
    }

    public function test_base_rows_and_defaults(): void
    {
        $this->assertSame(100, CafeSetting::sole()->iced_extra_sen);
        $this->assertDatabaseCount('opening_hours', 7);
        $this->assertSame(40, strlen(DiningTable::create(['label' => '1'])->qr_token));

        $card = User::factory()->create()->savedCards()->create([
            'gateway' => 'test', 'gateway_token' => 'tok_1', 'last_four' => '4242', 'exp_month' => 1, 'exp_year' => 2030,
        ]);
        $this->assertSame('tok_1', SavedCard::find($card->id)->gateway_token);
        $this->assertStringNotContainsString('tok_1', $card->getRawOriginal('gateway_token'));
    }
}
