<?php

namespace App\ViewModels\Categories;

use App\Models\Category;
use App\ViewModels\ViewModel;
use Illuminate\Database\Eloquent\Collection;

class IndexCategoryViewModel extends ViewModel
{
    public function title(): string
    {
        return 'Categorías';
    }

    /** @return Collection<int, Category> */
    public function categories(): Collection
    {
        return Category::withCount('products')
            ->orderBy('name')
            ->get();
    }
}
