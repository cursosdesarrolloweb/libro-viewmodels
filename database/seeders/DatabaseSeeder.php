<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    private int $hours = 0;

    public function run(): void
    {
        User::factory()->create(['name' => 'Administración', 'email' => 'administracion@example.com', 'is_admin' => true]);
        User::factory()->create(['name' => 'Atención al cliente', 'email' => 'atencion@example.com']);
        $customer = User::factory()->create(['name' => 'Cliente 1', 'email' => 'cliente1@example.com']);

        [$trousers, $shirts, $caps, $hoodies] = collect(['Pantalones', 'Camisetas', 'Gorras', 'Sudaderas'])
            ->map(fn (string $name) => Category::create(['name' => $name])->id);

        // nombre, precio, precio del proveedor, categoría, estado, fecha de publicación en UTC, a la venta
        $this->product('Camiseta azul', 1999, 850, $shirts, 'published', '2030-07-01 08:00:00', true, 'Algodón orgánico');
        $this->product('Camiseta negra', 1999, 850, $shirts, 'published', null, true, 'Algodón orgánico');
        $this->product('Sudadera con capucha', 4500, 2100, $hoodies, 'draft', null, false, 'Con bolsillo delantero');
        $this->product('Gorra gris', 1500, 600, $caps, 'published', null, false);
        $this->product('Bolsa de tela', 950, 300, null, 'published', null, true, 'Con asas largas');

        foreach (['blanca', 'verde', 'roja', 'amarilla', 'morada', 'naranja', 'marrón', 'rosa', 'beige', 'burdeos'] as $index => $color) {
            $this->product("Camiseta {$color}", 1999, 850, $shirts, $index % 3 === 0 ? 'draft' : 'published', null, $index % 3 !== 0);
            $this->product("Gorra {$color}", 1500, 600, $caps, $index % 3 === 1 ? 'draft' : 'published', null, $index % 3 !== 1);
            $this->product("Sudadera {$color}", 3990, 1900, $hoodies, $index % 3 === 2 ? 'draft' : 'published', null, $index % 3 !== 2);
        }

        foreach (['vaquero', 'corto', 'de lino', 'de pana', 'deportivo'] as $type) {
            $this->product("Pantalón {$type}", 3490, 1600, $trousers, 'published', null, true);
        }

        // estado, total y días desde que se hizo el pedido
        $orders = [
            ['pending', 2498, 1], ['pending', 1449, 2], ['paid', 4500, 1], ['paid', 1999, 2], ['paid', 1449, 3],
            ['shipped', 9999, 6], ['cancelled', 6990, 9],
        ];

        foreach ($orders as [$status, $total, $days]) {
            $customer->orders()->forceCreate([
                'status' => $status, 'total' => $total,
                'created_at' => now()->subDays($days), 'updated_at' => now()->subDays($days),
            ]);
        }
    }

    private function product(string $name, int $price, int $cost, ?int $categoryId, string $status, ?string $availableFrom, bool $isAvailable, ?string $description = null): void
    {
        $date = now()->subDay()->subHours($this->hours++);

        Product::forceCreate([
            'name' => $name, 'price' => $price, 'cost_price' => $cost, 'category_id' => $categoryId,
            'status' => $status, 'available_from' => $availableFrom, 'is_available' => $isAvailable,
            'description' => $description, 'created_at' => $date, 'updated_at' => $date,
        ]);
    }
}
