<?php

namespace Modules\User\Observers;

use Modules\User\Models\User;

class UserObserver
{
    /**
     * Handle the User "created" event.
     */
    public function created(User $user): void
    {
        if (auth()->check()) {
            $user->created_by = auth()->id();
        }
        $user->created_from = request()->ip();
    }

    /**
     * Handle the User "updated" event.
     */
    public function updating(User $user): void
    {
        if (auth()->check()) {
            $user->updated_by = auth()->id();
        }
        $user->updated_from = request()->ip();
    }

    /**
     * Handle the User "deleted" event.
     */
    public function deleting(User $user): void
    {
        if (auth()->check()) {
            $user->deleted_by = auth()->id();
        }
        $user->deleted_from = request()->ip();
        $user->saveQuietly();
    }

    /**
     * Handle the User "restored" event.
     */
    public function restored(User $user): void {}

    /**
     * Handle the User "force deleted" event.
     */
    public function forceDeleted(User $user): void {}
}
