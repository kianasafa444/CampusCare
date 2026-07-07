<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'CampusCare') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-slate-50">
    <div class="min-h-screen flex">
        <div class="hidden lg:flex lg:w-1/2 bg-gradient-to-br from-emerald-700 via-emerald-600 to-teal-500 relative overflow-hidden">
            <div class="absolute inset-0 opacity-10">
                <div class="absolute -top-24 -right-24 w-96 h-96 bg-white rounded-full"></div>
                <div class="absolute -bottom-32 -left-32 w-[30rem] h-[30rem] bg-white rounded-full"></div>
            </div>
            <div class="relative flex flex-col justify-center px-16 text-white">
                <div class="mb-8">
                    <h1 class="text-4xl font-bold mb-2">CampusCare</h1>
                    <p class="text-emerald-100 text-lg">Sistem Pelaporan Kerusakan Fasilitas Kampus</p>
                </div>
                <ul class="space-y-4">
                    <li class="flex items-center gap-3">
                        <svg class="w-6 h-6 text-emerald-200 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span class="text-emerald-50">Laporkan kerusakan dengan mudah</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <svg class="w-6 h-6 text-emerald-200 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span class="text-emerald-50">Pantau status laporan secara real-time</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <svg class="w-6 h-6 text-emerald-200 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span class="text-emerald-50">Bantu jaga fasilitas kampus tetap optimal</span>
                    </li>
                </ul>
                <div class="mt-12 pt-8 border-t border-emerald-500">
                    <p class="text-emerald-200 text-sm">&copy; {{ date('Y') }} CampusCare. All rights reserved.</p>
                </div>
            </div>
        </div>

        <div class="flex-1 flex flex-col justify-center px-6 py-12 lg:px-16">
            <div class="sm:mx-auto sm:w-full sm:max-w-md">
                <div class="text-center lg:text-left mb-8">
                    <a href="/" class="inline-flex items-center gap-2 text-emerald-700 font-bold text-2xl">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                        CampusCare
                    </a>
                </div>
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </div>
</body>
</html>
