<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-bold text-gray-800">Profile Saya</h2>
        <p class="text-sm text-gray-500 mt-1">Kelola informasi akun Anda</p>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            @include('profile.partials.update-profile-information-form')

            @include('profile.partials.update-password-form')

            @include('profile.partials.delete-user-form')
        </div>
    </div>
</x-app-layout>
