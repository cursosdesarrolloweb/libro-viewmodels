<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => 'Camiseta azul',
            'price' => 1999,
            'cost_price' => 850,
            'description' => 'Algodón orgánico',
            'status' => 'published',
            'available_from' => '2030-07-01 08:00:00',
            'is_available' => true,
        ];
    }
}
