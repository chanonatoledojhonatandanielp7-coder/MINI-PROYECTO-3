<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Product;

class ProductPolicy
{
    /**
     * Consultar el catálogo de productos.
     */
    public function viewAny(User $user): bool
    {
        return $user->isClient();
    }

    /**
     * Consultar un producto.
     */
    public function view(User $user, Product $product): bool
    {
        return $user->isClient()
            && ($product->active || $product->seller_id === $user->id);
    }

    /**
     * Crear productos.
     */
    public function create(User $user): bool
    {
        return $user->isClient();
    }

    /**
     * Editar productos propios.
     */
    public function update(User $user, Product $product): bool
    {
        return $user->isClient()
            && $product->seller_id === $user->id;
    }

    /**
     * Eliminar productos propios.
     */
    public function delete(User $user, Product $product): bool
    {
        return $user->isClient()
            && $product->seller_id === $user->id;
    }

    /**
     * Restaurar productos.
     */
    public function restore(User $user, Product $product): bool
    {
        return false;
    }

    /**
     * Eliminar permanentemente.
     */
    public function forceDelete(User $user, Product $product): bool
    {
        return false;
    }
}
