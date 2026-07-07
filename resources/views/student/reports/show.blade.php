<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-bold text-gray-800">Detail Laporan</h2>
            <p class="text-sm text-gray-500 mt-1">Informasi lengkap laporan kerusakan</p>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mb-4">
                <a href="{{ route('student.reports.index') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-emerald-600 hover:text-emerald-700 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                    Kembali ke daftar
                </a>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                @if($report->photo)
                <div class="w-full h-64 sm:h-80 overflow-hidden bg-gray-100">
                    <img src="{{ asset('storage/' . $report->photo) }}" alt="Foto laporan" class="w-full h-full object-cover">
                </div>
                @endif

                <div class="p-6 sm:p-8">
                    <div class="flex flex-wrap items-center gap-2 mb-4">
                        <span class="px-3 py-1 bg-gray-100 text-gray-600 rounded-lg text-xs font-medium">
                            {{ $report->category }}
                        </span>
                        @include('components.status-badge', ['status' => $report->status])
                    </div>

                    <h1 class="text-2xl font-bold text-gray-800 mb-6">{{ $report->title }}</h1>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
                        <div class="bg-gray-50 rounded-xl p-4">
                            <p class="text-xs font-medium text-gray-500 uppercase tracking-wider mb-1">Lokasi</p>
                            <p class="text-gray-800 font-medium flex items-center gap-1.5">
                                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                {{ $report->location }}
                            </p>
                        </div>
                        <div class="bg-gray-50 rounded-xl p-4">
                            <p class="text-xs font-medium text-gray-500 uppercase tracking-wider mb-1">Tanggal Laporan</p>
                            <p class="text-gray-800 font-medium">{{ $report->created_at->format('d M Y, H:i') }}</p>
                        </div>
                        <div class="bg-gray-50 rounded-xl p-4">
                            <p class="text-xs font-medium text-gray-500 uppercase tracking-wider mb-1">Terakhir Diperbarui</p>
                            <p class="text-gray-800 font-medium">{{ $report->updated_at->format('d M Y, H:i') }}</p>
                        </div>
                        <div class="bg-gray-50 rounded-xl p-4">
                            <p class="text-xs font-medium text-gray-500 uppercase tracking-wider mb-1">Status</p>
                            <p class="text-gray-800 font-medium">{{ $report->status }}</p>
                        </div>
                    </div>

                    <div>
                        <h3 class="text-sm font-medium text-gray-500 mb-2">Deskripsi</h3>
                        <p class="text-gray-700 leading-relaxed whitespace-pre-line">{{ $report->description }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
