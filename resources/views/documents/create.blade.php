<x-app-layout page-title="Buat Dokumen AI" page-subtitle="Generate RPP atau Modul Ajar Kurikulum Merdeka secara otomatis">

    <div class="max-w-3xl mx-auto">
        <div class="rounded-xl border border-slate-200 bg-white shadow-sm">
            {{-- Header --}}
            <div class="border-b border-slate-200 px-8 py-6">
                <h2 class="text-base font-semibold text-slate-900">Form Generator Dokumen</h2>
                <p class="mt-1 text-sm text-slate-500">Isi formulir di bawah ini. AI akan menyusun dokumen lengkap sesuai standar Kurikulum Merdeka.</p>
            </div>

            {{-- Form --}}
            <form method="POST" action="{{ route('documents.store') }}" id="generator-form" class="px-8 py-6 space-y-6">
                @csrf

                {{-- Jenis Dokumen --}}
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-3">
                        Jenis Dokumen
                        <span class="text-red-500 ml-0.5">*</span>
                    </label>
                    <div class="grid grid-cols-2 gap-3">
                        <label class="relative cursor-pointer" id="label-rpp">
                            <input type="radio" name="type" value="rpp" id="type-rpp"
                                   class="sr-only"
                                   {{ old('type', 'rpp') === 'rpp' ? 'checked' : '' }}
                                   onchange="updateDocTypeStyle()" />
                            <div id="card-rpp" class="flex items-center gap-3 rounded-lg border-2 p-4 transition-all cursor-pointer
                                        {{ old('type', 'rpp') === 'rpp' ? 'border-slate-900 bg-slate-900 text-white' : 'border-slate-200 text-slate-700 hover:border-slate-300' }}">
                                <div class="flex h-10 w-10 flex-shrink-0 items-center justify-center rounded-lg bg-white/10">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-sm font-semibold">RPP</p>
                                    <p class="text-xs opacity-70">Rencana Pelaksanaan Pembelajaran</p>
                                </div>
                            </div>
                        </label>

                        <label class="relative cursor-pointer" id="label-modul">
                            <input type="radio" name="type" value="modul_ajar" id="type-modul"
                                   class="sr-only"
                                   {{ old('type') === 'modul_ajar' ? 'checked' : '' }}
                                   onchange="updateDocTypeStyle()" />
                            <div id="card-modul" class="flex items-center gap-3 rounded-lg border-2 p-4 transition-all cursor-pointer
                                        {{ old('type') === 'modul_ajar' ? 'border-slate-900 bg-slate-900 text-white' : 'border-slate-200 text-slate-700 hover:border-slate-300' }}">
                                <div class="flex h-10 w-10 flex-shrink-0 items-center justify-center rounded-lg bg-slate-100">
                                    <svg class="h-5 w-5 text-slate-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-sm font-semibold">Modul Ajar</p>
                                    <p class="text-xs opacity-70">Modul Ajar Kurikulum Merdeka</p>
                                </div>
                            </div>
                        </label>
                    </div>
                    @error('type')
                        <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Row: Mapel & Kelas --}}
                <div class="grid grid-cols-2 gap-5">
                    <div>
                        <label for="subject" class="block text-sm font-semibold text-slate-700 mb-1.5">
                            Mata Pelajaran <span class="text-red-500 ml-0.5">*</span>
                        </label>
                        <input type="text" id="subject" name="subject"
                               value="{{ old('subject', $user->subject ?? '') }}"
                               placeholder="Contoh: Matematika"
                               class="w-full rounded-lg border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-900 placeholder-slate-400
                                      focus:border-slate-900 focus:outline-none focus:ring-2 focus:ring-slate-900/10
                                      @error('subject') border-red-300 @enderror" />
                        @error('subject') <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="grade" class="block text-sm font-semibold text-slate-700 mb-1.5">
                            Kelas / Fase <span class="text-red-500 ml-0.5">*</span>
                        </label>
                        <input type="text" id="grade" name="grade"
                               value="{{ old('grade', $user->grade ?? '') }}"
                               placeholder="Contoh: Fase F / Kelas XI"
                               class="w-full rounded-lg border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-900 placeholder-slate-400
                                      focus:border-slate-900 focus:outline-none focus:ring-2 focus:ring-slate-900/10
                                      @error('grade') border-red-300 @enderror" />
                        @error('grade') <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>
                </div>

                {{-- Topik --}}
                <div>
                    <label for="topic" class="block text-sm font-semibold text-slate-700 mb-1.5">
                        Topik / Materi Spesifik <span class="text-red-500 ml-0.5">*</span>
                    </label>
                    <input type="text" id="topic" name="topic"
                           value="{{ old('topic') }}"
                           placeholder="Contoh: Persamaan Kuadrat dan Diskriminan"
                           class="w-full rounded-lg border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-900 placeholder-slate-400
                                  focus:border-slate-900 focus:outline-none focus:ring-2 focus:ring-slate-900/10
                                  @error('topic') border-red-300 @enderror" />
                    @error('topic') <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>

                {{-- Row: Alokasi & Model --}}
                <div class="grid grid-cols-2 gap-5">
                    <div>
                        <label for="time_allocation" class="block text-sm font-semibold text-slate-700 mb-1.5">
                            Alokasi Waktu <span class="text-red-500 ml-0.5">*</span>
                        </label>
                        <input type="text" id="time_allocation" name="time_allocation"
                               value="{{ old('time_allocation', '2 x 45 Menit') }}"
                               placeholder="Contoh: 2 x 45 Menit"
                               class="w-full rounded-lg border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-900 placeholder-slate-400
                                      focus:border-slate-900 focus:outline-none focus:ring-2 focus:ring-slate-900/10
                                      @error('time_allocation') border-red-300 @enderror" />
                        @error('time_allocation') <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="learning_model" class="block text-sm font-semibold text-slate-700 mb-1.5">
                            Model Pembelajaran <span class="text-red-500 ml-0.5">*</span>
                        </label>
                        <select id="learning_model" name="learning_model"
                                class="w-full rounded-lg border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-900
                                       focus:border-slate-900 focus:outline-none focus:ring-2 focus:ring-slate-900/10
                                       @error('learning_model') border-red-300 @enderror">
                            <option value="">-- Pilih Model --</option>
                            @foreach(['Project-Based Learning', 'Problem-Based Learning', 'Discovery Learning', 'Direct Instruction'] as $model)
                                <option value="{{ $model }}" {{ old('learning_model') === $model ? 'selected' : '' }}>
                                    {{ $model }}
                                </option>
                            @endforeach
                        </select>
                        @error('learning_model') <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>
                </div>

                {{-- Info Box --}}
                <div class="rounded-lg border border-slate-200 bg-slate-50 px-4 py-3">
                    <p class="text-xs text-slate-500 leading-relaxed">
                        Proses generate menggunakan AI dan membutuhkan waktu sekitar <span class="font-semibold text-slate-700">15-30 detik</span>.
                        Harap tidak menutup atau me-refresh halaman ini selama proses berlangsung.
                    </p>
                </div>

                {{-- Submit --}}
                <div class="flex items-center justify-end gap-3 border-t border-slate-100 pt-6">
                    <a href="{{ route('dashboard') }}"
                       class="rounded-lg border border-slate-200 px-5 py-2.5 text-sm font-medium text-slate-600 hover:bg-slate-50 transition-colors">
                        Batal
                    </a>
                    <button type="submit" id="submit-btn"
                            class="inline-flex items-center gap-2.5 rounded-lg bg-slate-900 px-6 py-2.5 text-sm font-semibold text-white
                                   hover:bg-slate-700 transition-colors disabled:opacity-60 disabled:cursor-not-allowed">
                        <svg id="btn-icon" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                        <svg id="btn-spinner" class="hidden h-4 w-4 animate-spin" viewBox="0 0 24 24" fill="none">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                        </svg>
                        <span id="btn-text">Generate Dokumen AI</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function updateDocTypeStyle() {
            const rppChecked = document.getElementById('type-rpp').checked;
            const cardRpp    = document.getElementById('card-rpp');
            const cardModul  = document.getElementById('card-modul');

            if (rppChecked) {
                cardRpp.className   = 'flex items-center gap-3 rounded-lg border-2 p-4 transition-all cursor-pointer border-slate-900 bg-slate-900 text-white';
                cardModul.className = 'flex items-center gap-3 rounded-lg border-2 p-4 transition-all cursor-pointer border-slate-200 text-slate-700 hover:border-slate-300';
            } else {
                cardModul.className = 'flex items-center gap-3 rounded-lg border-2 p-4 transition-all cursor-pointer border-slate-900 bg-slate-900 text-white';
                cardRpp.className   = 'flex items-center gap-3 rounded-lg border-2 p-4 transition-all cursor-pointer border-slate-200 text-slate-700 hover:border-slate-300';
            }
        }

        document.getElementById('generator-form').addEventListener('submit', function () {
            const btn     = document.getElementById('submit-btn');
            const icon    = document.getElementById('btn-icon');
            const spinner = document.getElementById('btn-spinner');
            const text    = document.getElementById('btn-text');
            btn.disabled  = true;
            icon.classList.add('hidden');
            spinner.classList.remove('hidden');
            text.textContent = 'Sedang Generate...';
        });
    </script>
</x-app-layout>
