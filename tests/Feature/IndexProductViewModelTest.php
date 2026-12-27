<?php

use App\DataTransferObjects\Products\ProductFiltersData;
use App\Enums\ProductStatus;
use App\Models\Product;
use App\ViewModels\Products\IndexProductViewModel;

test('el listado tiene los productos del filtro', function () {
    Product::factory()->create();
    Product::factory()->create([
        'name' => 'Gorra gris',
        'status' => ProductStatus::Draft,
    ]);

    $page = new IndexProductViewModel(
        new ProductFiltersData(status: ProductStatus::Draft),
    );

    expect($page->products()->pluck('name')->all())
        ->toBe(['Gorra gris']);
});

test('el mensaje depende del filtro', function (
    ProductFiltersData $filters, string $message,
) {
    $page = new IndexProductViewModel($filters);

    expect($page->emptyMessage())->toBe($message);
})->with([
    'sin filtros' => [
        new ProductFiltersData, 'Todavía no hay productos.',
    ],
    'con un filtro' => [
        new ProductFiltersData(isAvailable: false),
        'Ningún producto coincide con el filtro.',
    ],
]);
