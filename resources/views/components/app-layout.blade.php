@props(['pageTitle' => 'Dashboard', 'pageSubtitle' => 'Generator Administrasi Guru Kurikulum Merdeka'])

<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="description" content="Generator Administrasi Guru - RPP dan Modul Ajar berbasis AI Kurikulum Merdeka" />
    <title>{{ $pageTitle }} - EduGen AI</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full bg-slate-50 font-inter antialiased">
    <div class="flex h-full min-h-screen">
        {{-- Sidebar --}}
        <x-sidebar />

        {{-- Main Content --}}
        <div class="flex flex-1 flex-col min-w-0">
            {{-- Navbar --}}
            <x-navbar :page-title="$pageTitle" :page-subtitle="$pageSubtitle" />

            {{-- Page Content --}}
            <main class="flex-1 overflow-y-auto">
                <div class="px-6 py-8 max-w-7xl mx-auto">
                    {{-- Flash Messages --}}
                    @if (session('success'))
                        <div class="mb-6 flex items-center gap-3 rounded-lg border border-slate-200 bg-white px-4 py-3 text-sm text-slate-700 shadow-sm">
                            <div class="h-2 w-2 rounded-full bg-slate-900 flex-shrink-0"></div>
                            {{ session('success') }}
                        </div>
                    @endif

                    @if ($errors->has('ai_error'))
                        <div class="mb-6 flex items-center gap-3 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700 shadow-sm">
                            <div class="h-2 w-2 rounded-full bg-red-500 flex-shrink-0"></div>
                            {{ $errors->first('ai_error') }}
                        </div>
                    @endif

                    {{ $slot }}
                </div>
            </main>
        </div>
    </div>
</body>
</html>
