<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use App\Observers\CareGuideObserver;

#[ObservedBy([CareGuideObserver::class])]
class CareGuide extends Model
{
    use HasFactory;

    protected $fillable = [
        'plant_id',
        'watering_instructions',
        'light_requirements',
        'soil_recommendations',
        'fertilizing_schedule',
        'common_problems',
        'pdf_path',
    ];

    public function plant()
    {
        return $this->belongsTo(Plant::class);
    }
}
