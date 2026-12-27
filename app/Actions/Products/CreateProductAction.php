<?php

namespace App\Actions\Products;

use App\DataTransferObjects\Products\ProductData;
use App\Models\Product;

class CreateProductAction
{
    public function __invoke(ProductData $data): Product
    {
        return Product::create($data->toArray());
    }
}
