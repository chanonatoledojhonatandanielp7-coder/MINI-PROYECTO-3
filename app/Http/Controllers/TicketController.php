<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class TicketController extends Controller
{
    public function download(Ticket $ticket): StreamedResponse
    {
        $this->authorize('download', $ticket);

        abort_unless(
            $ticket->file_path && Storage::disk('local')->exists($ticket->file_path),
            404,
            'El comprobante no existe en el almacenamiento privado.'
        );

        return Storage::disk('local')->download($ticket->file_path);
    }
}