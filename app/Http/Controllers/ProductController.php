<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(): View
    {
        return view('products.index', [
            'title' => 'Tienda',
            'products' => Product::visible()->latest()->paginate(10),
        ]);
    }
}
