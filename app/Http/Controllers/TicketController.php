<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\Ticket;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class TicketController extends Controller
{
    /**
     * Generar el comprobante de una venta confirmada.
     */
    public function generate(Sale $sale)
    {
        // Solo el gerente puede generar comprobantes.
        abort_unless(auth()->user()->isManager(), 403);

        // Solo se generan comprobantes de ventas confirmadas.
        abort_unless($sale->status === 'confirmado', 403);

        // Evitar generar comprobantes duplicados.
        if ($sale->ticket) {
            return response()->json([
                'message' => 'Esta venta ya tiene un comprobante.',
            ], 409);
        }

        $sale->load([
            'buyer',
            'seller',
            'details.product',
        ]);

        // Generar PDF.
        $pdf = Pdf::loadView('pdf.ticket', [
            'sale' => $sale,
        ]);

        // Ruta privada.
        $filePath = 'tickets/ticket_'
            . $sale->id . '.pdf';

        // Guardar archivo.
        Storage::disk('private')->put(
            $filePath,
            $pdf->output()
        );

        // Registrar comprobante.
        $ticket = Ticket::create([
            'sale_id' => $sale->id,
            'user_id' => $sale->buyer_id,
            'file_path' => $filePath,
        ]);

        return response()->json([
            'message' => 'Comprobante generado correctamente.',
            'ticket' => $ticket,
        ], 201);
    }

    /**
     * Descargar comprobante.
     */
    public function download(Ticket $ticket)
    {
        // Verificar autorización mediante TicketPolicy.
        $this->authorize('view', $ticket);

        // Comprobar que exista el archivo privado.
        abort_unless(
            Storage::disk('private')->exists($ticket->file_path),
            404,
            'El comprobante no existe.'
        );

        return Storage::disk('private')->download(
            $ticket->file_path,
            'comprobante_venta_' . $ticket->sale_id . '.pdf'
        );
    }
}
