<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\Customer;
use App\Models\Order;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $customersCount = Customer::count();
        $carsCount = Car::count();
        $ordersCount = Order::count();
        $revenue = (float) Order::sum('total_price');

        $topCustomers = Customer::query()
            ->withCount('orders')
            ->withSum('orders', 'total_price')
            ->orderByDesc('orders_sum_total_price')
            ->limit(3)
            ->get();

        $averageOrder = (float) Order::avg('total_price');
        $mostExpensiveCar = Car::orderByDesc('price')->first();

        $recentOrders = Order::with('customer', 'cars')->latest()->limit(5)->get();

        return view('dashboard', compact(
            'customersCount', 'carsCount', 'ordersCount', 'revenue',
            'topCustomers', 'averageOrder', 'mostExpensiveCar', 'recentOrders'
        ));
    }
}
