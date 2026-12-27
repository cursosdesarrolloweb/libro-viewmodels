<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        return view('panel.categories.index', [
            'title' => 'Categorías',
            'categories' => Category::withCount('products')
                ->orderBy('name')
                ->get(),
        ]);
    }
}
