<form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="space-y-6">
    @csrf
    @if($method !== 'POST')
        @method($method)
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1" for="name">Name</label>
            <input id="name" name="name" type="text" value="{{ old('name', $plant?->name) }}" class="w-full rounded-md border-gray-300" required>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1" for="scientific_name">Scientific Name</label>
            <input id="scientific_name" name="scientific_name" type="text" value="{{ old('scientific_name', $plant?->scientific_name) }}" class="w-full rounded-md border-gray-300">
        </div>

        <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-700 mb-1" for="description">Description</label>
            <textarea id="description" name="description" rows="4" class="w-full rounded-md border-gray-300" required>{{ old('description', $plant?->description) }}</textarea>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1" for="price">Price</label>
            <input id="price" name="price" type="number" step="0.01" min="0" value="{{ old('price', $plant?->price) }}" class="w-full rounded-md border-gray-300" required>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1" for="stock_quantity">Stock Quantity</label>
            <input id="stock_quantity" name="stock_quantity" type="number" min="0" value="{{ old('stock_quantity', $plant?->stock_quantity) }}" class="w-full rounded-md border-gray-300" required>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1" for="light_level">Light Level</label>
            <select id="light_level" name="light_level" class="w-full rounded-md border-gray-300" required>
                @foreach(['low', 'medium', 'bright'] as $value)
                    <option value="{{ $value }}" @selected(old('light_level', $plant?->light_level) === $value)>{{ ucfirst($value) }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1" for="watering_frequency">Watering Frequency</label>
            <select id="watering_frequency" name="watering_frequency" class="w-full rounded-md border-gray-300" required>
                @foreach(['daily', 'weekly', 'biweekly', 'monthly'] as $value)
                    <option value="{{ $value }}" @selected(old('watering_frequency', $plant?->watering_frequency) === $value)>{{ ucfirst($value) }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1" for="difficulty_level">Difficulty Level</label>
            <select id="difficulty_level" name="difficulty_level" class="w-full rounded-md border-gray-300" required>
                @foreach(['beginner', 'intermediate', 'expert'] as $value)
                    <option value="{{ $value }}" @selected(old('difficulty_level', $plant?->difficulty_level) === $value)>{{ ucfirst($value) }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1" for="image">Image</label>
            <input id="image" name="image" type="file" accept="image/*" class="w-full rounded-md border-gray-300">
        </div>
    </div>

    @if($errors->any())
        <div class="rounded-md bg-red-50 p-4 text-sm text-red-700">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="flex justify-end gap-3">
        <a href="{{ route('plants.index') }}" class="px-4 py-2 rounded-md border border-gray-300 text-gray-700 hover:bg-gray-50">Cancel</a>
        <button type="submit" class="px-4 py-2 rounded-md bg-green-600 text-white hover:bg-green-700">{{ $buttonLabel }}</button>
    </div>
</form>
