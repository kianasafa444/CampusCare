<section>
    <div class="bg-white rounded-2xl shadow-sm border border-red-100 p-6">
        <header class="mb-6">
            <h2 class="text-lg font-semibold text-red-600">Hapus Akun</h2>
            <p class="text-sm text-gray-500 mt-1">Setelah akun dihapus, semua data akan dihapus permanen. Harap backup data penting Anda.</p>
        </header>

        <x-danger-button
            x-data=""
            x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
            class="bg-red-600 text-white px-6 py-2.5 rounded-xl font-medium hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition text-sm"
        >
            Hapus Akun
        </x-danger-button>

        <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
            <form method="post" action="{{ route('profile.destroy') }}" class="p-6">
                @csrf
                @method('delete')

                <h2 class="text-lg font-medium text-gray-800 mb-2">Apakah Anda yakin ingin menghapus akun?</h2>
                <p class="text-sm text-gray-500 mb-6">Setelah akun dihapus, semua data akan dihapus permanen. Masukkan password Anda untuk konfirmasi.</p>

                <div class="mb-4">
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                    <input id="password" name="password" type="password" class="w-full rounded-xl border-gray-200 bg-gray-50 focus:border-red-500 focus:ring-red-500 focus:bg-white transition" placeholder="Masukkan password">
                    <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2" />
                </div>

                <div class="flex justify-end gap-3">
                    <button type="button" x-on:click="$dispatch('close')" class="px-6 py-2.5 rounded-xl text-sm font-medium text-gray-600 hover:bg-gray-100 transition">
                        Batal
                    </button>
                    <button type="submit" class="bg-red-600 text-white px-6 py-2.5 rounded-xl font-medium hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition text-sm">
                        Hapus Akun
                    </button>
                </div>
            </form>
        </x-modal>
    </div>
</section>
