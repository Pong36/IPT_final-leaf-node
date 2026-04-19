<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Plant</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="max-w-2xl mx-auto py-8 px-4">
        <div class="bg-white rounded-lg shadow-lg p-6">
            <h1 class="text-3xl font-bold text-gray-900 mb-6">Add New Plant</h1>

            @if($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

<form action="/plants" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-4">
                    <label class="block text-gray-700 font-bold mb-2">Plant Name *</label>
                    <input type="text" name="name" value="{{ old('name') }}" required
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500">
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 font-bold mb-2">Scientific Name</label>
                    <input type="text" name="scientific_name" value="{{ old('scientific_name') }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500">
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 font-bold mb-2">Description *</label>
                    <textarea name="description" rows="4" required
                              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500">{{ old('description') }}</textarea>
                </div>

                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-gray-700 font-bold mb-2">Price ($) *</label>
                        <input type="number" name="price" value="{{ old('price') }}" step="0.01" min="0" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500">
                    </div>
                    <div>
                        <label class="block text-gray-700 font-bold mb-2">Stock Quantity *</label>
                        <input type="number" name="stock_quantity" value="{{ old('stock_quantity') }}" min="0" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500">
                    </div>
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 font-bold mb-2">Light Level *</label>
                    <select name="light_level" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500">
                        <option value="">Select Light Level</option>
                        <option value="low" {{ old('light_level') == 'low' ? 'selected' : '' }}>Low Light</option>
                        <option value="medium" {{ old('light_level') == 'medium' ? 'selected' : '' }}>Medium Light</option>
                        <option value="bright" {{ old('light_level') == 'bright' ? 'selected' : '' }}>Bright Light</option>
                    </select>
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 font-bold mb-2">Watering Frequency *</label>
                    <select name="watering_frequency" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500">
                        <option value="">Select Frequency</option>
                        <option value="daily" {{ old('watering_frequency') == 'daily' ? 'selected' : '' }}>Daily</option>
                        <option value="weekly" {{ old('watering_frequency') == 'weekly' ? 'selected' : '' }}>Weekly</option>
                        <option value="biweekly" {{ old('watering_frequency') == 'biweekly' ? 'selected' : '' }}>Bi-Weekly</option>
                        <option value="monthly" {{ old('watering_frequency') == 'monthly' ? 'selected' : '' }}>Monthly</option>
                    </select>
                </div>

                <div class="mb-6">
                    <label class="block text-gray-700 font-bold mb-2">Difficulty Level *</label>
                    <select name="difficulty_level" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500">
                        <option value="">Select Difficulty</option>
                        <option value="beginner" {{ old('difficulty_level') == 'beginner' ? 'selected' : '' }}>Beginner</option>
                        <option value="intermediate" {{ old('difficulty_level') == 'intermediate' ? 'selected' : '' }}>Intermediate</option>
                        <option value="expert" {{ old('difficulty_level') == 'expert' ? 'selected' : '' }}>Expert</option>
                    </select>
                </div>

<div class="mb-6">
                    <label class="block text-gray-700 font-bold mb-2">Plant Image (optional)</label>
                    <input type="file" id="image" name="image" accept="image/*" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500">
                    <div id="image-preview" class="mt-4 p-4 bg-gray-50 rounded-lg hidden border">
                        <img id="preview-img" class="max-w-full max-h-64 object-cover rounded-lg mx-auto block">
                        <p class="text-sm text-gray-500 mt-2 text-center">Image preview</p>
                    </div>
                </div>

                <script>
                document.getElementById('image').addEventListener('change', function(e) {
                    const preview = document.getElementById('image-preview');
                    const img = document.getElementById('preview-img');
                    if (e.target.files && e.target.files[0]) {
                        const reader = new FileReader();
                        reader.onload = function(e) {
                            img.src = e.target.result;
                            preview.classList.remove('hidden');
                        };
                        reader.readAsDataURL(e.target.files[0]);
                    } else {
                        preview.classList.add('hidden');
                    }
                });
                </script>

                <div class="flex items-center justify-end gap-4">
                    <a href="/plants" class="px-4 py-2 text-gray-600 hover:text-gray-800">Cancel</a>
                    <button type="submit" class="bg-green-600 text-white px-6 py-2 rounded-md hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500">
                        Create Plant
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
