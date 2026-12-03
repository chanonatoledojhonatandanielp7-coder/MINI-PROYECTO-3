<?php

namespace App\Policies;

use App\Models\Ticket;
use App\Models\User;

class TicketPolicy
{
    public function download(User $user, Ticket $ticket): bool
    {
        if (in_array($user->role, ['administrador', 'gerente'])) {
            return true;
        }

        $sale = $ticket->sale;

        return $user->id === $ticket->user_id
            || ($sale && ($user->id === $sale->buyer_id || $user->id === $sale->seller_id));
    }
}