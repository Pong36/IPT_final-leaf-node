<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Barryvdh\DomPDF\Facade\Pdf;

class InventoryReportMail extends Mailable
{
    use Queueable, SerializesModels;

    public $lowStockPlants;
    public $outOfStockPlants;

    public function __construct($lowStockPlants, $outOfStockPlants)
    {
        $this->lowStockPlants = $lowStockPlants;
        $this->outOfStockPlants = $outOfStockPlants;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Inventory Report',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.reports.inventory',
        );
    }

    public function attachments(): array
    {
        $pdf = Pdf::loadView('pdf.inventory-report', [
            'lowStockPlants' => $this->lowStockPlants,
            'outOfStockPlants' => $this->outOfStockPlants,
            'generatedDate' => now()->format('Y-m-d H:i:s')
        ]);

        return [
            Attachment::fromData(fn () => $pdf->output(), 'inventory-report.pdf', contentType: 'application/pdf')
        ];
    }
}

