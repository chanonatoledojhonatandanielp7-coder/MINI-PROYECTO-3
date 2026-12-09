<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\Ticket;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class TicketController extends Controller
{
    public function generate(Sale $sale): RedirectResponse
    {
        $this->authorize('view', $sale);

        $user = auth()->user();
        abort_unless(
            $user->id === $sale->buyer_id || $user->isAdmin() || $user->isManager(),
            403
        );

        $ticket = DB::transaction(function () use ($sale) {
            $lockedSale = Sale::whereKey($sale->id)->lockForUpdate()->firstOrFail();
            $ticket = $lockedSale->ticket;
            $path = $ticket?->file_path ?? "tickets/sale-{$lockedSale->id}.pdf";

            if (!$ticket || !Storage::disk('private')->exists($path)) {
                $lockedSale->load(['buyer', 'seller', 'details.product']);
                $pdf = Pdf::loadView('pdf.ticket', ['sale' => $lockedSale]);

                if (!Storage::disk('private')->put($path, $pdf->output())) {
                    throw new \RuntimeException('No se pudo guardar el comprobante privado.');
                }

                $ticket = Ticket::updateOrCreate(
                    ['sale_id' => $lockedSale->id],
                    [
                        'user_id' => $lockedSale->buyer_id,
                        'file_path' => $path,
                    ]
                );
            }

            return $ticket;
        });

        return redirect()->route('tickets.download', $ticket);
    }

    public function download(Ticket $ticket): StreamedResponse
    {
        $this->authorize('download', $ticket);

        abort_unless(
            $ticket->file_path && Storage::disk('private')->exists($ticket->file_path),
            404,
            'El comprobante no existe en el almacenamiento privado.'
        );

        return Storage::disk('private')->download($ticket->file_path);
    }
}
