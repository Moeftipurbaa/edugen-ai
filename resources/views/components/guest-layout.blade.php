@props(['title' => 'Auth'])

<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>{{ $title }} - EduGen AI</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full bg-slate-50 font-inter antialiased">
    <div class="min-h-screen flex">
        {{-- Left Panel --}}
        <div class="hidden lg:flex w-1/2 bg-slate-900 flex-col items-center justify-center p-12 relative overflow-hidden">
            <div class="absolute inset-0 opacity-5">
                <div class="absolute top-10 left-10 h-32 w-32 rounded-full border-2 border-white"></div>
                <div class="absolute bottom-20 right-10 h-48 w-48 rounded-full border border-white"></div>
                <div class="absolute top-1/2 left-1/3 h-20 w-20 rounded-full border border-white"></div>
            </div>
            <div class="relative text-center text-white max-w-md">
            <div class="mx-auto mb-6 flex h-16 w-16 items-center justify-center rounded-2xl bg-white/10 backdrop-blur">
                    <svg class="h-9 w-9 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0112 20.055a11.952 11.952 0 01-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0112 20.055a11.952 11.952 0 01-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222"/>
                    </svg>
                </div>
                <h1 class="text-3xl font-bold">EduGen AI</h1>
                <p class="mt-3 text-lg text-slate-300 font-medium">Generator Administrasi Guru</p>
                <p class="mt-4 text-sm text-slate-400 leading-relaxed">
                    Buat RPP dan Modul Ajar berkualitas tinggi sesuai Kurikulum Merdeka dalam hitungan detik menggunakan kecerdasan buatan.
                </p>
                <div class="mt-10 grid grid-cols-3 gap-4 text-center">
                    @foreach([['RPP', 'Rencana Pembelajaran'], ['Modul', 'Ajar Lengkap'], ['Ekspor', 'PDF & DOCX']] as [$label, $sub])
                        <div class="rounded-xl bg-white/5 p-4">
                            <p class="text-sm font-semibold">{{ $label }}</p>
                            <p class="text-xs text-slate-400 mt-0.5">{{ $sub }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Right Panel --}}
        <div class="flex flex-1 flex-col items-center justify-center px-6 py-12">
            <div class="w-full max-w-sm">
                <div class="mb-8 text-center lg:hidden">
                        <div class="flex items-center justify-center gap-2.5 mb-1">
                            <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-slate-900 text-white shadow-sm flex-shrink-0">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0112 20.055a11.952 11.952 0 01-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0112 20.055a11.952 11.952 0 01-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222"/>
                                </svg>
                            </div>
                            <span class="text-2xl font-bold leading-none tracking-tight text-slate-900">EduGen <span class="text-emerald-500">AI</span></span>
                        </div>
                        <p class="text-sm text-slate-500">Administrasi Guru</p>
                    </div>
                {{ $slot }}
            </div>
        </div>
    </div>
</body>
</html>
