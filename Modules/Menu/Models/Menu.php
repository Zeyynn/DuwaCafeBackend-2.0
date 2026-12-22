<?php

namespace Modules\Menu\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;
use Modules\Cart\Models\CartMenu;
use Modules\Menu\Enums\Temperature;
use Modules\Menu\Enums\TemperatureOption;
use Modules\Menu\Providers\Enums\MenuStatus;
use Modules\Menu\Providers\Enums\MenuType;
use Modules\Store\Models\CafeSetting;
use Modules\User\Models\User;
use Spatie\Image\Enums\Fit;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class Menu extends Model implements HasMedia
{
    use InteractsWithMedia, SoftDeletes;

    protected $table = 'menu_items';

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'description',
        'temperature_option',
        'price_sen',
        'contains_nut',
        'is_available',
        'status',
        'sort_order',
    ];

    protected $attributes = [
        'temperature_option' => 'none',
        'contains_nut' => false,
        'is_available' => true,
        'status' => 'inactive',
    ];

    protected function casts(): array
    {
        return [
            'temperature_option' => TemperatureOption::class,
            'price_sen' => 'integer',
            'contains_nut' => 'boolean',
            'is_available' => 'boolean',
            'status' => MenuStatus::class,
        ];
    }

    protected static function booted(): void
    {
        // The row stays for old orders, so take the item out of carts and favourites
        // and free its slug for a new item.
        static::deleting(function (Menu $menu) {
            if ($menu->isForceDeleting()) {
                return;
            }

            $menu->cartItems()->delete();
            $menu->favouritedBy()->detach();
            $menu->newQuery()->whereKey($menu->getKey())->update([
                'slug' => Str::limit($menu->slug, 230, '').'-deleted-'.$menu->getKey(),
            ]);
        });
    }

    public function category()
    {
        return $this->belongsTo(MenuCategory::class, 'category_id');
    }

    public function cartItems()
    {
        return $this->hasMany(CartMenu::class, 'menu_item_id');
    }

    public function favouritedBy()
    {
        return $this->belongsToMany(User::class, 'favourites', 'menu_item_id', 'user_id');
    }

    /** The category as the old fixed menu type; null for categories added later. */
    public function getMenuTypeAttribute(): ?string
    {
        return MenuType::tryFrom((string) $this->category?->slug)?->value;
    }

    /** Price in sen for the chosen temperature. Only items sold hot or iced charge extra for iced. */
    public function priceSenFor(Temperature $temperature): int
    {
        $extra = $this->temperature_option === TemperatureOption::HotOrIced && $temperature === Temperature::Iced
            ? CafeSetting::current()->iced_extra_sen
            : 0;

        return $this->price_sen + $extra;
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('menu_image')->singleFile();
    }

    public function registerMediaConversions(?Media $media = null): void
    {
        $this->addMediaConversion('thumb')
            ->fit(Fit::Crop, 300, 300)
            ->nonQueued();
    }

    public function getMenuImageAttribute(): ?string
    {
        return $this->getFirstMediaUrl('menu_image') ?: null;
    }

    public function getMenuImageThumbAttribute(): ?string
    {
        return $this->getFirstMediaUrl('menu_image', 'thumb') ?: null;
    }
}
