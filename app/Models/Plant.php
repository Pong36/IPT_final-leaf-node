<?php

namespace App\Models;

use App\Observers\PlantObserver;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Support\Facades\Storage;

#[ObservedBy([PlantObserver::class])]
class Plant extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'scientific_name',
        'description',
        'price',
        'stock_quantity',
        'light_level',
        'watering_frequency',
        'difficulty_level',
        'image_path',
        'is_available',
        'qr_code_path',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'is_available' => 'boolean',
    ];

    public function careGuide()
    {
        return $this->hasOne(CareGuide::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function scopeAvailable($query)
    {
        return $query->where('is_available', true)
                     ->where('stock_quantity', '>', 0);
    }

    public function scopeLowStock($query, $threshold = 5)
    {
        return $query->where('stock_quantity', '<=', $threshold)
                     ->where('stock_quantity', '>', 0);
    }

    public function updateAvailability(): void
    {
        $this->is_available = $this->stock_quantity > 0;
        $this->saveQuietly();
    }

    public function getImageUrlAttribute(): ?string
    {
        return $this->image_path ? Storage::url($this->image_path) : null;
    }

    public function getQrCodeUrlAttribute(): ?string
    {
        return $this->qr_code_path ? Storage::url($this->qr_code_path) : null;
    }
}
