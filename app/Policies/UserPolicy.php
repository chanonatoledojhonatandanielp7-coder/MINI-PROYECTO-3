<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    /**
     * Determinar quién puede consultar el listado de usuarios.
     */
    public function viewAny(User $user): bool
    {
         return $user->isAdmin() || $user->isManager();
    }

    /**
     * Consultar un usuario individual.
     */
    public function view(User $user, User $model): bool
    {
        // Administrador puede consultar a todos.
        if ($user->isAdmin()) {
            return true;
        }

        // Gerente solamente puede consultar clientes.
        return $user->isManager()
            && $model->isClient();
    }

    /**
     * Crear usuarios.
     */
    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    /**
     * Editar usuarios.
     */
    public function update(User $user, User $model): bool
    {
        // Administrador puede editar cualquier usuario.
        if ($user->isAdmin()) {
            return true;
        }

        // Gerente solamente puede editar clientes.
        return $user->isManager()
            && $model->isClient();
    }

    /**
     * Eliminar usuarios.
     */
    public function delete(User $user, User $model): bool
    {
        return $user->isAdmin();
    }

    /**
     * Restaurar usuarios.
     */
    public function restore(User $user, User $model): bool
    {
        return $user->isAdmin();
    }

    /**
     * Eliminar permanentemente.
     */
    public function forceDelete(User $user, User $model): bool
    {
        return $user->isAdmin();
    }
}
