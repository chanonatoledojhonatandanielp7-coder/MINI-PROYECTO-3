<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSaleRequest;
use App\Http\Requests\ValidateSaleRequest;
use App\Mail\SaleCreatedMail;
use App\Mail\SaleStatusUpdatedMail;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleDetail;
use App\Models\Ticket;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Throwable;

class SaleController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', Sale::class);

        $user = auth()->user();

        $salesQuery = Sale::with(['buyer', 'seller', 'details.product', 'ticket'])->latest();

        if (!in_array($user->role, ['administrador', 'gerente'])) {
            $salesQuery->where(function ($q) use ($user) {
                $q->where('buyer_id', $user->id)
                  ->orWhere('seller_id', $user->id);
            });
        }

        $sales = $salesQuery->paginate(10);

        return view('sales.index', compact('sales'));
    }

    public function create(): View
    {
        $this->authorize('create', Sale::class);

        $products = Product::with('category')
            ->where('stock', '>', 0)
            ->orderBy('name')
            ->get();

        return view('sales.create', compact('products'));
    }

    public function store(StoreSaleRequest $request): RedirectResponse
    {
        $this->authorize('create', Sale::class);

        $buyer = $request->user();
        $validated = $request->validated();

        $receiptPath = null;
        if ($request->hasFile('receipt')) {
            $receiptPath = $request->file('receipt')->store('tickets', 'local');
        }

        try {
            $createdSales = DB::transaction(function () use ($validated, $buyer, $receiptPath) {
                // Agrupar cantidades solicitadas por product_id
                $requestedQuantities = [];
                foreach ($validated['items'] as $item) {
                    $pid = (int) $item['product_id'];
                    $qty = (int) $item['quantity'];
                    $requestedQuantities[$pid] = ($requestedQuantities[$pid] ?? 0) + $qty;
                }

                // Bloquear filas de productos para evitar condiciones de carrera en stock
                $products = Product::whereIn('id', array_keys($requestedQuantities))
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                // Agrupar productos por seller_id (una venta por vendedor)
                $groupedBySeller = [];
                foreach ($requestedQuantities as $productId => $quantity) {
                    $product = $products->get($productId);

                    if (!$product) {
                        throw new \RuntimeException("El producto #{$productId} no existe.");
                    }

                    if (isset($product->active) && !$product->active) {
                        throw new \RuntimeException("El producto {$product->name} no está disponible.");
                    }

                    if ($product->stock < $quantity) {
                        throw new \RuntimeException("Stock insuficiente para {$product->name} (disponible: {$product->stock}).");
                    }

                    $groupedBySeller[$product->seller_id][] = [
                        'product' => $product,
                        'quantity' => $quantity,
                    ];
                }

                $sales = [];

                foreach ($groupedBySeller as $sellerId => $entries) {
                    $total = 0;
                    foreach ($entries as $entry) {
                        $total += $entry['product']->price * $entry['quantity'];
                    }

                    $sale = Sale::create([
                        'buyer_id' => $buyer->id,
                        'seller_id' => $sellerId,
                        'total' => $total,
                        'status' => 'pendiente',
                        'payment_reference' => $validated['payment_reference'] ?? null,
                    ]);

                    foreach ($entries as $entry) {
                        /** @var Product $product */
                        $product = $entry['product'];
                        $qty = $entry['quantity'];
                        $subtotal = $product->price * $qty;

                        SaleDetail::create([
                            'sale_id' => $sale->id,
                            'product_id' => $product->id,
                            'quantity' => $qty,
                            'unit_price' => $product->price,
                            'subtotal' => $subtotal,
                        ]);

                        $product->decrement('stock', $qty);
                    }

                    if ($receiptPath) {
                        Ticket::create([
                            'sale_id' => $sale->id,
                            'user_id' => $buyer->id,
                            'file_path' => $receiptPath,
                        ]);
                    }

                    $sales[] = $sale;
                }

                return $sales;
            });

            foreach ($createdSales as $sale) {
                $sale->loadMissing(['buyer', 'seller', 'details.product']);

                try {
                    if (!empty($sale->buyer?->email)) {
                        Mail::to($sale->buyer->email)->send(new SaleCreatedMail($sale));
                    }

                    if (!empty($sale->seller?->email)) {
                        Mail::to($sale->seller->email)->send(new SaleCreatedMail($sale));
                    }
                } catch (Throwable $mailException) {
                    report($mailException);
                }
            }

            return redirect()
                ->route('sales.index')
                ->with('success', 'Compra registrada correctamente (' . count($createdSales) . ' orden(es) generada(s)).');
        } catch (Throwable $e) {
            if ($receiptPath && Storage::disk('local')->exists($receiptPath)) {
                Storage::disk('local')->delete($receiptPath);
            }

            return back()
                ->withInput()
                ->withErrors(['items' => $e->getMessage()]);
        }
    }

    public function show(Sale $sale): View
    {
        $this->authorize('view', $sale);

        $sale->load(['buyer', 'seller', 'details.product', 'ticket']);

        return view('sales.show', compact('sale'));
    }

    public function validateSale(ValidateSaleRequest $request, Sale $sale): RedirectResponse
    {
        $this->authorize('validateSale', $sale);

        $validated = $request->validated();

        try {
            DB::transaction(function () use ($validated, $sale) {
                $sale->lockForUpdate();

                if ($sale->status !== 'pendiente') {
                    throw new \RuntimeException('Esta venta ya fue procesada anteriormente.');
                }

                if ($validated['status'] === 'rechazada') {
                    $sale->load('details.product');
                    foreach ($sale->details as $detail) {
                        if ($detail->product) {
                            $detail->product->increment('stock', $detail->quantity);
                        }
                    }
                }

                $sale->update([
                    'status' => $validated['status'],
                    'notes' => $validated['notes'] ?? $sale->notes,
                ]);
            });

            $sale->loadMissing(['buyer', 'seller', 'details.product']);

            try {
                if (!empty($sale->buyer?->email)) {
                    Mail::to($sale->buyer->email)->send(new SaleStatusUpdatedMail($sale));
                }
            } catch (Throwable $mailException) {
                report($mailException);
            }

            return redirect()
                ->route('sales.show', $sale)
                ->with('success', "Venta marcada como {$validated['status']}.");
        } catch (Throwable $e) {
            return back()->withErrors(['status' => $e->getMessage()]);
        }
    }
}