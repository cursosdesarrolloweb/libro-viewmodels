<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\ViewModels\Categories\IndexCategoryViewModel;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        return view('panel.categories.index', new IndexCategoryViewModel);
    }
}
