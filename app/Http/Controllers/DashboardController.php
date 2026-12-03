<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleDetail;
use App\Models\User;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\View\View;

class DashboardController extends Controller
{
    use AuthorizesRequests;

    public function index(): View
    {
        $user = auth()->user();
        $this->authorize('viewDashboard', $user);

        $categoryProducts = Category::withCount('products')->orderBy('name')->get();
        $details = SaleDetail::with(['product.category', 'sale.buyer'])
            ->whereHas('sale', fn ($query) => $query->where('status', 'validada'))
            ->get();

        $unitsByProduct = [];
        $buyersByCategory = [];
        $seenBuyerOrders = [];
        foreach ($details as $detail) {
            if (!$detail->product || !$detail->sale?->buyer) {
                continue;
            }

            $productId = $detail->product_id;
            $unitsByProduct[$productId] = ($unitsByProduct[$productId] ?? 0) + $detail->quantity;

            if (!$detail->product->category) {
                continue;
            }

            $categoryId = $detail->product->category_id;
            $buyerId = $detail->sale->buyer_id;
            $buyersByCategory[$categoryId][$buyerId] ??= [
                'name' => $detail->sale->buyer->name,
                'orders' => 0,
            ];
            $orderKey = $categoryId . ':' . $detail->sale_id;
            if (!isset($seenBuyerOrders[$orderKey])) {
                $buyersByCategory[$categoryId][$buyerId]['orders']++;
                $seenBuyerOrders[$orderKey] = true;
            }
        }

        $bestProduct = null;
        if ($unitsByProduct !== []) {
            $bestProductId = array_keys($unitsByProduct, max($unitsByProduct), true)[0];
            $bestProduct = Product::with('category')->find($bestProductId);
            if ($bestProduct) {
                $bestProduct->setAttribute('units_sold', $unitsByProduct[$bestProductId]);
            }
        }

        $frequentBuyers = $categoryProducts->map(function (Category $category) use ($buyersByCategory) {
            $buyers = collect($buyersByCategory[$category->id] ?? []);
            $buyer = $buyers->sortByDesc('orders')->first();

            return [
                'category' => $category->name,
                'buyer' => $buyer['name'] ?? null,
                'orders' => $buyer['orders'] ?? 0,
            ];
        });

        $metrics = [
            'users' => User::count(),
            'sellers' => User::whereHas('products')->count(),
            'buyers' => User::whereHas('purchases')->count(),
        ];

        $recentSales = Sale::with(['buyer', 'seller'])
            ->latest()
            ->take(8)
            ->get();

        return view('dashboard', compact(
            'user',
            'metrics',
            'categoryProducts',
            'bestProduct',
            'frequentBuyers',
            'recentSales'
        ));
    }
}