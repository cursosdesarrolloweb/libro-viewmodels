<?php

namespace App\ViewModels\Products\Concerns;

use App\DataTransferObjects\Products\ProductFiltersData;
use App\Models\Product;
use Illuminate\Database\Eloquent\Builder;

trait FiltersProducts
{
    /** @return Builder<Product> */
    private function filteredProducts(
        ProductFiltersData $filters,
    ): Builder {
        return Product::with('category')
            ->when($filters->categoryId, fn ($query) => $query
                ->where('category_id', $filters->categoryId))
            ->when($filters->status, fn ($query) => $query
                ->where('status', $filters->status))
            ->when($filters->isAvailable !== null, fn ($query) =>
                $query->where(
                    'is_available', $filters->isAvailable,
                ))
            ->latest();
    }
}
