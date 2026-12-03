<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\Ticket;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();

        $isManager = in_array($user->role, ['administrador', 'gerente'], true);

        // Ventas visibles según rol usando relaciones Eloquent
        $salesBaseQuery = Sale::query()
            ->with(['buyer', 'seller', 'details.product', 'ticket'])
            ->latest();

        if (!$isManager) {
            $salesBaseQuery->where(function ($query) use ($user) {
                $query->where('buyer_id', $user->id)
                    ->orWhere('seller_id', $user->id);
            });
        }

        $recentSales = (clone $salesBaseQuery)->take(6)->get();

        // Métricas construidas con relaciones / consultas Eloquent
        $purchasesCount = Sale::whereHas('buyer', fn ($q) => $q->whereKey($user->id))->count();
        $salesAsSellerCount = Sale::whereHas('seller', fn ($q) => $q->whereKey($user->id))->count();

        $pendingValidationCount = (clone $salesBaseQuery)
            ->where('status', 'pendiente')
            ->count();

        $validatedSalesAmount = (float) (clone $salesBaseQuery)
            ->where('status', 'validada')
            ->sum('total');

        $ticketsCount = Ticket::whereHas('sale', function ($query) use ($user, $isManager) {
            if (!$isManager) {
                $query->where('buyer_id', $user->id)
                    ->orWhere('seller_id', $user->id);
            }
        })->count();

        return view('dashboard', compact(
            'user',
            'isManager',
            'recentSales',
            'purchasesCount',
            'salesAsSellerCount',
            'pendingValidationCount',
            'validatedSalesAmount',
            'ticketsCount'
        ));
    }
}