<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('plants', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('scientific_name')->nullable();
            $table->text('description');
            $table->decimal('price', 10, 2);
            $table->integer('stock_quantity');
            $table->enum('light_level', ['low', 'medium', 'bright']);
            $table->enum('watering_frequency', ['daily', 'weekly', 'biweekly', 'monthly']);
            $table->enum('difficulty_level', ['beginner', 'intermediate', 'expert']);
            $table->string('image_path')->nullable();
            $table->boolean('is_available')->default(true);
            $table->string('qr_code_path')->nullable();
            $table->timestamps();

            // Indexes for complex queries
            $table->index(['is_available', 'stock_quantity']);
            $table->index('light_level');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('plants');
    }
};
