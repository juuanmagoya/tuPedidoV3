<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\DTOs\ProductDTO;
use App\Models\Product;
use App\Services\ProductService;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use DomainException;
use Illuminate\Database\QueryException;

class ProductController extends Controller
{
    public function __construct(
        protected ProductService $productService
    ) {}

    public function index(Request $request)
    {
        $filters = $request->only('name', 'status', 'category_id');

        $products = $this->productService->search($filters);
        $categories = Category::all();
        $lowStockProducts = Product::whereColumn('stock', '<=', 'min_stock')->get();

        return view('products.index', compact(
            'products',
            'categories',
            'lowStockProducts'
        ));
    }

    public function create()
    {
        return view('products.create', [
            'categories' => Category::all()
        ]);
    }

    public function store(StoreProductRequest $request)
    {
        $dto = ProductDTO::fromRequest($request->validated());

        $this->productService->store($dto);

        return redirect()
            ->route('products.index')
            ->with('success', 'Producto creado correctamente');
    }

    public function edit(Product $product)
    {
        return view('products.edit', [
            'product' => $product,
            'categories' => Category::all()
        ]);
    }

    public function update(UpdateProductRequest $request, Product $product)
    {
        $dto = ProductDTO::fromRequest(
            $request->validated(),
            $product->image,
            $product->status
        );

        $this->productService->update($product, $dto);

        return redirect()
            ->route('products.index')
            ->with('success', 'Producto actualizado correctamente');
    }

    /**
     * Eliminar producto
     */
    public function destroy(Product $product)
    {
        try {
            $this->productService->delete($product);

            Cache::forget('products.index');

            return redirect()
                ->back()
                ->with('success', 'Producto eliminado correctamente');

        } catch (DomainException $e) {

            return redirect()
                ->back()
                ->with('error', $e->getMessage());

        } catch (QueryException $e) {

            // Restricción de clave foránea (MySQL 1451).
            if ($e->errorInfo[1] === 1451) {
                return redirect()
                    ->back()
                    ->with(
                        'error',
                        'No se puede eliminar este producto porque está asociado a pedidos, ventas o producciones. Para conservar el historial del sistema, no es posible eliminarlo.'
                    );
            }

            throw $e;
        }
    }

    public function changeStatus(Request $request, Product $product)
    {
        $request->validate([
            'status' => 'required|string|in:' . implode(',', array_keys(Product::STATUS_LABELS)),
        ]);

        try {
            $this->productService->changeStatus($product, $request->status);

            return redirect()
                ->back()
                ->with('success', 'Estado actualizado correctamente.');

        } catch (DomainException $e) {

            return redirect()
                ->back()
                ->with('error', $e->getMessage());
        }
    }
}
