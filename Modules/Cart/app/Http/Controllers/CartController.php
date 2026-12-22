<?php

namespace Modules\Cart\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Modules\Cart\Http\Requests\AddToCartRequest;
use Modules\Cart\Http\Requests\RemoveFromCartRequest;
use Modules\Cart\Http\Requests\UpdateCartItemRequest;
use Modules\Cart\Models\Cart;
use Modules\Cart\Models\CartMenu;
use Modules\Menu\Enums\Temperature;
use Modules\Menu\Enums\TemperatureOption;
use Modules\Menu\Models\Menu;
use Modules\User\Models\User;

class CartController extends Controller
{
    public function cartListing()
    {
        return CartMenu::query();
    }

    public function cartDetails(Request $request)
    {
        $cart = $this->activeCart($this->authenticatedUser());

        return $cart->items()
            ->with('menu')
            ->where('cart_items.id', $request->cartId)
            ->firstOrFail();
    }

    public function addToCart(AddToCartRequest $request)
    {
        $data = $request->validated();

        $user = $this->authenticatedUser();
        $menu = Menu::findOrFail($data['menu_id']);
        $cart = $this->activeCart($user);

        $temperature = $this->temperatureFor($menu, $data['temperature'] ?? null);

        $item = $cart->items()
            ->where('menu_item_id', $menu->id)
            ->where('temperature', $temperature)
            ->first();

        if ($item) {
            $item->increment('quantity', $data['quantity']);
        } else {
            $cart->items()->create([
                'menu_item_id' => $menu->id,
                'temperature' => $temperature,
                'quantity' => $data['quantity'],
            ]);
        }

        return [
            'status' => true,
            'message' => 'Item added to cart.',
            'data' => $cart
        ];
    }

    public function updateCartItem(UpdateCartItemRequest $request)
    {
        $data = $request->validated();

        $cart = $this->activeCart($this->authenticatedUser());
        $item = $cart->items()->where('id', $data['id'])->firstOrFail();
        $item->update(['quantity' => $data['quantity']]);

        if ($data['quantity'] == 0) {
            $item->delete();
        }

        return [
            'status' => true,
            'message' => 'Cart item updated.',
            'data' => $cart
        ];
    }

    public function removeFromCart(RemoveFromCartRequest $request)
    {
        $data = $request->validated();

        $cart = $this->activeCart($this->authenticatedUser());
        $cart->items()->where('id', $data['id'])->delete();

        return [
            'status' => true,
            'message' => 'Item removed from cart.',
        ];
    }

    protected function authenticatedUser(): User
    {
        $user = auth()->user();

        if (! $user) {
            throw ValidationException::withMessages([
                'auth' => ['You must be logged in to manage your cart.'],
            ]);
        }

        return $user;
    }

    protected function activeCart(User $user): Cart
    {
        return Cart::firstOrCreate(['user_id' => $user->id]);
    }

    /** Fixed for most items; the customer picks only when the item is sold both hot and iced. */
    protected function temperatureFor(Menu $menu, ?string $chosen): Temperature
    {
        return match ($menu->temperature_option) {
            TemperatureOption::None => Temperature::None,
            TemperatureOption::HotOnly => Temperature::Hot,
            TemperatureOption::IcedOnly => Temperature::Iced,
            TemperatureOption::HotOrIced => Temperature::tryFrom((string) $chosen)
                ?? throw ValidationException::withMessages([
                    'temperature' => ['Please choose hot or iced.'],
                ]),
        };
    }
}
