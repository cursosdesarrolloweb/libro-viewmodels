<?php

namespace App\DataTransferObjects\Products;

use App\Enums\ProductStatus;
use Carbon\CarbonImmutable;

final readonly class ProductData
{
    public function __construct(
        public string $name,
        public int $price,
        public ?string $description = null,
        public ProductStatus $status = ProductStatus::Draft,
        public ?CarbonImmutable $availableFrom = null,
        public bool $isAvailable = false,
        public ?int $categoryId = null,
    ) {}

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'price' => $this->price,
            'description' => $this->description,
            'status' => $this->status,
            'available_from' => $this->availableFrom,
            'is_available' => $this->isAvailable,
            'category_id' => $this->categoryId,
        ];
    }
}
