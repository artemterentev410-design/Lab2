<?php

namespace Database\Seeders;

use App\Models\Car;
use App\Models\Customer;
use App\Models\Order;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $customers = [
            ['name' => 'Александр Иванов', 'email' => 'alex@example.com'],
            ['name' => 'Мария Смирнова', 'email' => 'maria@example.com'],
            ['name' => 'Дмитрий Петров', 'email' => 'dmitry@example.com'],
            ['name' => 'Екатерина Волкова', 'email' => 'kate@example.com'],
        ];

        foreach ($customers as $data) Customer::firstOrCreate(['email' => $data['email']], $data);

        $carsData = [
            ['name' => 'BMW 5 Series', 'price' => 7200000],
            ['name' => 'Mercedes-Benz E-Class', 'price' => 8500000],
            ['name' => 'Toyota Camry', 'price' => 3900000],
            ['name' => 'Porsche 911', 'price' => 18500000],
            ['name' => 'Audi A6', 'price' => 6800000],
            ['name' => 'Lexus RX', 'price' => 9400000],
        ];

        foreach ($carsData as $data) Car::firstOrCreate(['name' => $data['name']], $data);

        if (Order::exists()) return;

        $alex = Customer::where('email', 'alex@example.com')->first();
        $maria = Customer::where('email', 'maria@example.com')->first();
        $dmitry = Customer::where('email', 'dmitry@example.com')->first();

        $bmw = Car::where('name', 'BMW 5 Series')->first();
        $mercedes = Car::where('name', 'Mercedes-Benz E-Class')->first();
        $porsche = Car::where('name', 'Porsche 911')->first();
        $toyota = Car::where('name', 'Toyota Camry')->first();
        $audi = Car::where('name', 'Audi A6')->first();

        $this->makeOrder($alex, [$bmw, $mercedes]);
        $this->makeOrder($alex, [$porsche]);
        $this->makeOrder($maria, [$toyota]);
        $this->makeOrder($dmitry, [$audi, $bmw]);
    }

    private function makeOrder(Customer $customer, array $cars): void
    {
        $total = collect($cars)->sum(fn ($car) => (float) $car->price);
        $order = Order::create(['customer_id' => $customer->id, 'total_price' => $total]);

        foreach ($cars as $car) {
            $order->cars()->attach($car->id, ['price' => $car->price]);
        }
    }
}
