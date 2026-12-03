<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Sale;

class SalePolicy
{
    /**
     * Consultar listado de ventas.
     */
    public function viewAny(User $user): bool
    {
        return $user->isManager() || $user->isClient();
    }

    /**
     * Consultar una venta.
     */
    public function view(User $user, Sale $sale): bool
    {
        // El gerente puede consultar todas las ventas.
        if ($user->isManager()) {
            return true;
        }

        // El cliente solamente consulta sus propias ventas.
        return $user->isClient()
            && (
                 (int) $sale->buyer_id === (int) $user->id ||
            (int) $sale->seller_id === (int) $user->id
            );
    }

    /**
     * Crear una compra.
     */
    public function create(User $user): bool
    {
        return $user->isClient();
    }

    /**
     * Validar una venta.
     */
    public function validateSale(User $user, Sale $sale): bool
    {
        return $user->isManager()
            && $sale->status === 'pendiente';
    }

    /**
     * Rechazar una venta.
     */
    public function reject(User $user, Sale $sale): bool
    {
        return $user->isManager()
            && $sale->status === 'pendiente';
    }

    /**
     * Eliminar una venta.
     */
    public function delete(User $user, Sale $sale): bool
    {
        return false;
    }
}
