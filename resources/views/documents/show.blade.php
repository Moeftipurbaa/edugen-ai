<x-app-layout :page-title="$document->type_label . ': ' . $document->topic"
              :page-subtitle="$document->subject . ' - ' . $document->grade . ' | ' . $document->time_allocation">

    <div class="max-w-5xl mx-auto space-y-5">
        {{-- Action Bar --}}
        <div class="flex items-center justify-between rounded-xl border border-slate-200 bg-white px-6 py-4 shadow-sm">
            <div class="flex items-center gap-4">
                <a href="{{ route('dashboard') }}"
                   class="flex items-center gap-1.5 text-sm text-slate-500 hover:text-slate-900 transition-colors">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                    </svg>
                    Kembali
                </a>
                <div class="h-4 w-px bg-slate-200"></div>
                <span class="inline-flex items-center rounded-md px-2.5 py-1 text-xs font-semibold
                    {{ $document->type === 'rpp' ? 'bg-slate-900 text-white' : 'bg-slate-100 text-slate-700' }}">
                    {{ $document->type_label }}
                </span>
                <span class="hidden sm:block text-sm text-slate-500">
                    Dibuat {{ $document->created_at->timezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB
                </span>
            </div>

            <div class="flex items-center gap-2">
                <a href="{{ route('documents.export-pdf', $document) }}"
                   class="inline-flex items-center gap-2 rounded-lg border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50 transition-colors shadow-sm">
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                    </svg>
                    Download PDF
                </a>
                <a href="{{ route('documents.export-docx', $document) }}"
                   class="inline-flex items-center gap-2 rounded-lg bg-slate-900 px-4 py-2 text-xs font-semibold text-white hover:bg-slate-700 transition-colors shadow-sm">
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                    </svg>
                    Download DOCX
                </a>
            </div>
        </div>

        {{-- Document Meta --}}
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
            @foreach([
                ['Mata Pelajaran', $document->subject],
                ['Kelas / Fase',   $document->grade],
                ['Alokasi Waktu',  $document->time_allocation],
                ['Model',          $document->learning_model],
            ] as [$label, $value])
                <div class="rounded-lg border border-slate-200 bg-white px-4 py-3">
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">{{ $label }}</p>
                    <p class="mt-1 text-sm font-medium text-slate-900">{{ $value }}</p>
                </div>
            @endforeach
        </div>

        {{-- Document Content --}}
        <div class="rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-200 px-8 py-4">
                <h2 class="text-sm font-semibold text-slate-900">Konten Dokumen</h2>
                <p class="text-xs text-slate-400 mt-0.5">Digenerate oleh AI - Kurikulum Merdeka</p>
            </div>

            <div class="px-8 py-8">
                <div class="prose prose-slate max-w-none text-sm leading-relaxed">
                    @php
                        $lines = explode("\n", $document->content);
                    @endphp
                    @foreach($lines as $line)
                        @php
                            $trimmed = trim($line);
                            // Helper: strip heading prefix correctly using substr, not ltrim
                            $h = function(string $s, int $lvl): string {
                                $prefix = str_repeat('#', $lvl) . ' ';
                                return str_starts_with($s, $prefix) ? substr($s, strlen($prefix)) : $s;
                            };
                        @endphp
                        @if(empty($trimmed))
                            <br>
                        @elseif(str_starts_with($trimmed, '## '))
                            <h2 class="text-base font-bold text-slate-900 mt-8 mb-2 pb-2 border-b border-slate-200 uppercase tracking-wide">{{ $h($trimmed, 2) }}</h2>
                        @elseif(str_starts_with($trimmed, '### '))
                            <h3 class="text-sm font-semibold text-slate-800 mt-5 mb-1">{{ $h($trimmed, 3) }}</h3>
                        @elseif(str_starts_with($trimmed, '#####'))
                            <h4 class="text-sm font-semibold underline text-slate-700 mt-4 mb-1">{{ $h($trimmed, 5) }}</h4>
                        @elseif(str_starts_with($trimmed, '####'))
                            <h4 class="text-sm font-semibold underline text-slate-700 mt-4 mb-1">{{ $h($trimmed, 4) }}</h4>
                        @elseif(str_starts_with($trimmed, '- ') || str_starts_with($trimmed, '* '))
                            <li class="ml-5 text-slate-600 list-disc">{{ substr($trimmed, 2) }}</li>
                        @elseif(preg_match('/^\d+\.\s(.+)$/', $trimmed, $nm))
                            <li class="ml-5 text-slate-600 list-decimal">{{ $nm[1] }}</li>
                        @else
                            <p class="text-slate-700 mb-1">{!! preg_replace('/\*\*(.*?)\*\*/', '<strong>$1</strong>', e($trimmed)) !!}</p>
                        @endif
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Bottom Action Bar --}}
        <div class="flex items-center justify-between rounded-xl border border-slate-200 bg-white px-6 py-4 shadow-sm">
            <form method="POST" action="{{ route('documents.destroy', $document) }}"
                  onsubmit="return confirm('Hapus dokumen ini secara permanen?')">
                @csrf
                @method('DELETE')
                <button type="submit"
                        class="inline-flex items-center gap-2 rounded-lg border border-red-200 px-4 py-2 text-xs font-medium text-red-600 hover:bg-red-50 transition-colors">
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                    Hapus Dokumen
                </button>
            </form>
            <div class="flex items-center gap-2">
                <a href="{{ route('documents.export-pdf', $document) }}"
                   class="inline-flex items-center gap-2 rounded-lg border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50 transition-colors">
                    Download PDF
                </a>
                <a href="{{ route('documents.export-docx', $document) }}"
                   class="inline-flex items-center gap-2 rounded-lg bg-slate-900 px-4 py-2 text-xs font-semibold text-white hover:bg-slate-700 transition-colors">
                    Download DOCX
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
