<?php

namespace App\Http\Controllers;

use App\Models\Car;
use Illuminate\Http\Request;

class CarController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Car::all();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'brand' => ['required', 'string', 'max: 255'],
            'model' => ['required', 'string', 'max: 255'],
            'price' => ['required', 'integer', 'min:0'],
        ]);

        $car = Car::create($data);
        return response()->json($car, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Car $car)
    {
        return $car;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Car $car)
    {
        $data = $request->validate([
            'brand' => ['sometimes', 'required', 'string', 'max: 255'],
            'model' => ['sometimes', 'string', 'max: 255'],
            'price' => ['sometimes', 'integer', 'min:0'],
        ]);
        $car->update($data);
        return response()->json($car);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Car $car)
    {
        $car->delete();
        return response()->noContent();
    }
}
