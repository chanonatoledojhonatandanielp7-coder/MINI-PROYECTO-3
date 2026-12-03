<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Ticket;

class TicketPolicy
{
    /**
     * Consultar listado de tickets.
     */
    public function viewAny(User $user): bool
    {
        return $user->isManager() || $user->isClient();
    }

    /**
     * Consultar un ticket individual.
     */
    public function view(User $user, Ticket $ticket): bool
    {
        // El gerente puede consultar todos.
        if ($user->isManager()) {
            return true;
        }

        // El cliente solamente puede consultar sus comprobantes.
        return $user->isClient()
            && (int) $ticket->user_id === (int) $user->id;
    }

    /**
     * Subir un comprobante.
     */
    public function create(User $user): bool
    {
        return $user->isClient();
    }

    /**
     * Modificar un comprobante.
     */
    public function update(User $user, Ticket $ticket): bool
    {
        return false;
    }

    /**
     * Eliminar un comprobante.
     */
    public function delete(User $user, Ticket $ticket): bool
    {
        return false;
    }
}
