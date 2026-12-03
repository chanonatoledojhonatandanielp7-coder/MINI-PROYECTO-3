<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSaleRequest;
use App\Http\Requests\ValidateSaleRequest;
use App\Mail\SaleCreatedMail;
use App\Mail\SaleStatusUpdatedMail;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleDetail;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\View\View;
use RuntimeException;
use Throwable;

class SaleController extends Controller
{
    use AuthorizesRequests;

    public function index(): View
    {
        $this->authorize('viewAny', Sale::class);

        $user = auth()->user();
        $sales = Sale::with(['buyer', 'seller', 'details.product', 'ticket'])
            ->when(!$user->isAdmin() && !$user->isManager(), function ($query) use ($user) {
                $query->where(fn ($sales) => $sales
                    ->where('buyer_id', $user->id)
                    ->orWhere('seller_id', $user->id));
            })
            ->latest()
            ->paginate(10);

        return view('sales.index', compact('sales'));
    }

    public function create(): View
    {
        $this->authorize('create', Sale::class);

        $products = Product::with(['category', 'seller'])
            ->where('active', true)
            ->where('stock', '>', 0)
            ->where('seller_id', '!=', auth()->id())
            ->orderBy('name')
            ->get();

        $checkoutKey = (string) Str::uuid();

        return view('sales.create', compact('products', 'checkoutKey'));
    }

    public function store(StoreSaleRequest $request): RedirectResponse
    {
        $this->authorize('create', Sale::class);

        $buyer = $request->user();
        $validated = $request->validated();
        $checkoutKey = $validated['checkout_key'];
        unset($validated['checkout_key']);

        $usedCheckoutKeys = array_filter(
            $request->session()->get('processed_sale_checkouts', []),
            fn ($timestamp) => $timestamp >= now()->subDay()->timestamp
        );
        if (isset($usedCheckoutKeys[$checkoutKey])) {
            return back()->withInput()->withErrors([
                'items' => 'Esta solicitud de compra ya fue procesada. Actualiza la página para iniciar otra compra.',
            ]);
        }

        try {
            $createdSales = DB::transaction(function () use ($validated, $buyer) {
                $requestedQuantities = [];
                foreach ($validated['items'] as $item) {
                    $productId = (int) $item['product_id'];
                    $requestedQuantities[$productId] = ($requestedQuantities[$productId] ?? 0)
                        + (int) $item['quantity'];
                }

                $products = Product::whereIn('id', array_keys($requestedQuantities))
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                $groupedBySeller = [];
                foreach ($requestedQuantities as $productId => $quantity) {
                    $product = $products->get($productId);

                    if (!$product || !$buyer->can('purchase', $product)) {
                        throw new RuntimeException('Uno de los productos ya no está disponible para compra.');
                    }

                    if ($product->stock < $quantity) {
                        throw new RuntimeException("Stock insuficiente para {$product->name} (disponible: {$product->stock}).");
                    }

                    $groupedBySeller[$product->seller_id][] = compact('product', 'quantity');
                }

                $sales = [];
                foreach ($groupedBySeller as $sellerId => $entries) {
                    $total = 0;
                    foreach ($entries as $entry) {
                        $total += (float) $entry['product']->price * $entry['quantity'];
                    }

                    $sale = Sale::create([
                        'buyer_id' => $buyer->id,
                        'seller_id' => $sellerId,
                        'total' => round($total, 2),
                        'status' => 'pendiente',
                    ]);

                    foreach ($entries as $entry) {
                        /** @var Product $product */
                        $product = $entry['product'];
                        $quantity = $entry['quantity'];

                        SaleDetail::create([
                            'sale_id' => $sale->id,
                            'product_id' => $product->id,
                            'quantity' => $quantity,
                            'unit_price' => $product->price,
                        ]);

                        $product->decrement('stock', $quantity);
                    }

                    $sales[] = $sale;
                }

                return $sales;
            });

            foreach ($createdSales as $sale) {
                $sale->load(['buyer', 'seller', 'details.product']);

                foreach ([$sale->buyer, $sale->seller] as $recipient) {
                    if (!$recipient?->email) {
                        continue;
                    }

                    try {
                        Mail::to($recipient->email)->send(new SaleCreatedMail($sale));
                    } catch (Throwable $mailException) {
                        report($mailException);
                    }
                }
            }

            $usedCheckoutKeys[$checkoutKey] = now()->timestamp;
            $request->session()->put(
                'processed_sale_checkouts',
                array_slice($usedCheckoutKeys, -50, null, true)
            );

            return redirect()->route('sales.index')
                ->with('success', 'Compra registrada correctamente (' . count($createdSales) . ' orden(es) generada(s)).');
        } catch (Throwable $exception) {
            return back()->withInput()->withErrors(['items' => $exception->getMessage()]);
        }
    }

    public function show(Sale $sale): View
    {
        $this->authorize('view', $sale);
        $sale->load(['buyer', 'seller', 'validator', 'details.product', 'ticket']);

        return view('sales.show', compact('sale'));
    }

    public function validateSale(ValidateSaleRequest $request, Sale $sale): RedirectResponse
    {
        $this->authorize('validateSale', $sale);
        $validated = $request->validated();

        try {
            DB::transaction(function () use ($validated, $sale, $request) {
                $lockedSale = Sale::whereKey($sale->id)->lockForUpdate()->firstOrFail();

                if ($lockedSale->status !== 'pendiente') {
                    throw new RuntimeException('Esta venta ya fue procesada anteriormente.');
                }

                if ($validated['status'] === 'rechazada') {
                    $lockedSale->load('details.product');
                    foreach ($lockedSale->details as $detail) {
                        $detail->product?->increment('stock', $detail->quantity);
                    }
                }

                $lockedSale->update([
                    'status' => $validated['status'],
                    'validated_by' => $request->user()->id,
                    'validated_at' => now(),
                    'rejection_reason' => $validated['status'] === 'rechazada'
                        ? $validated['rejection_reason']
                        : null,
                ]);
            });

            $sale->refresh()->load(['buyer', 'seller', 'details.product']);
            foreach ([$sale->buyer, $sale->seller] as $recipient) {
                if (!$recipient?->email) {
                    continue;
                }

                try {
                    Mail::to($recipient->email)->send(new SaleStatusUpdatedMail($sale));
                } catch (Throwable $mailException) {
                    report($mailException);
                }
            }

            return redirect()->route('sales.show', $sale)
                ->with('success', "Venta marcada como {$validated['status']}.");
        } catch (Throwable $exception) {
            return back()->withErrors(['status' => $exception->getMessage()]);
        }
    }
}