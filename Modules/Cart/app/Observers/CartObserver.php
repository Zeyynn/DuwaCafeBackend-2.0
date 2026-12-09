<?php

namespace Modules\Cart\Observers;

use Modules\Cart\Models\CartMenu;

class CartObserver
{
    /**
     * Handle the CartMenu "created" event.
     */
    public function created(CartMenu $cartMenu): void {}

    /**
     * Handle the CartMenu "updated" event.
     */
    public function updated(CartMenu $cartMenu): void {}

    /**
     * Handle the CartMenu "deleted" event.
     */
    public function deleted(CartMenu $cartMenu): void
    {
        $cart = $cartMenu->cart;

        if ($cart && $cart->items()->count() === 0) {
            $cart->delete();
        }
    }

    /**
     * Handle the CartMenu "restored" event.
     */
    public function restored(CartMenu $cartMenu): void {}

    /**
     * Handle the CartMenu "force deleted" event.
     */
    public function forceDeleted(CartMenu $cartMenu): void {}
}
