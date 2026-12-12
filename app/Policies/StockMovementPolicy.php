<?php

namespace App\Policies;

use App\Models\StockMovement;
use App\Models\User;

class StockMovementPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, StockMovement $movement): bool
    {
        return (int) $movement->user_id === (int) $user->id
            && (int) $movement->product?->user_id === (int) $user->id;
    }

    public function create(User $user): bool
    {
        return true;
    }
}
