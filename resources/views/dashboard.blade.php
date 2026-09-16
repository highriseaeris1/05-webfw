<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Dashboard POS Barokah Mart</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <x-card>
                <h3 class="text-lg font-semibold text-gray-800">Ringkasan Hari Ini</h3>
                <p class="text-gray-600 mt-1">Selamat datang kembali, <span class="font-medium text-gray-900">{{ auth()->user()->name }}</span>. Anda login dengan hak akses <span class="font-semibold text-indigo-600 uppercase">{{ auth()->user()->role }}</span>.</p>
            </x-card>
        </div>
    </div>
</x-app-layout>
