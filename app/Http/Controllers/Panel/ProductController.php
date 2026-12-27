<?php

namespace App\Http\Controllers\Panel;

use App\Actions\Products\CreateProductAction;
use App\Actions\Products\UpdateProductAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductRequest;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $categoryId = $request->input('category_id');
        $status = $request->input('status');

        $products = Product::with('category')
            ->when($categoryId, fn ($query) => $query
                ->where('category_id', $categoryId))
            ->when($status, fn ($query) => $query
                ->where('status', $status))
            ->latest()->paginate(10)->withQueryString();

        return view('panel.products.index', [
            'title' => 'Productos',
            'products' => $products,
            'categories' => Category::orderBy('name')->get(),
            'statuses' => [
                'draft' => 'Sin publicar',
                'published' => 'Publicado',
            ],
            'emptyMessage' => $categoryId || $status
                ? 'Ningún producto coincide con el filtro.'
                : 'Todavía no hay productos.',
        ]);
    }

    public function create(): View
    {
        return view('panel.products.create', [
            'title' => 'Producto nuevo',
            'categories' => Category::orderBy('name')->get(),
            'statuses' => [
                'draft' => 'Sin publicar',
                'published' => 'Publicado',
            ],
        ]);
    }

    public function edit(Product $product): View
    {
        return view('panel.products.edit', [
            'title' => "Editar {$product->name}",
            'product' => $product,
            'price' => number_format(
                $product->price / 100, 2, '.', '',
            ),
            'availableFrom' => $product->available_from
                ?->setTimezone('Europe/Madrid')
                ->format('Y-m-d\TH:i'),
            'statuses' => [
                'draft' => 'Sin publicar',
                'published' => 'Publicado',
            ],
        ]);
    }

    public function store(
        StoreProductRequest $request,
        CreateProductAction $createProduct,
    ): RedirectResponse {
        $createProduct($request->toDto());

        return redirect()->route('panel.products.index')
            ->with('status', 'Hemos creado el producto.');
    }

    public function update(
        StoreProductRequest $request,
        Product $product,
        UpdateProductAction $updateProduct,
    ): RedirectResponse {
        $updateProduct($product, $request->toDto());

        return redirect()->route('panel.products.index')
            ->with('status', 'Hemos guardado los cambios.');
    }
}
