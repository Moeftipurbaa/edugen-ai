<x-guest-layout>
    <x-slot name="title">Reset Password</x-slot>

    <div>
        <h2 class="text-2xl font-bold text-slate-900">Reset Password</h2>
        <p class="mt-1 text-sm text-slate-500">Buat password baru untuk akun Anda.</p>
    </div>

    <form method="POST" action="{{ route('password.store') }}" class="mt-8 space-y-5">
        @csrf

        <input type="hidden" name="token" value="{{ $request->route('token') }}" />

        <div>
            <label for="email" class="block text-sm font-semibold text-slate-700 mb-1.5">Email</label>
            <input type="email" id="email" name="email"
                   value="{{ old('email', $request->email) }}"
                   required autofocus
                   class="w-full rounded-lg border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-900
                          focus:border-slate-900 focus:outline-none focus:ring-2 focus:ring-slate-900/10
                          @error('email') border-red-300 @enderror" />
            @error('email') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="password" class="block text-sm font-semibold text-slate-700 mb-1.5">Password Baru</label>
            <input type="password" id="password" name="password"
                   required autocomplete="new-password"
                   class="w-full rounded-lg border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-900
                          focus:border-slate-900 focus:outline-none focus:ring-2 focus:ring-slate-900/10
                          @error('password') border-red-300 @enderror" />
            @error('password') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="password_confirmation" class="block text-sm font-semibold text-slate-700 mb-1.5">Konfirmasi Password</label>
            <input type="password" id="password_confirmation" name="password_confirmation"
                   required autocomplete="new-password"
                   class="w-full rounded-lg border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-900
                          focus:border-slate-900 focus:outline-none focus:ring-2 focus:ring-slate-900/10" />
        </div>

        <button type="submit"
                class="w-full rounded-lg bg-slate-900 px-4 py-3 text-sm font-semibold text-white hover:bg-slate-700 transition-colors">
            Reset Password
        </button>
    </form>
</x-guest-layout>
