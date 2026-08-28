<x-guest-layout>
    <x-slot name="title">Daftar</x-slot>

    <div>
        <h2 class="text-2xl font-bold text-slate-900">Buat Akun</h2>
        <p class="mt-1 text-sm text-slate-500">Daftar gratis dan mulai generate dokumen Anda.</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="mt-8 space-y-5">
        @csrf

        <div>
            <label for="name" class="block text-sm font-semibold text-slate-700 mb-1.5">Nama Lengkap</label>
            <input type="text" id="name" name="name"
                   value="{{ old('name') }}"
                   required autofocus autocomplete="name"
                   placeholder="Nama lengkap Anda"
                   class="w-full rounded-lg border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-900 placeholder-slate-400
                          focus:border-slate-900 focus:outline-none focus:ring-2 focus:ring-slate-900/10
                          @error('name') border-red-300 @enderror" />
            @error('name') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="email" class="block text-sm font-semibold text-slate-700 mb-1.5">Alamat Email</label>
            <input type="email" id="email" name="email"
                   value="{{ old('email') }}"
                   required autocomplete="username"
                   placeholder="guru@sekolah.ac.id"
                   class="w-full rounded-lg border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-900 placeholder-slate-400
                          focus:border-slate-900 focus:outline-none focus:ring-2 focus:ring-slate-900/10
                          @error('email') border-red-300 @enderror" />
            @error('email') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label for="password" class="block text-sm font-semibold text-slate-700 mb-1.5">Password</label>
                <input type="password" id="password" name="password"
                       required autocomplete="new-password"
                       class="w-full rounded-lg border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-900
                              focus:border-slate-900 focus:outline-none focus:ring-2 focus:ring-slate-900/10
                              @error('password') border-red-300 @enderror" />
                @error('password') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="password_confirmation" class="block text-sm font-semibold text-slate-700 mb-1.5">Konfirmasi</label>
                <input type="password" id="password_confirmation" name="password_confirmation"
                       required autocomplete="new-password"
                       class="w-full rounded-lg border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-900
                              focus:border-slate-900 focus:outline-none focus:ring-2 focus:ring-slate-900/10" />
            </div>
        </div>

        <button type="submit"
                class="w-full rounded-lg bg-slate-900 px-4 py-3 text-sm font-semibold text-white hover:bg-slate-700 transition-colors">
            Daftar Sekarang
        </button>

        <p class="text-center text-sm text-slate-500">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="font-semibold text-slate-900 hover:underline">Masuk di sini</a>
        </p>
    </form>
</x-guest-layout>
