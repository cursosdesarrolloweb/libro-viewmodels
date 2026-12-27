<?php

namespace App\ViewModels\Products;

use App\DataTransferObjects\Products\ProductFiltersData;
use App\Enums\ProductStatus;
use App\Models\Category;
use App\Models\Product;
use App\ViewModels\Products\Concerns\FiltersProducts;
use App\ViewModels\ViewModel;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class IndexProductViewModel extends ViewModel
{
    use FiltersProducts;

    public function __construct(
        private readonly ProductFiltersData $filters,
    ) {}

    public function title(): string
    {
        return 'Productos';
    }

    public function filters(): ProductFiltersData
    {
        return $this->filters;
    }

    /** @return LengthAwarePaginator<int, Product> */
    public function products(): LengthAwarePaginator
    {
        return once(fn () => $this->filteredProducts($this->filters)
            ->paginate(10)->withQueryString());
    }

    public function emptyMessage(): string
    {
        if ($this->products()->total() > 0) {
            return 'En esta página no hay productos.';
        }

        return $this->filters->isEmpty()
            ? 'Todavía no hay productos.'
            : 'Ningún producto coincide con el filtro.';
    }

    /** @return array<int, string> */
    public function categories(): array
    {
        return Category::options();
    }

    /** @return array<string, string> */
    public function statuses(): array
    {
        return ProductStatus::options();
    }
}
