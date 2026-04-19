<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Carbon;

class SalesReportMail extends Mailable
{
    use Queueable, SerializesModels;

    public $topPlants;
    public $totalRevenue;
    public $startDate;
    public $endDate;

    public function __construct($topPlants, $totalRevenue, $startDate, $endDate)
    {
        $this->topPlants = $topPlants;
        $this->totalRevenue = $totalRevenue;
        $this->startDate = $startDate;
        $this->endDate = $endDate;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Sales Report - ' . Carbon::parse($this->startDate)->format('M Y') . ' to ' . Carbon::parse($this->endDate)->format('M Y'),
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.reports.sales',
            with: [
                'topPlants' => $this->topPlants,
                'totalRevenue' => $this->totalRevenue,
                'startDate' => $this->startDate,
                'endDate' => $this->endDate,
                'generatedDate' => now()->format('Y-m-d H:i:s')
            ]
        );
    }

    public function attachments(): array
    {
        $pdf = Pdf::loadView('pdf.sales-report', [
            'topPlants' => $this->topPlants,
            'totalRevenue' => $this->totalRevenue,
            'startDate' => $this->startDate,
            'endDate' => $this->endDate,
            'generatedDate' => now()->format('Y-m-d H:i:s')
        ]);

        return [
            Attachment::fromData(fn () => $pdf->output(), 'sales-report.pdf')
                ->as('application/pdf')
        ];
    }
}

