<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-bold text-gray-800">Buat Laporan Baru</h2>
            <p class="text-sm text-gray-500 mt-1">Laporkan kerusakan fasilitas kampus yang Anda temukan</p>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 sm:p-8">
                <form action="{{ route('student.reports.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-5">
                        <label for="title" class="block text-sm font-medium text-gray-700 mb-1.5">Judul Laporan <span class="text-red-500">*</span></label>
                        <input type="text" id="title" name="title" value="{{ old('title') }}"
                               class="w-full rounded-xl border-gray-200 bg-gray-50 focus:border-emerald-500 focus:ring-emerald-500 focus:bg-white transition"
                               placeholder="Contoh: Keran air rusak di toilet">
                        <x-input-error :messages="$errors->get('title')" class="mt-2" />
                    </div>

                    <div class="mb-5">
                        <label for="category" class="block text-sm font-medium text-gray-700 mb-1.5">Kategori <span class="text-red-500">*</span></label>
                        <select id="category" name="category"
                                class="w-full rounded-xl border-gray-200 bg-gray-50 focus:border-emerald-500 focus:ring-emerald-500 focus:bg-white transition">
                            <option value="">Pilih kategori</option>
                            @foreach(['Fasilitas Air', 'Fasilitas Listrik', 'Fasilitas Toilet', 'Fasilitas Kelas', 'Fasilitas Laboratorium', 'Fasilitas Olahraga', 'Fasilitas Parkir', 'Lainnya'] as $cat)
                                <option value="{{ $cat }}" {{ old('category') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('category')" class="mt-2" />
                    </div>

                    <div class="mb-5">
                        <label for="location" class="block text-sm font-medium text-gray-700 mb-1.5">Lokasi <span class="text-red-500">*</span></label>
                        <input type="text" id="location" name="location" value="{{ old('location') }}"
                               class="w-full rounded-xl border-gray-200 bg-gray-50 focus:border-emerald-500 focus:ring-emerald-500 focus:bg-white transition"
                               placeholder="Contoh: Gedung A, Lantai 2, Ruang 203">
                        <x-input-error :messages="$errors->get('location')" class="mt-2" />
                    </div>

                    <div class="mb-5">
                        <label for="description" class="block text-sm font-medium text-gray-700 mb-1.5">Deskripsi <span class="text-red-500">*</span></label>
                        <textarea id="description" name="description" rows="5"
                                  class="w-full rounded-xl border-gray-200 bg-gray-50 focus:border-emerald-500 focus:ring-emerald-500 focus:bg-white transition"
                                  placeholder="Jelaskan detail kerusakan yang Anda temukan...">{{ old('description') }}</textarea>
                        <x-input-error :messages="$errors->get('description')" class="mt-2" />
                    </div>

                    <div class="mb-6">
                        <label for="photo" class="block text-sm font-medium text-gray-700 mb-1.5">Foto (opsional)</label>
                        <div class="relative">
                            <input type="file" id="photo" name="photo" accept="image/jpeg,image/png,image/jpg"
                                   class="w-full text-sm text-gray-500 file:mr-4 file:py-2.5 file:px-5 file:rounded-xl file:border-0 file:text-sm file:font-medium file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100 file:cursor-pointer transition">
                        </div>
                        <p class="text-xs text-gray-400 mt-1.5">Format: JPG, PNG. Maksimal 2MB</p>
                        <x-input-error :messages="$errors->get('photo')" class="mt-2" />
                    </div>

                    <div class="flex items-center gap-3 pt-4 border-t border-gray-100">
                        <button type="submit" class="bg-emerald-600 text-white px-6 py-2.5 rounded-xl font-medium hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 transition text-sm flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                            </svg>
                            Kirim Laporan
                        </button>
                        <a href="{{ route('student.reports.index') }}" class="text-sm font-medium text-gray-500 hover:text-gray-700 transition px-4 py-2.5">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
