<?php

namespace App\Observers;

use App\Models\CareGuide;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class CareGuideObserver
{
    public function created(CareGuide $careGuide): void
    {
        $this->generatePdf($careGuide);
    }

    public function updated(CareGuide $careGuide): void
    {
        $this->generatePdf($careGuide);
    }

    protected function generatePdf(CareGuide $careGuide): void
    {
        $plant = $careGuide->plant;

        $pdf = Pdf::loadView('pdf.care-guide', [
            'careGuide' => $careGuide,
            'plant' => $plant
        ]);

        $filename = 'care-guide-' . $plant->id . '-' . time() . '.pdf';
        $path = 'care-guides/' . $filename;

Storage::disk('public')->put($path, $pdf->output());

        // Update pdf_path without triggering observer again
        $careGuide->pdf_path = $path;
        $careGuide->saveQuietly();
    }

    public function deleted(CareGuide $careGuide): void
    {
if ($careGuide->pdf_path && Storage::disk('public')->exists($careGuide->pdf_path)) {
            Storage::disk('public')->delete($careGuide->pdf_path);
        }
    }
}
