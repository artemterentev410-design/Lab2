<?php

namespace App\Http\Controllers;

use App\Models\Car;
use Illuminate\Http\Request;

class CarController extends Controller
{
    public function index()
    {
        $cars = Car::latest()->paginate(10);
        return view('cars.index', compact('cars'));
    }

    public function create()
    {
        return view('cars.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0'],
        ]);

        Car::create($data);
        return redirect()->route('cars.index')->with('success', 'Автомобиль добавлен.');
    }

    public function edit(Car $car)
    {
        return view('cars.edit', compact('car'));
    }

    public function update(Request $request, Car $car)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0'],
        ]);

        $car->update($data);
        return redirect()->route('cars.index')->with('success', 'Автомобиль обновлён.');
    }

    public function destroy(Car $car)
    {
        if ($car->orders()->exists()) {
            return back()->with('error', 'Нельзя удалить автомобиль, который уже входит в заказ.');
        }

        $car->delete();
        return redirect()->route('cars.index')->with('success', 'Автомобиль удалён.');
    }
}
