<?php
namespace App\Http\Controllers;

use App\Models\Category;
use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Gate;

class CategoryController extends Controller
{
    /**
     * Listar todas las categorías.
     */
    public function index(): JsonResponse
    {
        Gate::authorize('viewAny', Category::class);

        $categories = Category::withCount('products')
            ->orderBy('name')
            ->get();

        return response()->json([
            'message' => 'Categorías obtenidas correctamente.',
            'data' => $categories
        ]);
    }

    /**
     * Registrar una categoría.
     */
    public function store(StoreCategoryRequest $request): JsonResponse
    {
        $category = Category::create($request->validated());

        return response()->json([
            'message' => 'Categoría registrada correctamente.',
            'data' => $category
        ], 201);
    }

    /**
     * Consultar una categoría y sus productos.
     */
    public function show(Category $category): JsonResponse
    {
        Gate::authorize('view', $category);

        $category->load([
            'products.images'
        ]);

        return response()->json([
            'message' => 'Categoría obtenida correctamente.',
            'data' => $category
        ]);
    }

    /**
     * Actualizar una categoría.
     */
    public function update(
        UpdateCategoryRequest $request,
        Category $category
    ): JsonResponse {

        $category->update($request->validated());

        return response()->json([
            'message' => 'Categoría actualizada correctamente.',
            'data' => $category->refresh()
        ]);
    }

    /**
     * Eliminar una categoría.
     */
    public function destroy(Category $category): JsonResponse
    {
        Gate::authorize('delete', $category);

        $category->delete();

        return response()->json([
            'message' => 'Categoría eliminada correctamente.'
        ]);
    }
}
