<?php

namespace App\Actions\Products;

use App\DataTransferObjects\Products\ProductData;
use App\Models\Product;

class UpdateProductAction
{
    public function __invoke(
        Product $product, ProductData $data,
    ): void {
        $product->update($data->toArray());
    }
}
