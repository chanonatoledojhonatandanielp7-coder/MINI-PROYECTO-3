<?php

namespace App\Policies;

use App\Models\Sale;
use App\Models\User;

class SalePolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['administrador', 'gerente', 'cliente']);
    }

    public function view(User $user, Sale $sale): bool
    {
        if (in_array($user->role, ['administrador', 'gerente'])) {
            return true;
        }

        return $user->id === $sale->buyer_id || $user->id === $sale->seller_id;
    }

    public function create(User $user): bool
    {
        return $user->role === 'cliente';
    }

    public function validateSale(User $user, Sale $sale): bool
    {
        if ($sale->status !== 'pendiente') {
            return false;
        }

        if (in_array($user->role, ['administrador', 'gerente'])) {
            return true;
        }

        return $user->role === 'cliente' && $user->id === $sale->seller_id;
    }
}