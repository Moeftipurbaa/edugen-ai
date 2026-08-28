<x-guest-layout>
    <x-slot name="title">Verifikasi Email</x-slot>
    <div>
        <h2 class="text-2xl font-bold text-slate-900">Verifikasi Email</h2>
        <p class="mt-2 text-sm text-slate-500">
            Terima kasih sudah mendaftar. Silakan periksa email Anda dan klik tautan verifikasi yang telah kami kirimkan.
        </p>
    </div>
    @if (session('status') == 'verification-link-sent')
        <div class="mt-4 rounded-lg border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700">
            Tautan verifikasi baru telah dikirimkan ke alamat email Anda.
        </div>
    @endif
    <div class="mt-6 flex items-center gap-4">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="rounded-lg bg-slate-900 px-5 py-2.5 text-sm font-semibold text-white hover:bg-slate-700 transition-colors">
                Kirim Ulang Email
            </button>
        </form>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="text-sm text-slate-500 hover:text-slate-900">Keluar</button>
        </form>
    </div>
</x-guest-layout>
