<?php

namespace App\Http\Controllers;

use App\Models\CareGuide;
use App\Models\Plant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CareGuideController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:manage care guides')->except(['show', 'download']);
    }

    public function create(Plant $plant)
    {
        return view('care-guides.create', compact('plant'));
    }

    public function store(Request $request, Plant $plant)
    {
        $validated = $request->validate([
            'watering_instructions' => 'required|string',
            'light_requirements' => 'required|string',
            'soil_recommendations' => 'required|string',
            'fertilizing_schedule' => 'nullable|string',
            'common_problems' => 'nullable|string',
        ]);

        $validated['plant_id'] = $plant->id;

        CareGuide::create($validated);

        return redirect()->route('plants.show', $plant)
            ->with('success', 'Care guide created successfully.');
    }

    public function edit(CareGuide $careGuide)
    {
        return view('care-guides.edit', compact('careGuide'));
    }

    public function update(Request $request, CareGuide $careGuide)
    {
        $validated = $request->validate([
            'watering_instructions' => 'required|string',
            'light_requirements' => 'required|string',
            'soil_recommendations' => 'required|string',
            'fertilizing_schedule' => 'nullable|string',
            'common_problems' => 'nullable|string',
        ]);

        $careGuide->update($validated);

        return redirect()->route('plants.show', $careGuide->plant)
            ->with('success', 'Care guide updated successfully.');
    }

    public function download(CareGuide $careGuide)
    {
        $disk = Storage::disk('public');

        if (!$careGuide->pdf_path || !$disk->exists($careGuide->pdf_path)) {
            // Regenerate PDF if missing
            $careGuide->touch();
        }

        return response()->download(
            $disk->path($careGuide->pdf_path),
            'care-guide-' . $careGuide->plant->name . '.pdf'
        );
    }
}
