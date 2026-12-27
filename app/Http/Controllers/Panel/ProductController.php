<?php

namespace App\Http\Controllers\Panel;

use App\Actions\Products\CreateProductAction;
use App\Actions\Products\UpdateProductAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\IndexProductRequest;
use App\Http\Requests\StoreProductRequest;
use App\Models\Product;
use App\ViewModels\Products\IndexProductViewModel;
use App\ViewModels\Products\UpsertProductViewModel;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(IndexProductRequest $request): View
    {
        return view(
            'panel.products.index',
            new IndexProductViewModel($request->toDto()),
        );
    }

    public function create(): View
    {
        return view(
            'panel.products.form',
            new UpsertProductViewModel(new Product),
        );
    }

    public function edit(Product $product): View
    {
        return view(
            'panel.products.form',
            new UpsertProductViewModel($product),
        );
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
