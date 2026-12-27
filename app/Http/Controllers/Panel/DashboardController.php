<?php

namespace App\Http\Controllers\Panel;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $sold = [OrderStatus::Paid, OrderStatus::Shipped];

        return view('panel.dashboard', [
            'title' => 'Resumen',
            'pending' => Order::where('status', OrderStatus::Pending)
                ->count(),
            'toShip' => Order::where('status', OrderStatus::Paid)
                ->count(),
            'shipped' => Order::where('status', OrderStatus::Shipped)
                ->count(),
            'sales' => Order::whereIn('status', $sold)
                ->sum('total'),
            'average' => Order::whereIn('status', $sold)
                ->avg('total'),
            'latestProducts' => Product::latest()->limit(5)->get(),
        ]);
    }
}
