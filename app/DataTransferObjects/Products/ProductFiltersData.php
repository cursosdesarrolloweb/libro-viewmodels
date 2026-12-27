<?php

namespace App\DataTransferObjects\Products;

use App\Enums\ProductStatus;

final readonly class ProductFiltersData
{
    public function __construct(
        public ?int $categoryId = null,
        public ?ProductStatus $status = null,
    ) {}

    public function isEmpty(): bool
    {
        return $this->categoryId === null
            && $this->status === null;
    }
}
