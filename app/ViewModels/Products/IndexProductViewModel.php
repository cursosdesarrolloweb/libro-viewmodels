<?php

namespace App\ViewModels\Products;

use App\DataTransferObjects\Products\ProductFiltersData;
use App\Models\Category;
use App\Models\Product;
use App\ViewModels\ViewModel;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class IndexProductViewModel extends ViewModel
{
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
        $filters = $this->filters;

        return once(fn () => Product::with('category')
            ->when($filters->categoryId, fn ($query) => $query
                ->where('category_id', $filters->categoryId))
            ->when($filters->status, fn ($query) => $query
                ->where('status', $filters->status))
            ->when($filters->isAvailable !== null, fn ($query) =>
                $query->where('is_available', $filters->isAvailable))
            ->latest()->paginate(10)->withQueryString());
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

    /** @return Collection<int, Category> */
    public function categories(): Collection
    {
        return Category::orderBy('name')->get();
    }

    /** @return array<string, string> */
    public function statuses(): array
    {
        return [
            'draft' => 'Sin publicar',
            'published' => 'Publicado',
        ];
    }
}
