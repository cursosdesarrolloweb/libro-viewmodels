<?php

use App\Models\Product;
use App\ViewModels\Products\UpsertProductViewModel;

test('el formulario para crear está vacío', function () {
    $page = (new UpsertProductViewModel(new Product))->toArray();

    expect($page['title'])->toBe('Producto nuevo')
        ->and($page['method'])->toBe('post')
        ->and($page['data']['price'])->toBeNull()
        ->and($page['data']['status'])->toBe('draft');
});

test('el formulario tiene los datos del producto', function () {
    $product = Product::factory()->create();

    $page = (new UpsertProductViewModel($product))->toArray();

    expect($page['title'])->toBe('Editar Camiseta azul')
        ->and($page['method'])->toBe('put')
        ->and($page['data']['price'])->toBe('19.99')
        ->and($page['data']['available_from'])
        ->toBe('2030-07-01T10:00');
});
