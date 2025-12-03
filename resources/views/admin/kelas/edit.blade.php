<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-extrabold text-2xl text-gray-800 leading-tight flex items-center gap-2">
                <i class="font-normal ri-calendar-line text-4xl"></i>
                {{ __('Kelas / Edit') }}
            </h2>
            <a href="{{ route('kelas.index') }}"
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
                    Edit Kelas
                </h3>

                <form method="POST" action="{{ route('kelas.update', $kelas->id) }}">
                    @csrf
                    @method('PUT')
                    
                    <!-- Kode  -->
                    <div class="mb-6">
                        <label for="nama_kelas" class="block text-md font-semibold text-gray-700 mb-2">
                            Nama Kelas
                        </label>
                        <input type="text" name="nama_kelas" class="w-full bg-gray-300 border-none p-4 rounded-xl focus:ring-2 focus:ring-indigo-500 transition duration-150 text-gray-700 text-lg placeholder-gray-400" placeholder="Contoh: X - 1" required value="{{ $kelas->nama_kelas }}">
                    </div>

                    <!-- Nama -->
                    <div class="flex justify-between gap-10">
                        <!-- Kode  -->
                        <div class="mb-6 w-1/2">
                            <label for="level_kelas" class="block text-md font-semibold text-gray-700 mb-2">
                                Level Kelas
                            </label>
                            <input type="text" name="level_kelas"
                                class="w-full bg-gray-300 border-none p-4 rounded-xl focus:ring-2 focus:ring-indigo-500 transition duration-150 text-gray-700 text-lg placeholder-gray-400"
                                placeholder="Contoh: 11" value="{{ $kelas->level_kelas }}" required>
                        </div>

                        <!-- Nama -->
                        <div class="mb-6 w-1/2">
                            <label for="kode_jurusan" class="block text-md font-semibold text-gray-700 mb-2">
                                Jurusan
                            </label>
                            <select name="kode_jurusan" onfocus="this.size=4" onblur="this.size=1" onchange="this.size=1; this.blur()" size="1"
                                class="w-full bg-gray-300 border-none p-4 rounded-xl focus:ring-2 focus:ring-indigo-500 transition duration-150 text-gray-700 text-lg placeholder-gray-400 cursor-pointer apperance-none"
                                required>
                                <option value="" selected disabled>-- Pilih Jurusan --</option>
                                @foreach ($jurusan as $j)
                                    <option value="{{ $j->kode_jurusan }}" {{ $j->kode_jurusan == $kelas->jurusan->kode_jurusan ? 'selected' : '' }}>{{ $j->nama_jurusan }}</option>
                                @endforeach
                            </select>
                        </div>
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