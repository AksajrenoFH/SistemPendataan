<style>
    select option{
        padding: 10px;
    }
</style>
<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-extrabold text-2xl text-gray-800 leading-tight flex items-center gap-2">
                <i class="font-normal ri-calendar-line text-4xl"></i>
                {{ __('Siswa / Edit') }}
            </h2>
            <a href="{{ route('siswa.index') }}"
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
                    Edit Siswa
                </h3>

                <form method="POST" action="{{ route('siswa.update', $siswa->id) }}">
                    @csrf
                    @method('PUT')
                    
                    <div class="flex justify-between gap-10">
                        <!-- NISN -->
                        <div class="mb-6 w-1/2">
                            <label for="nisn" class="block text-md font-semibold text-gray-700 mb-2">
                                NISN
                            </label>
                            <input type="number" name="nisn"
                                class="w-full bg-gray-300 border-none p-4 rounded-xl focus:ring-2 focus:ring-indigo-500 transition duration-150 text-gray-700 text-lg placeholder-gray-400"
                                placeholder="Contoh: 1234567890" value="{{ $siswa->nisn }}" required>
                        </div>

                        <!-- Nama Lengkap -->
                        <div class="mb-6 w-1/2">
                            <label for="nama_lengkap" class="block text-md font-semibold text-gray-700 mb-2">
                                Nama Lengkap
                            </label>
                            <input type="text" name="nama_lengkap"
                                class="w-full bg-gray-300 border-none p-4 rounded-xl focus:ring-2 focus:ring-indigo-500 transition duration-150 text-gray-700 text-lg placeholder-gray-400"
                                placeholder="Masukkan nama lengkap" value="{{ $siswa->nama_lengkap }}" required>
                        </div>
                    </div>

                    <div class="flex justify-between gap-10">
                        <!-- Jenis Kelamin -->
                        <div class="mb-6 w-1/2">
                            <label for="jenis_kelamin" class="block text-md font-semibold text-gray-700 mb-2">
                                Jenis Kelamin
                            </label>
                            <select name="jenis_kelamin"
                                class="w-full bg-gray-300 border-none p-4 rounded-xl focus:ring-2 focus:ring-indigo-500 transition duration-150 text-gray-700 text-lg cursor-pointer"
                                required>
                                <option value="" disabled selected>-- Pilih Jenis Kelamin --</option>
                                <option value="laki-laki" {{ $siswa->jenis_kelamin == 'laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                                <option value="perempuan" {{  $siswa->jenis_kelamin == 'perempuan' ? 'selected' : '' }}>Perempuan</option>
                            </select>
                        </div>

                        <!-- Tanggal Lahir -->
                        <div class="mb-6 w-1/2">
                            <label for="tanggal_lahir" class="block text-md font-semibold text-gray-700 mb-2">
                                Tanggal Lahir
                            </label>
                            <input type="date" name="tanggal_lahir"
                                class="w-full bg-gray-300 border-none p-4 rounded-xl focus:ring-2 focus:ring-indigo-500 transition duration-150 text-gray-700 text-lg"
                                value="{{ old('tanggal_lahir', $siswa->tanggal_lahir ? $siswa->tanggal_lahir->format('Y-m-d') : '') }}" required>
                        </div>
                    </div>

                    <!-- Alamat -->
                    <div class="mb-6">
                        <label for="alamat" class="block text-md font-semibold text-gray-700 mb-2">
                            Alamat
                        </label>
                        <textarea name="alamat"
                            class="w-full bg-gray-300 border-none p-4 rounded-xl focus:ring-2 focus:ring-indigo-500 transition duration-150 text-gray-700 text-lg placeholder-gray-400"
                            placeholder="Masukkan alamat lengkap" required>{{ $siswa->alamat }}</textarea>
                    </div>

                    <div class="flex justify-between gap-10">
                        <!-- Kelas -->
                        <div class="mb-6 w-1/2">
                            <label for="kelas_id" class="block text-md font-semibold text-gray-700 mb-2">
                                Kelas
                            </label>
                            <select name="kelas_id" onfocus="this.size=4" onblur="this.size=1" onchange="this.size=1; this.blur()" size="1"
                                class="w-full bg-gray-300 border-none p-4 rounded-xl focus:ring-2 focus:ring-indigo-500 transition duration-150 text-gray-700 text-lg cursor-pointer"
                                required>
                                <option value="" disabled selected>-- Pilih Kelas --</option>
                                @foreach ($kelas as $k)
                                    <option value="{{ $k->id }}" {{ $siswa->kelas_id == $k->id ? 'selected' : '' }}>{{ $k->nama_kelas }}</option>
                                @endforeach
                            </select>
                        </div>


                        <!-- tahunAjar -->
                        <div class="mb-6 w-1/2">
                            <label for="tahun_ajar_id" class="block text-md font-semibold text-gray-700 mb-2">
                                Tahun Ajar
                            </label>
                            <select name="tahun_ajar_id" onfocus="this.size=4" onblur="this.size=1" onchange="this.size=1; this.blur()" size="1"
                                class="w-full bg-gray-300 border-none p-4 rounded-xl focus:ring-2 focus:ring-indigo-500 transition duration-150 text-gray-700 text-lg placeholder-gray-400 cursor-pointer apperance-none"
                                required>
                                <option value="" selected disabled>-- Pilih Tahun Ajar --</option>
                                @foreach ($tahunAjar as $t)
                                    <option value="{{ $t->nama_tahun_ajar }}" {{ $siswa->tahun_ajar_id == $t->id ? 'selected' : '' }}>{{ $t->nama_tahun_ajar }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>


                    <div class="border-t border-gray-200 mt-8 pt-6 flex justify-end">
                        <button type="submit"
                            class="bg-gray-300 text-gray-700 hover:bg-slate-400 transition duration-150 ease-in-out font-semibold px-6 py-2 rounded-lg hover:bg-gray-300 transition duration-150 ease-in-out shadow-sm">
                            + Tambah Data
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>