<?php

namespace App\Services\Export;

use App\Models\Document;
use Illuminate\Support\Facades\Log;
use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\PhpWord;
use RuntimeException;

class DocxExportService
{
    /**
     * PENTING: Controller memanggil ->export(), jangan ubah nama method ini.
     *
     * Pendekatan: tulis ke tempfile lalu stream via response()->download()
     * dengan deleteFileAfterSend(true) — lebih reliable dari streamDownload().
     */
    public function export(Document $document)
    {
        try {
            $phpWord = new PhpWord();

            // Konfigurasi font default
            $phpWord->setDefaultFontName('Times New Roman');
            $phpWord->setDefaultFontSize(12);

            // Register title styles
            $phpWord->addTitleStyle(1, [
                'bold' => true, 'size' => 14, 'name' => 'Times New Roman',
            ], ['alignment' => 'center']);

            $phpWord->addTitleStyle(2, [
                'bold' => true, 'size' => 13, 'name' => 'Times New Roman',
            ]);

            $phpWord->addTitleStyle(3, [
                'bold' => true, 'size' => 12, 'name' => 'Times New Roman',
            ]);

            // Register numbered list style
            $phpWord->addNumberingStyle('numberedList', [
                'type'   => 'multilevel',
                'levels' => [[
                    'pStyle'  => 'ListNumber',
                    'format'  => 'decimal',
                    'text'    => '%1.',
                    'left'    => 360,
                    'hanging' => 360,
                    'tabPos'  => 360,
                ]],
            ]);

            // Section dengan margin dokumen dinas (A4)
            $section = $phpWord->addSection([
                'marginTop'    => 1134,
                'marginBottom' => 1134,
                'marginLeft'   => 1134,
                'marginRight'  => 1134,
            ]);

            // ── Judul Dokumen ─────────────────────────────────────────
            $typeLabel = $document->type === 'rpp'
                ? 'RENCANA PELAKSANAAN PEMBELAJARAN (RPP)'
                : 'MODUL AJAR';

            $section->addTitle($typeLabel, 1);
            $section->addText(
                'KURIKULUM MERDEKA',
                ['bold' => true, 'size' => 12, 'name' => 'Times New Roman'],
                ['alignment' => 'center']
            );
            $section->addTextBreak(1);

            // ── Informasi Identitas Guru ──────────────────────────────
            $boldFont   = ['bold' => true,  'name' => 'Times New Roman', 'size' => 12];
            $normalFont = ['bold' => false, 'name' => 'Times New Roman', 'size' => 12];

            $identitas = [
                'Mata Pelajaran'    => $document->subject        ?? '-',
                'Kelas / Fase'      => $document->grade          ?? '-',
                'Topik / Materi'    => $document->topic          ?? '-',
                'Alokasi Waktu'     => $document->time_allocation ?? '-',
                'Model Pembelajaran'=> $document->learning_model  ?? '-',
                'Nama Guru'         => $document->user->name      ?? '-',
                'NIP'               => $document->user->nip       ?? '-',
                'Satuan Pendidikan' => $document->user->school_name ?? '-',
            ];

            foreach ($identitas as $label => $value) {
                $run = $section->createTextRun();
                $run->addText($label . '  :  ', $boldFont);
                $run->addText($this->sanitize($value), $normalFont);
            }

            $section->addTextBreak(1);

            // ── Konten AI (Markdown → PhpWord) ───────────────────────
            $content = $document->content ?? '';
            $lines   = explode("\n", str_replace("\r", "", $content));

            foreach ($lines as $line) {
                $trimmed = trim($line);

                if ($trimmed === '') {
                    $section->addTextBreak(1);
                    continue;
                }

                // ## Heading 2
                if (str_starts_with($trimmed, '## ')) {
                    $section->addTitle($this->sanitize($this->stripHeading($trimmed, 2)), 2);
                    continue;
                }

                // ### Heading 3
                if (str_starts_with($trimmed, '### ')) {
                    $section->addTitle($this->sanitize($this->stripHeading($trimmed, 3)), 3);
                    continue;
                }

                // #### / ##### Heading 4-5
                if (str_starts_with($trimmed, '####')) {
                    $level = str_starts_with($trimmed, '#####') ? 5 : 4;
                    $section->addText(
                        $this->sanitize($this->stripHeading($trimmed, $level)),
                        ['bold' => true, 'underline' => 'single', 'size' => 12, 'name' => 'Times New Roman']
                    );
                    continue;
                }

                // Bullet list  - atau *
                if (str_starts_with($trimmed, '- ') || str_starts_with($trimmed, '* ')) {
                    $section->addListItem($this->sanitize(substr($trimmed, 2)), 0);
                    continue;
                }

                // Numbered list  1. 2. dst
                if (preg_match('/^\d+\.\s(.+)$/', $trimmed, $m)) {
                    $section->addListItem($this->sanitize($m[1]), 0, null, 'numberedList');
                    continue;
                }

                // Paragraf biasa — strip **bold** marker
                $section->addText(
                    $this->sanitize(preg_replace('/\*\*(.*?)\*\*/', '$1', $trimmed)),
                    $normalFont
                );
            }

            // ── Simpan ke tempfile & stream download ──────────────────
            $tempFile = tempnam(sys_get_temp_dir(), 'PHPWord');
            $filename = $this->generateFilename($document);

            $writer = IOFactory::createWriter($phpWord, 'Word2007');
            $writer->save($tempFile);

            if (!file_exists($tempFile) || filesize($tempFile) === 0) {
                @unlink($tempFile);
                throw new RuntimeException('File DOCX yang digenerate kosong.');
            }

            return response()
                ->download($tempFile, $filename, [
                    'Content-Type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                ])
                ->deleteFileAfterSend(true);

        } catch (\Throwable $e) {
            Log::error('DocxExportService::export() failed', [
                'document_id' => $document->id ?? null,
                'error'       => $e->getMessage(),
            ]);

            throw new RuntimeException('Gagal mengekspor DOCX: ' . $e->getMessage(), 0, $e);
        }
    }

    /**
     * Strip heading prefix dengan substr — BUKAN ltrim (ltrim strip char-set, bukan prefix string).
     */
    private function stripHeading(string $line, int $level): string
    {
        $prefix = str_repeat('#', $level) . ' ';
        return str_starts_with($line, $prefix) ? substr($line, strlen($prefix)) : $line;
    }

    /**
     * Sanitasi teks untuk XML PhpWord:
     * hapus control chars & normalize smart quotes/dashes.
     */
    private function sanitize(string $text): string
    {
        $text = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/', '', $text ?? '');
        $text = str_replace(
            ["\u{2013}", "\u{2014}", "\u{2018}", "\u{2019}", "\u{201C}", "\u{201D}", "\u{2026}"],
            ['-',        '--',       "'",         "'",         '"',        '"',        '...'],
            $text
        );
        return trim($text);
    }

    /**
     * Generate nama file DOCX yang aman untuk filesystem.
     */
    private function generateFilename(Document $document): string
    {
        $typeLabel = $document->type === 'rpp' ? 'RPP' : 'Modul_Ajar';
        $subject   = preg_replace('/[^A-Za-z0-9_]/', '_', $document->subject ?? 'Dokumen');
        $grade     = preg_replace('/[^A-Za-z0-9_]/', '_', $document->grade   ?? '');

        return "{$typeLabel}_{$subject}_{$grade}_{$document->id}.docx";
    }
}
