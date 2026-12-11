<?php

namespace App\Policies;

use App\Models\Order;
use App\Models\User;

class OrderQualityCheckPolicy
{
    public function review(User $user, Order $order): bool
    {
        return $user->isOwner()
            || ($user->isEmployeeType('packing_qc')
                && ($order->status === 'packing' || $order->qualityCheck?->result === 'needs_rework'));
    }
}
