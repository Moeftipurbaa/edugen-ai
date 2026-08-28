<?php

namespace App\Http\Controllers;

use App\Http\Requests\GenerateDocumentRequest;
use App\Models\Document;
use App\Services\DocumentGeneratorService;
use App\Services\Export\DocxExportService;
use App\Services\Export\PdfExportService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DocumentController extends Controller
{
    public function __construct(
        private readonly DocumentGeneratorService $generatorService,
        private readonly PdfExportService $pdfService,
        private readonly DocxExportService $docxService,
    ) {}

    public function create(Request $request)
    {
        $user = $request->user();
        return view('documents.create', compact('user'));
    }

    public function store(GenerateDocumentRequest $request)
    {
        $user = $request->user();

        try {
            $validated = $request->validated();

            $content = $this->generatorService->generate(array_merge($validated, [
                'teacher_name' => $user->name,
                'school_name'  => $user->school_name ?? '-',
                'nip'          => $user->nip ?? '-',
            ]));

            $document = Document::create([
                'user_id'         => $user->id,
                'type'            => $validated['type'],
                'subject'         => $validated['subject'],
                'grade'           => $validated['grade'],
                'topic'           => $validated['topic'],
                'time_allocation' => $validated['time_allocation'],
                'learning_model'  => $validated['learning_model'],
                'content'         => $content,
            ]);

            return redirect()
                ->route('documents.show', $document)
                ->with('success', 'Dokumen berhasil digenerate oleh AI.');

        } catch (\Throwable $e) {
            return back()
                ->withInput()
                ->withErrors(['ai_error' => 'Gagal mengenerate dokumen: ' . $e->getMessage()]);
        }
    }

    public function show(Document $document)
    {
        $this->authorizeDocument($document);

        return view('documents.show', compact('document'));
    }

    public function exportPdf(Document $document)
    {
        $this->authorizeDocument($document);

        try {
            return $this->pdfService->export($document);
        } catch (\Throwable $e) {
            return back()->withErrors(['ai_error' => 'Gagal mengekspor PDF: ' . $e->getMessage()]);
        }
    }

    public function exportDocx(Document $document)
    {
        $this->authorizeDocument($document);

        try {
            $document->loadMissing('user');
            return $this->docxService->export($document);
        } catch (\Throwable $e) {
            return back()->withErrors(['ai_error' => 'Gagal mengekspor DOCX: ' . $e->getMessage()]);
        }
    }

    public function destroy(Document $document)
    {
        $this->authorizeDocument($document);

        $document->delete();

        return redirect()
            ->route('dashboard')
            ->with('success', 'Dokumen berhasil dihapus.');
    }

    private function authorizeDocument(Document $document): void
    {
        if ($document->user_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki akses ke dokumen ini.');
        }
    }
}
