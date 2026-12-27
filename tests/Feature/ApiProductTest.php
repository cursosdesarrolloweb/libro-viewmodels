<?php

use App\Models\Product;

test('la API solo envía los campos elegidos', function () {
    $product = Product::factory()->create();

    $response = $this->getJson('/api/products')->assertOk();

    expect($response->json('products.total'))->toBe(1)
        ->and($response->json('products.data.0'))->toBe([
            'id' => $product->id,
            'name' => 'Camiseta azul',
            'category' => null,
            'price' => 1999,
            'status' => 'published',
        ]);
});
