<?php

use Database\Seeders\DatabaseSeeder;

test('la portada lleva al panel', function () {
    $this->seed(DatabaseSeeder::class);

    $this->get('/')->assertRedirect('/panel/products');
    $this->get('/panel/products')->assertOk();
});
