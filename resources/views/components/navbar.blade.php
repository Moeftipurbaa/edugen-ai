@props(['pageTitle' => 'Dashboard', 'pageSubtitle' => 'Generator Administrasi Guru Kurikulum Merdeka'])

<header class="sticky top-0 z-10 flex h-16 items-center justify-between border-b border-slate-200 bg-white px-6">
    {{-- Page Title --}}
    <div>
        <h1 class="text-base font-semibold text-slate-900">{{ $pageTitle }}</h1>
        <p class="text-xs text-slate-400">{{ $pageSubtitle }}</p>
    </div>

    {{-- Right Actions --}}
    <div class="flex items-center gap-3">
        <a href="{{ route('documents.create') }}"
           class="inline-flex items-center gap-2 rounded-lg bg-slate-900 px-4 py-2 text-xs font-semibold text-white transition-colors hover:bg-slate-700">
            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
            </svg>
            Buat Dokumen
        </a>

        {{-- User Menu --}}
        <div class="relative group">
            <button id="user-menu-btn"
                    onclick="document.getElementById('user-dropdown').classList.toggle('hidden')"
                    class="flex items-center gap-2 rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-medium text-slate-700 transition-colors hover:bg-slate-50">
                <div class="h-6 w-6 rounded-full bg-slate-200 flex items-center justify-center">
                    <span class="text-xs font-semibold text-slate-600">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </span>
                </div>
                <span class="hidden sm:block max-w-24 truncate">{{ auth()->user()->name }}</span>
                <svg class="h-3.5 w-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                </svg>
            </button>

            <div id="user-dropdown"
                 class="hidden absolute right-0 mt-2 w-48 rounded-lg border border-slate-200 bg-white shadow-lg py-1 z-20">
                <a href="{{ route('profile.edit') }}"
                   class="flex items-center gap-2 px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">
                    <svg class="h-4 w-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                    Profil Guru
                </a>
                <div class="my-1 border-t border-slate-100"></div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="flex w-full items-center gap-2 px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">
                        <svg class="h-4 w-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </div>
</header>

<script>
    // Close dropdown when clicking outside
    document.addEventListener('click', function(e) {
        const btn = document.getElementById('user-menu-btn');
        const dropdown = document.getElementById('user-dropdown');
        if (btn && dropdown && !btn.contains(e.target)) {
            dropdown.classList.add('hidden');
        }
    });
</script>
