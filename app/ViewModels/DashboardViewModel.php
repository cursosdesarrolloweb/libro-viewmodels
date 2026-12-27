<?php

namespace App\ViewModels;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Database\Eloquent\Collection as ProductCollection;
use Illuminate\Support\Collection;

class DashboardViewModel extends ViewModel
{
    public function title(): string
    {
        return 'Resumen';
    }

    /** @return array<string, int|null> */
    public function data(): array
    {
        $orders = $this->ordersByStatus();
        $pending = $orders->get(OrderStatus::Pending->value);
        $paid = $orders->get(OrderStatus::Paid->value);
        $shipped = $orders->get(OrderStatus::Shipped->value);

        $sold = ($paid->orders ?? 0) + ($shipped->orders ?? 0);
        $sales = ($paid->amount ?? 0) + ($shipped->amount ?? 0);

        return [
            'pending' => $pending->orders ?? 0,
            'toShip' => $paid->orders ?? 0,
            'shipped' => $shipped->orders ?? 0,
            'sales' => (int) $sales,
            'average' => $sold > 0
                ? (int) round($sales / $sold)
                : null,
        ];
    }

    /** @return ProductCollection<int, Product> */
    public function latestProducts(): ProductCollection
    {
        return Product::latest()->limit(5)->get();
    }

    private function ordersByStatus(): Collection
    {
        return Order::toBase()
            ->select('status')
            ->selectRaw('count(*) as orders')
            ->selectRaw('sum(total) as amount')
            ->groupBy('status')
            ->get()
            ->keyBy('status');
    }
}
