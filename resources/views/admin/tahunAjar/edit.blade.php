<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-extrabold text-2xl text-gray-800 leading-tight flex items-center gap-2">
                <i class="font-normal ri-calendar-line text-4xl"></i>
                {{ __('Tahun Ajar / Edit') }}
            </h2>
            <a href="{{ route('tahunAjar.index') }}"
                class="bg-gray-200 h-10 flex items-center px-10 rounded-full hover:bg-gray-400 transition duration-150 ease-in-out flex gap-2">
                <span><-</span>
                Kembali
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-14 py-4 rounded-2xl sm:px-6 lg:px-8 bg-white border border-gray-100 shadowCard">
            <div class="p-6">
                <h3 class="font-inter text-3xl font-extrabold text-gray-800 border-b pb-4 mb-6">
                    Edit Tahun Ajar
                </h3>

                <form method="POST" action="{{ route('tahunAjar.update', $tahunAjar->id) }}">
                    @csrf
                    @method('PUT')
                    
                    <!-- Kode  -->
                    <div class="mb-6">
                        <label for="kode_tahun_ajar" class="block text-md font-semibold text-gray-700 mb-2">
                            Kode Tahun Ajar
                        </label>
                        <input type="text" name="kode_tahun_ajar" class="w-full bg-gray-300 border-none p-4 rounded-xl focus:ring-2 focus:ring-indigo-500 transition duration-150 text-gray-700 text-lg placeholder-gray-400" placeholder="Contoh: AKT - 01" required value="{{ $tahunAjar->kode_tahun_ajar }}">
                    </div>

                    <!-- Nama -->
                    <div class="mb-6">
                        <label for="nama_tahun_ajar" class="block text-md font-semibold text-gray-700 mb-2">
                            Nama Tahun Ajar
                        </label>
                        <input type="text" name="nama_tahun_ajar" class="w-full bg-gray-300 border-none p-4 rounded-xl focus:ring-2 focus:ring-indigo-500 transition duration-150 text-gray-700 text-lg placeholder-gray-400" placeholder="Contoh: 2024/2025" required value="{{ $tahunAjar->nama_tahun_ajar }}">
                    </div>

                    <div class="border-t border-gray-200 mt-8 pt-6 flex justify-end">
                        <button type="submit" class="bg-gray-300 text-gray-700 hover:bg-slate-400 transition duration-150 ease-in-out font-semibold px-6 py-2 rounded-lg hover:bg-gray-300 transition duration-150 ease-in-out shadow-sm">
                            Ubah Data
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>