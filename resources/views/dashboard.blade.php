<x-app-layout page-title="Dashboard" page-subtitle="Ringkasan dan riwayat dokumen Anda">

    {{-- Stat Cards --}}
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-3 mb-8">
        <x-stat-card
            title="Total Dokumen"
            :value="$totalDocuments"
            description="Semua dokumen yang dibuat"
            icon="document"
        />
        <x-stat-card
            title="RPP Dibuat"
            :value="$totalRpp"
            description="Rencana Pelaksanaan Pembelajaran"
            icon="rpp"
        />
        <x-stat-card
            title="Modul Ajar"
            :value="$totalModulAjar"
            description="Modul Ajar Kurikulum Merdeka"
            icon="modul"
        />
    </div>

    {{-- Document History --}}
    <div class="rounded-xl border border-slate-200 bg-white shadow-sm">
        {{-- Table Header --}}
        <div class="flex items-center justify-between border-b border-slate-200 px-6 py-4">
            <div>
                <h2 class="text-sm font-semibold text-slate-900">Riwayat Dokumen</h2>
                <p class="text-xs text-slate-400 mt-0.5">Daftar semua dokumen yang telah digenerate</p>
            </div>
            <a href="{{ route('documents.create') }}"
               class="inline-flex items-center gap-2 rounded-lg bg-slate-900 px-4 py-2 text-xs font-semibold text-white transition-colors hover:bg-slate-700">
                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                </svg>
                Buat Dokumen Baru
            </a>
        </div>

        @if($documents->isEmpty())
            <div class="flex flex-col items-center justify-center py-16 px-6 text-center">
                <div class="h-16 w-16 rounded-2xl bg-slate-100 flex items-center justify-center mb-4">
                    <svg class="h-8 w-8 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                </div>
                <h3 class="text-sm font-semibold text-slate-900">Belum Ada Dokumen</h3>
                <p class="mt-1 text-sm text-slate-400 max-w-xs">Anda belum membuat dokumen apapun. Klik tombol di bawah untuk mulai generate dokumen pertama Anda.</p>
                <a href="{{ route('documents.create') }}"
                   class="mt-5 inline-flex items-center gap-2 rounded-lg bg-slate-900 px-5 py-2.5 text-sm font-semibold text-white hover:bg-slate-700 transition-colors">
                    Buat Dokumen Pertama
                </a>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-slate-100">
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-400">Jenis</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-400">Mapel / Kelas</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-400">Topik</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-400">Model</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-400">Tanggal</th>
                            <th class="px-6 py-3 text-right text-xs font-semibold uppercase tracking-wider text-slate-400">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($documents as $document)
                            <tr class="hover:bg-slate-50 transition-colors">
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center rounded-md px-2.5 py-1 text-xs font-semibold
                                        {{ $document->type === 'rpp' ? 'bg-slate-900 text-white' : 'bg-slate-100 text-slate-700' }}">
                                        {{ $document->type_label }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <p class="font-medium text-slate-900">{{ $document->subject }}</p>
                                    <p class="text-xs text-slate-400">{{ $document->grade }}</p>
                                </td>
                                <td class="px-6 py-4">
                                    <p class="text-slate-700 max-w-xs truncate">{{ $document->topic }}</p>
                                </td>
                                <td class="px-6 py-4">
                                    <p class="text-xs text-slate-500">{{ $document->learning_model }}</p>
                                </td>
                                <td class="px-6 py-4">
                                    <p class="text-slate-500 text-xs">{{ $document->created_at->timezone('Asia/Jakarta')->format('d M Y') }}</p>
                                    <p class="text-slate-400 text-xs">{{ $document->created_at->timezone('Asia/Jakarta')->format('H:i') }} WIB</p>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('documents.show', $document) }}"
                                           class="inline-flex items-center gap-1.5 rounded-md border border-slate-200 bg-white px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-50 transition-colors">
                                            Preview
                                        </a>
                                        <a href="{{ route('documents.export-pdf', $document) }}"
                                           class="inline-flex items-center gap-1.5 rounded-md border border-slate-200 bg-white px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-50 transition-colors">
                                            PDF
                                        </a>
                                        <a href="{{ route('documents.export-docx', $document) }}"
                                           class="inline-flex items-center gap-1.5 rounded-md border border-slate-200 bg-white px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-50 transition-colors">
                                            DOCX
                                        </a>
                                        <form method="POST" action="{{ route('documents.destroy', $document) }}"
                                              onsubmit="return confirm('Hapus dokumen ini? Tindakan ini tidak dapat dibatalkan.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="inline-flex items-center gap-1.5 rounded-md border border-red-200 bg-white px-3 py-1.5 text-xs font-medium text-red-600 hover:bg-red-50 transition-colors">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($documents->hasPages())
                <div class="border-t border-slate-100 px-6 py-4">
                    {{ $documents->links() }}
                </div>
            @endif
        @endif
    </div>
</x-app-layout>
