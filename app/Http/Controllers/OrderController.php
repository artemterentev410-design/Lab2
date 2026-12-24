<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\Customer;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with('customer', 'cars')->latest()->paginate(10);
        return view('orders.index', compact('orders'));
    }

    public function create()
    {
        $customers = Customer::orderBy('name')->get();
        $cars = Car::orderBy('name')->get();
        return view('orders.create', compact('customers', 'cars'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_id' => ['required', 'exists:customers,id'],
            'cars' => ['required', 'array', 'min:1'],
            'cars.*' => ['required', 'integer', 'distinct', 'exists:cars,id'],
        ]);

        DB::transaction(function () use ($data) {
            $selectedCars = Car::whereIn('id', $data['cars'])->get();
            $total = $selectedCars->sum(fn ($car) => (float) $car->price);

            $order = Order::create([
                'customer_id' => $data['customer_id'],
                'total_price' => $total,
            ]);

            $pivot = [];
            foreach ($selectedCars as $car) {
                $pivot[$car->id] = ['price' => $car->price];
            }
            $order->cars()->attach($pivot);
        });

        return redirect()->route('orders.index')->with('success', 'Заказ оформлен.');
    }

    public function show(Order $order)
    {
        $order->load('customer', 'cars');
        return view('orders.show', compact('order'));
    }

    public function destroy(Order $order)
    {
        $order->delete();
        return redirect()->route('orders.index')->with('success', 'Заказ удалён.');
    }
}
