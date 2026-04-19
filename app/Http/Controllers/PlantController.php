<?php

namespace App\Http\Controllers;

use App\Services\ImageService;
use Illuminate\Support\Facades\Validator;
use App\Models\Plant;
use Illuminate\Http\Request;

class PlantController extends Controller
{
    public function index(Request $request)
    {
        $query = Plant::query();

        if ($request->filled('light_level')) {
            $query->where('light_level', $request->light_level);
        }

        if ($request->filled('difficulty_level')) {
            $query->where('difficulty_level', $request->difficulty_level);
        }

        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }

        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        $plants = $query->paginate(12);

        return view('plants.index', compact('plants'));
    }

    public function create()
    {
        return view('plants.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'scientific_name' => 'nullable|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'stock_quantity' => 'required|integer|min:0',
            'light_level' => 'required|in:low,medium,bright',
            'watering_frequency' => 'required|in:daily,weekly,biweekly,monthly',
            'difficulty_level' => 'required|in:beginner,intermediate,expert',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($request->file('image') && $request->file('image')->isValid()) {
            $imageService = app(\App\Services\ImageService::class);
            $validated['image_path'] = $imageService->optimizeAndSave($request->file('image'));
        }

        $validated['is_available'] = $validated['stock_quantity'] > 0;

        Plant::create($validated);

        return redirect('/plants')->with('success', 'Plant created successfully!');
    }

public function show(Plant $plant)
    {
        $plant->load(['careGuide']);
        $relatedPlants = Plant::where('light_level', $plant->light_level)
            ->where('id', '!=', $plant->id)
            ->limit(4)
            ->get();

        return view('plants.show', compact('plant', 'relatedPlants'));
    }

    public function edit(Plant $plant)
    {
        return view('plants.edit', compact('plant'));
    }

    public function update(Request $request, Plant $plant)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'scientific_name' => 'nullable|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'stock_quantity' => 'required|integer|min:0',
            'light_level' => 'required|in:low,medium,bright',
            'watering_frequency' => 'required|in:daily,weekly,biweekly,monthly',
            'difficulty_level' => 'required|in:beginner,intermediate,expert',
        ]);

        $validated['is_available'] = $validated['stock_quantity'] > 0;

        $plant->update($validated);

        return redirect('/plants')->with('success', 'Plant updated successfully!');
    }

    public function destroy(Plant $plant)
    {
        $plant->delete();

        return redirect('/plants')->with('success', 'Plant deleted successfully!');
    }
}
