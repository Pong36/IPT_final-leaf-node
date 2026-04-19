<?php

namespace Database\Seeders;

use App\Models\Plant;
use App\Services\ImageService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class PlantSeeder extends Seeder
{
    public function run(): void
    {
        $plants = [
            [
                'name' => 'Monstera Deliciosa',
                'scientific_name' => 'Monstera deliciosa',
                'description' => 'Large, heart-shaped leaves with distinctive splits. Perfect for bright, indirect light. Thrives in well-draining soil.',
                'price' => 45.99,
                'stock_quantity' => 8,
                'light_level' => 'bright',
                'watering_frequency' => 'weekly',
                'difficulty_level' => 'beginner',
'image_path' => 'plants/OIP (2).webp',
            ],
            [
                'name' => 'Fiddle Leaf Fig',
                'scientific_name' => 'Ficus lyrata',
                'description' => 'Iconic large, violin-shaped leaves. Loves bright light and consistent moisture. Statement plant for modern homes.',
                'price' => 89.99,
                'stock_quantity' => 5,
                'light_level' => 'bright',
                'watering_frequency' => 'weekly',
                'difficulty_level' => 'intermediate',
                'image_path' => 'plants/fiddle-leaf.webp',
            ],
            [
                'name' => 'Snake Plant',
                'scientific_name' => 'Sansevieria trifasciata',
                'description' => 'Nearly indestructible succulent with upright sword-like leaves. Air-purifying and low-maintenance.',
                'price' => 24.99,
                'stock_quantity' => 12,
                'light_level' => 'low',
                'watering_frequency' => 'biweekly',
                'difficulty_level' => 'beginner',
                'image_path' => 'plants/snake-plant.webp',
            ],
            [
                'name' => 'Pothos',
                'scientific_name' => 'Epipremnum aureum',
                'description' => 'Vining plant with heart-shaped variegated leaves. Extremely forgiving and fast-growing.',
                'price' => 19.99,
                'stock_quantity' => 15,
                'light_level' => 'low',
                'watering_frequency' => 'weekly',
                'difficulty_level' => 'beginner',
'image_path' => 'plants/OIP (2).webp',
            ],
            [
                'name' => 'ZZ Plant',
                'scientific_name' => 'Zamioculcas zamiifolia',
                'description' => 'Glossy, dark green leaves. One of the toughest houseplants. Thrives on neglect.',
                'price' => 34.99,
                'stock_quantity' => 10,
                'light_level' => 'low',
                'watering_frequency' => 'monthly',
                'difficulty_level' => 'beginner',
                'image_path' => 'plants/zz-plant.webp',
            ],
        ];

        foreach ($plants as $plantData) {
            Plant::create($plantData);
        }

        // Copy sample image if exists
        if (Storage::disk('public')->exists('plants/monstera.webp')) {
            // Sample images already present
        }
    }
}
