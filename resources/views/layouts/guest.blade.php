<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>{{ $title ?? 'Masuk' }} - EduGen AI</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full bg-slate-50 font-inter antialiased">
    <div class="min-h-screen flex">
        {{-- Left Panel --}}
        <div class="hidden lg:flex w-1/2 bg-slate-900 flex-col items-center justify-center p-12 relative overflow-hidden">
            {{-- Background Pattern --}}
            <div class="absolute inset-0 opacity-5">
                <div class="absolute top-10 left-10 h-32 w-32 rounded-full border-2 border-white"></div>
                <div class="absolute bottom-20 right-10 h-48 w-48 rounded-full border border-white"></div>
                <div class="absolute top-1/2 left-1/3 h-20 w-20 rounded-full border border-white"></div>
            </div>

            <div class="relative text-center text-white max-w-md">
                <div class="mx-auto mb-6 flex h-16 w-16 items-center justify-center rounded-2xl bg-white/10 backdrop-blur">
                    <svg class="h-8 w-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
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
                {{-- Mobile Brand --}}
                <div class="mb-8 text-center lg:hidden">
                    <h1 class="text-2xl font-bold text-slate-900">EduGen AI</h1>
                    <p class="text-sm text-slate-500">Generator Administrasi Guru</p>
                </div>

                {{ $slot }}
            </div>
        </div>
    </div>
</body>
</html>
