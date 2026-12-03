<?php

namespace App\Policies;

use App\Models\Ticket;
use App\Models\User;

class TicketPolicy
{
    public function download(User $user, Ticket $ticket): bool
    {
        if ($user->isAdmin() || $user->isManager()) {
            return true;
        }

        $sale = $ticket->sale;

        return $user->id === $ticket->user_id
            && $sale !== null
            && $user->id === $sale->buyer_id;
    }
}
