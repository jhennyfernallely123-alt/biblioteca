<?php

namespace App\Policies;

use App\Models\ShopOrder;
use App\Models\User;

class ShopOrderPolicy
{
    public function view(User $user, ShopOrder $order): bool
    {
        return $order->user_id === $user->id;
    }
}
