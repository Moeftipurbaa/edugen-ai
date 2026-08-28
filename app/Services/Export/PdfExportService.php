<?php

namespace App\Services\Export;

use App\Models\Document;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;

class PdfExportService
{
    public function export(Document $document): Response
    {
        // Eager-load user relation so PDF template can access $document->user->name etc.
        $document->loadMissing('user');

        $pdf = Pdf::loadView('documents.templates.pdf', [
            'document' => $document,
        ])
        ->setPaper('a4', 'portrait')
        ->setOptions([
            'isHtml5ParserEnabled' => true,
            'isRemoteEnabled'      => false,  // disable remote URLs for security
            'defaultFont'          => 'serif',
            'chroot'               => public_path(),
        ]);

        $filename = $this->generateFilename($document, 'pdf');

        return $pdf->download($filename);
    }

    private function generateFilename(Document $document, string $ext): string
    {
        $typeLabel = $document->type === 'rpp' ? 'RPP' : 'Modul_Ajar';
        $subject   = preg_replace('/[^A-Za-z0-9_]/', '_', $document->subject);
        $grade     = preg_replace('/[^A-Za-z0-9_]/', '_', $document->grade);

        return "{$typeLabel}_{$subject}_{$grade}_{$document->id}.{$ext}";
    }
}
