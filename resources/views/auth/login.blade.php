<x-guest-layout title="Masuk">

    <div>
        <h2 class="text-2xl font-bold text-slate-900">Selamat Datang</h2>
        <p class="mt-1 text-sm text-slate-500">Masuk ke akun Anda untuk melanjutkan.</p>
    </div>

    @if (session('status'))
        <div class="mt-4 rounded-lg border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="mt-8 space-y-5">
        @csrf

        <div>
            <label for="email" class="block text-sm font-semibold text-slate-700 mb-1.5">Email</label>
            <input type="email" id="email" name="email"
                   value="{{ old('email') }}"
                   required autofocus autocomplete="username"
                   placeholder="guru@sekolah.ac.id"
                   class="w-full rounded-lg border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-900 placeholder-slate-400
                          focus:border-slate-900 focus:outline-none focus:ring-2 focus:ring-slate-900/10
                          @error('email') border-red-300 @enderror" />
            @error('email') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
        </div>

        <div>
            <div class="flex items-center justify-between mb-1.5">
                <label for="password" class="block text-sm font-semibold text-slate-700">Password</label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-xs text-slate-500 hover:text-slate-900 transition-colors">Lupa password?</a>
                @endif
            </div>
            <input type="password" id="password" name="password"
                   required autocomplete="current-password"
                   class="w-full rounded-lg border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-900 placeholder-slate-400
                          focus:border-slate-900 focus:outline-none focus:ring-2 focus:ring-slate-900/10
                          @error('password') border-red-300 @enderror" />
            @error('password') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
        </div>

        <div class="flex items-center gap-2">
            <input type="checkbox" id="remember_me" name="remember"
                   class="h-4 w-4 rounded border-slate-300 text-slate-900 focus:ring-slate-900/20" />
            <label for="remember_me" class="text-sm text-slate-600">Ingat saya</label>
        </div>

        <button type="submit"
                class="w-full rounded-lg bg-slate-900 px-4 py-3 text-sm font-semibold text-white hover:bg-slate-700 transition-colors">
            Masuk
        </button>

        @if (Route::has('register'))
            <p class="text-center text-sm text-slate-500">
                Belum punya akun?
                <a href="{{ route('register') }}" class="font-semibold text-slate-900 hover:underline">Daftar sekarang</a>
            </p>
        @endif
    </form>
</x-guest-layout>
