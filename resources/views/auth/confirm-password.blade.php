<x-guest-layout>
    <x-slot name="title">Konfirmasi Password</x-slot>

    <div>
        <h2 class="text-2xl font-bold text-slate-900">Konfirmasi Password</h2>
        <p class="mt-1 text-sm text-slate-500">
            Ini adalah area aman. Konfirmasi password Anda sebelum melanjutkan.
        </p>
    </div>

    <form method="POST" action="{{ route('password.confirm') }}" class="mt-8 space-y-5">
        @csrf

        <div>
            <label for="password" class="block text-sm font-semibold text-slate-700 mb-1.5">Password</label>
            <input type="password" id="password" name="password"
                   required autocomplete="current-password"
                   class="w-full rounded-lg border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-900
                          focus:border-slate-900 focus:outline-none focus:ring-2 focus:ring-slate-900/10
                          @error('password') border-red-300 @enderror" />
            @error('password') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
        </div>

        <button type="submit"
                class="w-full rounded-lg bg-slate-900 px-4 py-3 text-sm font-semibold text-white hover:bg-slate-700 transition-colors">
            Konfirmasi
        </button>
    </form>
</x-guest-layout>
