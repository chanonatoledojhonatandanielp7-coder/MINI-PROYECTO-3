<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    /**
     * Consultar listado de usuarios.
     */
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->isManager();
    }

    /**
     * Consultar un usuario.
     */
    public function view(User $user, User $model): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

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
        if ($user->isAdmin()) {
            return true;
        }

        return $user->isManager()
            && $model->isClient();
    }

    /**
     * Eliminar usuarios.
     */
    public function delete(User $user, User $model): bool
    {
        return $user->isAdmin()
            && $user->id !== $model->id;
    }

    /**
     * Acceso al dashboard general.
     */
    public function viewDashboard(User $user): bool
    {
        return $user->isAdmin();
    }
}
