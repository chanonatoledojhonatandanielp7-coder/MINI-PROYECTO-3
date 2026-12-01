<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Category;

class CategoryPolicy
{
    /**
     * Consultar todas las categorías.
     */
    public function viewAny(User $user): bool
    {
        return $user->isClient();
    }

    /**
     * Consultar una categoría.
     */
    public function view(User $user, Category $category): bool
    {
        return $user->isClient();
    }

    /**
     * Crear categorías.
     */
    public function create(User $user): bool
    {
        return $user->isClient();
    }

    /**
     * Editar categorías.
     */
    public function update(User $user, Category $category): bool
    {
        return $user->isClient();
    }

    /**
     * Eliminar categorías.
     */
    public function delete(User $user, Category $category): bool
    {
        return $user->isClient();
    }

    public function restore(User $user, Category $category): bool
    {
        return false;
    }

    public function forceDelete(User $user, Category $category): bool
    {
        return false;
    }
}
