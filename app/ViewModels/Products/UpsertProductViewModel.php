<?php

namespace App\ViewModels\Products;

use App\Enums\ProductStatus;
use App\Models\Category;
use App\Models\Product;
use App\ViewModels\ViewModel;

class UpsertProductViewModel extends ViewModel
{
    public function __construct(
        private readonly Product $product,
    ) {}

    public function title(): string
    {
        return $this->product->exists
            ? "Editar {$this->product->name}"
            : 'Producto nuevo';
    }

    public function action(): string
    {
        return $this->product->exists
            ? route('panel.products.update', $this->product)
            : route('panel.products.store');
    }

    public function method(): string
    {
        return $this->product->exists ? 'put' : 'post';
    }

    /** @return array<string, mixed> */
    public function data(): array
    {
        return [
            'name' => $this->product->name,
            'price' => $this->price(),
            'description' => $this->product->description,
            'category_id' => $this->product->category_id,
            'status' => $this->product->status->value,
            'available_from' => $this->availableFrom(),
            'is_available' => $this->product->is_available,
        ];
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

    private function price(): ?string
    {
        return $this->product->exists
            ? number_format($this->product->price / 100, 2, '.', '')
            : null;
    }

    private function availableFrom(): ?string
    {
        return $this->product->available_from
            ?->setTimezone('Europe/Madrid')
            ->format('Y-m-d\TH:i');
    }
}
