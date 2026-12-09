<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Product;

class ProductPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->isManager() || $user->isClient();
    }

    public function view(User $user, Product $product): bool
    {
        return $user->isAdmin()
            || $user->isManager()
            || ($user->isClient()
                && (
                    $product->active ||
                    $product->seller_id === $user->id
                ));
    }

    public function create(User $user): bool
    {
        return $user->isAdmin() || $user->isManager();
    }

    public function update(User $user, Product $product): bool
    {
        return $user->isAdmin() || $user->isManager();
    }

    public function delete(User $user, Product $product): bool
    {
        return $user->isAdmin() || $user->isManager();
    }

    /**
     * Comprar productos de otros clientes.
     */
    public function purchase(User $user, Product $product): bool
    {
        return $user->isClient()
            && $product->active
            && $product->stock > 0
            && $product->seller_id !== $user->id;
    }
}
