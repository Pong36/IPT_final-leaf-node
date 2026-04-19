<form method="POST" action="{{ $action }}" class="space-y-6">
    @csrf
    @if($method !== 'POST')
        @method($method)
    @endif

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1" for="watering_instructions">Watering Instructions</label>
        <textarea id="watering_instructions" name="watering_instructions" rows="4" class="w-full rounded-md border-gray-300" required>{{ old('watering_instructions', $careGuide?->watering_instructions) }}</textarea>
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1" for="light_requirements">Light Requirements</label>
        <textarea id="light_requirements" name="light_requirements" rows="4" class="w-full rounded-md border-gray-300" required>{{ old('light_requirements', $careGuide?->light_requirements) }}</textarea>
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1" for="soil_recommendations">Soil Recommendations</label>
        <textarea id="soil_recommendations" name="soil_recommendations" rows="4" class="w-full rounded-md border-gray-300" required>{{ old('soil_recommendations', $careGuide?->soil_recommendations) }}</textarea>
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1" for="fertilizing_schedule">Fertilizing Schedule</label>
        <textarea id="fertilizing_schedule" name="fertilizing_schedule" rows="3" class="w-full rounded-md border-gray-300">{{ old('fertilizing_schedule', $careGuide?->fertilizing_schedule) }}</textarea>
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1" for="common_problems">Common Problems</label>
        <textarea id="common_problems" name="common_problems" rows="4" class="w-full rounded-md border-gray-300">{{ old('common_problems', $careGuide?->common_problems) }}</textarea>
    </div>

    @if($errors->any())
        <div class="rounded-md bg-red-50 p-4 text-sm text-red-700">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="flex justify-end gap-3">
        <a href="{{ route('plants.show', $plant) }}" class="px-4 py-2 rounded-md border border-gray-300 text-gray-700 hover:bg-gray-50">Cancel</a>
        <button type="submit" class="px-4 py-2 rounded-md bg-green-600 text-white hover:bg-green-700">Save Care Guide</button>
    </div>
</form>
