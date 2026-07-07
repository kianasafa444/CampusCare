<x-admin-layout>
    <div class="p-4 sm:p-6 lg:p-8">
        <div class="mb-8">
            <h1 class="text-2xl font-bold text-gray-800">Dashboard Admin</h1>
            <p class="text-gray-500 mt-1">Selamat datang kembali, {{ Auth::user()->name }}!</p>
        </div>

        {{-- Stat Cards --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 hover:shadow-md transition">
                <div class="flex items-center justify-between mb-3">
                    <span class="p-2.5 bg-emerald-100 rounded-xl">
                        <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </span>
                    <span class="text-xs font-medium text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-full">Total</span>
                </div>
                <p class="text-2xl font-bold text-gray-800">{{ $totalReports }}</p>
                <p class="text-xs text-gray-500 mt-1">Total Laporan</p>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 hover:shadow-md transition">
                <div class="flex items-center justify-between mb-3">
                    <span class="p-2.5 bg-yellow-100 rounded-xl">
                        <svg class="w-5 h-5 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </span>
                    <span class="text-xs font-medium text-yellow-600 bg-yellow-50 px-2 py-0.5 rounded-full">{{ $pending }}</span>
                </div>
                <p class="text-2xl font-bold text-gray-800">{{ $pending }}</p>
                <p class="text-xs text-gray-500 mt-1">Pending</p>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 hover:shadow-md transition">
                <div class="flex items-center justify-between mb-3">
                    <span class="p-2.5 bg-blue-100 rounded-xl">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                    </span>
                    <span class="text-xs font-medium text-blue-600 bg-blue-50 px-2 py-0.5 rounded-full">{{ $onProgress }}</span>
                </div>
                <p class="text-2xl font-bold text-gray-800">{{ $onProgress }}</p>
                <p class="text-xs text-gray-500 mt-1">On Progress</p>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 hover:shadow-md transition">
                <div class="flex items-center justify-between mb-3">
                    <span class="p-2.5 bg-teal-100 rounded-xl">
                        <svg class="w-5 h-5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </span>
                    <span class="text-xs font-medium text-teal-600 bg-teal-50 px-2 py-0.5 rounded-full">{{ $completed }}</span>
                </div>
                <p class="text-2xl font-bold text-gray-800">{{ $completed }}</p>
                <p class="text-xs text-gray-500 mt-1">Completed</p>
            </div>
        </div>

        {{-- Additional stat row --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-8">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
                <div class="flex items-center gap-4">
                    <span class="p-3 bg-red-100 rounded-xl">
                        <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </span>
                    <div>
                        <p class="text-sm text-gray-500">Ditolak</p>
                        <p class="text-xl font-bold text-gray-800">{{ $rejected }}</p>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
                <div class="flex items-center gap-4">
                    <span class="p-3 bg-indigo-100 rounded-xl">
                        <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </span>
                    <div>
                        <p class="text-sm text-gray-500">Pelapor Unik</p>
                        <p class="text-xl font-bold text-gray-800">{{ \App\Models\Report::distinct('user_id')->count('user_id') }}</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Recent Reports Table --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-6 border-b border-gray-100">
                <h2 class="text-lg font-semibold text-gray-800">Laporan Terbaru</h2>
            </div>

            @if($recentReports->isEmpty())
                <div class="p-12 text-center">
                    <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <p class="text-gray-500">Belum ada laporan masuk.</p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="bg-gray-50">
                                <th class="text-left py-3.5 px-6 font-semibold text-gray-500 text-xs uppercase tracking-wider">Judul</th>
                                <th class="text-left py-3.5 px-6 font-semibold text-gray-500 text-xs uppercase tracking-wider">Pelapor</th>
                                <th class="text-left py-3.5 px-6 font-semibold text-gray-500 text-xs uppercase tracking-wider">Kategori</th>
                                <th class="text-left py-3.5 px-6 font-semibold text-gray-500 text-xs uppercase tracking-wider">Status</th>
                                <th class="text-left py-3.5 px-6 font-semibold text-gray-500 text-xs uppercase tracking-wider">Tanggal</th>
                                <th class="text-left py-3.5 px-6 font-semibold text-gray-500 text-xs uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($recentReports as $report)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="py-4 px-6">
                                    <a href="{{ route('admin.reports.show', $report) }}" class="text-emerald-600 hover:text-emerald-700 font-medium">
                                        {{ $report->title }}
                                    </a>
                                </td>
                                <td class="py-4 px-6">
                                    <div class="flex items-center gap-2">
                                        <div class="w-7 h-7 rounded-full bg-gray-200 flex items-center justify-center text-xs font-medium text-gray-600">
                                            {{ substr($report->user->name, 0, 1) }}
                                        </div>
                                        <span class="text-gray-600">{{ $report->user->name }}</span>
                                    </div>
                                </td>
                                <td class="py-4 px-6">
                                    <span class="px-2.5 py-1 bg-gray-100 text-gray-600 rounded-lg text-xs font-medium">
                                        {{ $report->category }}
                                    </span>
                                </td>
                                <td class="py-4 px-6">
                                    @include('components.status-badge', ['status' => $report->status])
                                </td>
                                <td class="py-4 px-6 text-gray-500 whitespace-nowrap">{{ $report->created_at->format('d M Y') }}</td>
                                <td class="py-4 px-6">
                                    <a href="{{ route('admin.reports.show', $report) }}" class="text-emerald-600 hover:text-emerald-700 font-medium text-sm">Detail</a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="p-4 border-t border-gray-100 text-right">
                    <a href="{{ route('admin.reports.index') }}" class="text-sm text-emerald-600 hover:text-emerald-700 font-medium">Lihat Semua &rarr;</a>
                </div>
            @endif
        </div>
    </div>
</x-admin-layout>
