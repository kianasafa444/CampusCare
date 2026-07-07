<x-admin-layout>
    <div class="p-4 sm:p-6 lg:p-8">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Kelola Laporan</h1>
            <p class="text-gray-500 mt-1">Semua laporan kerusakan fasilitas kampus</p>
        </div>

        @if($reports->isEmpty())
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-12 text-center">
                <svg class="w-20 h-20 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                <h3 class="text-lg font-semibold text-gray-600 mb-2">Belum Ada Laporan</h3>
                <p class="text-gray-500">Belum ada laporan kerusakan yang masuk.</p>
            </div>
        @else
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="bg-gray-50">
                                <th class="text-left py-3.5 px-6 font-semibold text-gray-500 text-xs uppercase tracking-wider">No</th>
                                <th class="text-left py-3.5 px-6 font-semibold text-gray-500 text-xs uppercase tracking-wider">Judul</th>
                                <th class="text-left py-3.5 px-6 font-semibold text-gray-500 text-xs uppercase tracking-wider">Pelapor</th>
                                <th class="text-left py-3.5 px-6 font-semibold text-gray-500 text-xs uppercase tracking-wider">Kategori</th>
                                <th class="text-left py-3.5 px-6 font-semibold text-gray-500 text-xs uppercase tracking-wider">Lokasi</th>
                                <th class="text-left py-3.5 px-6 font-semibold text-gray-500 text-xs uppercase tracking-wider">Status</th>
                                <th class="text-left py-3.5 px-6 font-semibold text-gray-500 text-xs uppercase tracking-wider">Tanggal</th>
                                <th class="text-left py-3.5 px-6 font-semibold text-gray-500 text-xs uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($reports as $report)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="py-4 px-6 text-gray-500">{{ $loop->iteration }}</td>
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
                                <td class="py-4 px-6 text-gray-600">{{ $report->location }}</td>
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
            </div>
        @endif
    </div>
</x-admin-layout>
