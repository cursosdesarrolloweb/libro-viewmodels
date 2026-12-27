<?php

namespace App\ViewModels\Products;

use App\DataTransferObjects\Products\ProductFiltersData;
use App\Http\Resources\ProductResource;
use App\ViewModels\Products\Concerns\FiltersProducts;
use App\ViewModels\ViewModel;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ApiIndexProductViewModel extends ViewModel
{
    use FiltersProducts;

    public function __construct(
        private readonly ProductFiltersData $filters,
    ) {}

    /** @return LengthAwarePaginator<int, ProductResource> */
    public function products(): LengthAwarePaginator
    {
        $products = $this->filteredProducts($this->filters)
            ->paginate(10)->withQueryString();

        return ProductResource::collection($products)->resource;
    }
}
