<x-app-layout page-title="Profil Guru" page-subtitle="Kelola informasi akun dan data mengajar Anda">

    <div class="max-w-3xl mx-auto space-y-6">

        {{-- Profile Information --}}
        <div class="rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-200 px-8 py-5">
                <h2 class="text-sm font-semibold text-slate-900">Informasi Akun</h2>
                <p class="mt-1 text-xs text-slate-400">Perbarui nama dan alamat email Anda.</p>
            </div>
            <form method="POST" action="{{ route('profile.update') }}" class="px-8 py-6 space-y-5">
                @csrf
                @method('PATCH')

                @if (session('status') === 'profile-updated')
                    <div class="flex items-center gap-2 rounded-lg border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700">
                        <div class="h-2 w-2 rounded-full bg-slate-900 flex-shrink-0"></div>
                        Profil berhasil diperbarui.
                    </div>
                @endif

                <div>
                    <label for="name" class="block text-sm font-semibold text-slate-700 mb-1.5">
                        Nama Lengkap <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="name" name="name"
                           value="{{ old('name', $user->name) }}"
                           class="w-full rounded-lg border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-900
                                  focus:border-slate-900 focus:outline-none focus:ring-2 focus:ring-slate-900/10
                                  @error('name') border-red-300 @enderror" />
                    @error('name') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="email" class="block text-sm font-semibold text-slate-700 mb-1.5">
                        Alamat Email <span class="text-red-500">*</span>
                    </label>
                    <input type="email" id="email" name="email"
                           value="{{ old('email', $user->email) }}"
                           class="w-full rounded-lg border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-900
                                  focus:border-slate-900 focus:outline-none focus:ring-2 focus:ring-slate-900/10
                                  @error('email') border-red-300 @enderror" />
                    @error('email') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>

                <div class="border-t border-slate-100 pt-5">
                    <h3 class="text-sm font-semibold text-slate-900 mb-1">Data Mengajar</h3>
                    <p class="text-xs text-slate-400 mb-5">Data ini akan digunakan sebagai nilai default saat membuat dokumen.</p>

                    <div class="grid grid-cols-2 gap-5">
                        <div>
                            <label for="nip" class="block text-sm font-semibold text-slate-700 mb-1.5">NIP</label>
                            <input type="text" id="nip" name="nip"
                                   value="{{ old('nip', $user->nip) }}"
                                   placeholder="Nomor Induk Pegawai"
                                   class="w-full rounded-lg border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-900 placeholder-slate-400
                                          focus:border-slate-900 focus:outline-none focus:ring-2 focus:ring-slate-900/10" />
                        </div>
                        <div>
                            <label for="school_name" class="block text-sm font-semibold text-slate-700 mb-1.5">Nama Sekolah</label>
                            <input type="text" id="school_name" name="school_name"
                                   value="{{ old('school_name', $user->school_name) }}"
                                   placeholder="Contoh: SMA Negeri 1 Jakarta"
                                   class="w-full rounded-lg border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-900 placeholder-slate-400
                                          focus:border-slate-900 focus:outline-none focus:ring-2 focus:ring-slate-900/10" />
                        </div>
                        <div>
                            <label for="subject" class="block text-sm font-semibold text-slate-700 mb-1.5">Mata Pelajaran Utama</label>
                            <input type="text" id="subject" name="subject"
                                   value="{{ old('subject', $user->subject) }}"
                                   placeholder="Contoh: Matematika"
                                   class="w-full rounded-lg border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-900 placeholder-slate-400
                                          focus:border-slate-900 focus:outline-none focus:ring-2 focus:ring-slate-900/10" />
                        </div>
                        <div>
                            <label for="grade" class="block text-sm font-semibold text-slate-700 mb-1.5">Kelas / Fase Bawaan</label>
                            <input type="text" id="grade" name="grade"
                                   value="{{ old('grade', $user->grade) }}"
                                   placeholder="Contoh: Fase F / Kelas XI"
                                   class="w-full rounded-lg border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-900 placeholder-slate-400
                                          focus:border-slate-900 focus:outline-none focus:ring-2 focus:ring-slate-900/10" />
                        </div>
                    </div>
                </div>

                <div class="flex justify-end border-t border-slate-100 pt-5">
                    <button type="submit"
                            class="rounded-lg bg-slate-900 px-6 py-2.5 text-sm font-semibold text-white hover:bg-slate-700 transition-colors">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>

        {{-- Update Password --}}
        <div class="rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-200 px-8 py-5">
                <h2 class="text-sm font-semibold text-slate-900">Ubah Password</h2>
                <p class="mt-1 text-xs text-slate-400">Gunakan password yang kuat dan unik untuk keamanan akun Anda.</p>
            </div>
            <form method="POST" action="{{ route('password.update') }}" class="px-8 py-6 space-y-5">
                @csrf
                @method('PUT')

                @if (session('status') === 'password-updated')
                    <div class="flex items-center gap-2 rounded-lg border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700">
                        <div class="h-2 w-2 rounded-full bg-slate-900 flex-shrink-0"></div>
                        Password berhasil diperbarui.
                    </div>
                @endif

                <div>
                    <label for="current_password" class="block text-sm font-semibold text-slate-700 mb-1.5">Password Saat Ini</label>
                    <input type="password" id="current_password" name="current_password"
                           class="w-full rounded-lg border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-900
                                  focus:border-slate-900 focus:outline-none focus:ring-2 focus:ring-slate-900/10
                                  @error('current_password', 'updatePassword') border-red-300 @enderror" />
                    @error('current_password', 'updatePassword') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-2 gap-5">
                    <div>
                        <label for="password" class="block text-sm font-semibold text-slate-700 mb-1.5">Password Baru</label>
                        <input type="password" id="password" name="password"
                               class="w-full rounded-lg border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-900
                                      focus:border-slate-900 focus:outline-none focus:ring-2 focus:ring-slate-900/10
                                      @error('password', 'updatePassword') border-red-300 @enderror" />
                        @error('password', 'updatePassword') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="password_confirmation" class="block text-sm font-semibold text-slate-700 mb-1.5">Konfirmasi Password</label>
                        <input type="password" id="password_confirmation" name="password_confirmation"
                               class="w-full rounded-lg border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-900
                                      focus:border-slate-900 focus:outline-none focus:ring-2 focus:ring-slate-900/10" />
                    </div>
                </div>

                <div class="flex justify-end border-t border-slate-100 pt-5">
                    <button type="submit"
                            class="rounded-lg bg-slate-900 px-6 py-2.5 text-sm font-semibold text-white hover:bg-slate-700 transition-colors">
                        Perbarui Password
                    </button>
                </div>
            </form>
        </div>

        {{-- Danger Zone --}}
        <div class="rounded-xl border border-red-200 bg-white shadow-sm">
            <div class="border-b border-red-100 px-8 py-5">
                <h2 class="text-sm font-semibold text-red-700">Hapus Akun</h2>
                <p class="mt-1 text-xs text-slate-400">Setelah akun dihapus, semua data dan dokumen akan dihapus permanen.</p>
            </div>
            <div class="px-8 py-6">
                <form method="POST" action="{{ route('profile.destroy') }}"
                      onsubmit="return confirm('Yakin ingin menghapus akun? Semua dokumen akan hilang permanen.')">
                    @csrf
                    @method('DELETE')
                    <div class="mb-4">
                        <label for="delete_password" class="block text-sm font-semibold text-slate-700 mb-1.5">Konfirmasi Password</label>
                        <input type="password" id="delete_password" name="password"
                               class="w-full max-w-sm rounded-lg border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-900
                                      focus:border-slate-900 focus:outline-none focus:ring-2 focus:ring-slate-900/10" />
                    </div>
                    <button type="submit"
                            class="rounded-lg border border-red-200 px-5 py-2.5 text-sm font-semibold text-red-600 hover:bg-red-50 transition-colors">
                        Hapus Akun Saya
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
