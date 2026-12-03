<?php
namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductImage;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    /**
     * Consultar el catálogo de productos.
     */
    public function index(): JsonResponse
    {
        Gate::authorize('viewAny', Product::class);

        $user = request()->user();

        $products = Product::with([
            'seller:id,name',
            'category:id,name',
            'images'
        ])
        ->when($user->isClient(), function ($query) use ($user) {
            $query->where(function ($visibleProducts) use ($user) {
                $visibleProducts->where('active', true)
                    ->orWhere('seller_id', $user->id);
            });
        })
        ->latest()
        ->get();

        $products->each(function (Product $product) {
            $this->addImageUrls($product);
        });

        return response()->json([
            'message' => 'Productos obtenidos correctamente.',
            'data' => $products
        ]);
    }

    /**
     * Registrar un nuevo producto.
     */
    public function store(StoreProductRequest $request): JsonResponse
    {
        Gate::authorize('create', Product::class);

        $data = $request->validated();

        // Obtenemos las imágenes por separado.
        $images = $request->file('images', []);

        unset($data['images']);

        // El vendedor será el usuario autenticado.
        $data['seller_id'] = $request->user()->id;

        // Creamos el producto.
        $product = Product::create($data);

        // Guardamos todas las imágenes en el disco público.
        foreach ($images as $image) {

            $path = $image->store('productos', 'public');

            $product->images()->create([
                'image_path' => $path
            ]);
        }

        $product->load([
            'seller:id,name',
            'category:id,name',
            'images'
        ]);

        $this->addImageUrls($product);

        return response()->json([
            'message' => 'Producto registrado correctamente.',
            'data' => $product
        ], 201);
    }

    /**
     * Consultar un producto específico.
     */
    public function show(Product $product): JsonResponse
    {
        Gate::authorize('view', $product);

        $product->load([
            'seller:id,name',
            'category:id,name',
            'images'
        ]);

        $this->addImageUrls($product);

        return response()->json([
            'message' => 'Producto obtenido correctamente.',
            'data' => $product
        ]);
    }

    /**
     * Actualizar un producto.
     */
    public function update(
        UpdateProductRequest $request,
        Product $product
    ): JsonResponse {
        Gate::authorize('update', $product);

        $data = $request->validated();

        // Las imágenes se manejan por separado.
        $images = $request->file('images', []);

        unset($data['images']);

        // Actualizamos los datos del producto.
        $product->update($data);

        // Agregamos imágenes nuevas sin eliminar las anteriores.
        foreach ($images as $image) {

            $path = $image->store('productos', 'public');

            $product->images()->create([
                'image_path' => $path
            ]);
        }

        $product->refresh()->load([
            'seller:id,name',
            'category:id,name',
            'images'
        ]);

        $this->addImageUrls($product);

        return response()->json([
            'message' => 'Producto actualizado correctamente.',
            'data' => $product
        ]);
    }

    /**
     * Eliminar un producto.
     */
    public function destroy(Product $product): JsonResponse
    {
        Gate::authorize('delete', $product);

        // No eliminamos productos que ya aparecen en ventas.
        if ($product->saleDetails()->exists()) {
            return response()->json([
                'message' => 'No se puede eliminar este producto porque ya tiene registros de venta.'
            ], 409);
        }

        // Guardamos las rutas de las imágenes.
        $imagePaths = $product->images()
            ->pluck('image_path')
            ->all();

        // Eliminamos el producto de la base de datos.
        $product->delete();

        // Eliminamos también sus archivos físicos.
        Storage::disk('public')->delete($imagePaths);

        return response()->json([
            'message' => 'Producto eliminado correctamente.'
        ]);
    }

    /**
     * Agregar la URL pública a cada imagen.
     */
    private function addImageUrls(Product $product): void
    {
        $product->images->each(function (ProductImage $image) {
            $image->setAttribute(
                'url',
                Storage::disk('public')->url($image->image_path)
            );
        });
    }
}
