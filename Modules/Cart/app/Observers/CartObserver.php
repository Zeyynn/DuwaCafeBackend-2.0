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
        // The cart row stays when it is empty: it is reused and remembers the table.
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
