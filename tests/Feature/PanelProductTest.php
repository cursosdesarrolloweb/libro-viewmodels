<?php

use App\Models\Category;
use App\Models\Product;
use App\Models\User;

beforeEach(function () {
    $this->actingAs(
        User::factory()->create(['is_admin' => true]),
    );
});

test('el formulario muestra los datos del producto', function () {
    $product = Product::factory()->create();

    $this->get("/panel/products/{$product->id}/edit")
        ->assertOk()
        ->assertSee('value="Camiseta azul"', escape: false)
        ->assertSee('value="19.99"', escape: false);
});

test('el formulario conserva los cambios', function () {
    $category = Category::factory()->create();
    $product = Product::factory()->create();
    $url = "/panel/products/{$product->id}";

    $this->from("{$url}/edit")->followingRedirects()->put($url, [
        'name' => '',
        'price' => '24.50',
        'description' => '',
        'category_id' => (string) $category->id,
        'status' => 'draft',
        'is_available' => '0',
    ])
        ->assertOk()
        ->assertSee('value="24.50"', escape: false)
        ->assertDontSee('Algodón orgánico')
        ->assertSeeInOrder(['selected', 'Camisetas'])
        ->assertDontSee('checked');
});

test('el campo oculto está antes de la casilla', function () {
    $this->get('/panel/products/create')->assertSeeInOrder([
        '<input type="hidden" name="is_available" value="0"',
        '<input type="checkbox" name="is_available"',
    ], escape: false);
});
