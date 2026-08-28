<x-guest-layout>
    <x-slot name="title">Lupa Password</x-slot>

    <div>
        <h2 class="text-2xl font-bold text-slate-900">Lupa Password</h2>
        <p class="mt-1 text-sm text-slate-500">Masukkan email Anda untuk menerima tautan reset password.</p>
    </div>

    @if (session('status'))
        <div class="mt-4 rounded-lg border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}" class="mt-8 space-y-5">
        @csrf
        <div>
            <label for="email" class="block text-sm font-semibold text-slate-700 mb-1.5">Alamat Email</label>
            <input type="email" id="email" name="email"
                   value="{{ old('email') }}"
                   required autofocus
                   placeholder="guru@sekolah.ac.id"
                   class="w-full rounded-lg border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-900 placeholder-slate-400
                          focus:border-slate-900 focus:outline-none focus:ring-2 focus:ring-slate-900/10
                          @error('email') border-red-300 @enderror" />
            @error('email') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
        </div>
        <button type="submit"
                class="w-full rounded-lg bg-slate-900 px-4 py-3 text-sm font-semibold text-white hover:bg-slate-700 transition-colors">
            Kirim Tautan Reset
        </button>
        <p class="text-center text-sm text-slate-500">
            Ingat password?
            <a href="{{ route('login') }}" class="font-semibold text-slate-900 hover:underline">Masuk di sini</a>
        </p>
    </form>
</x-guest-layout>
