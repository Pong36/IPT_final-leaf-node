<?php

namespace App\Observers;

use App\Models\Plant;

class PlantObserver
{
    public function saved(Plant $plant): void
    {
        // Update availability based on stock
        $shouldBeAvailable = $plant->stock_quantity > 0;

        if ($plant->is_available !== $shouldBeAvailable) {
            $plant->is_available = $shouldBeAvailable;
            $plant->saveQuietly();
        }
    }

    public function deleted(Plant $plant): void
    {
        // Clean up image files when plant is deleted
        if ($plant->image_path && file_exists(storage_path('app/public/' . $plant->image_path))) {
            unlink(storage_path('app/public/' . $plant->image_path));
        }

        if ($plant->qr_code_path && file_exists(storage_path('app/public/' . $plant->qr_code_path))) {
            unlink(storage_path('app/public/' . $plant->qr_code_path));
        }
    }
}
