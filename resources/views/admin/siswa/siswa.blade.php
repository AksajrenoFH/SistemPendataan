<x-app-layout>
    <x-slot name="header">
        {{-- Mengganti 'mx-auto' dengan padding horizontal agar lebih rapi di mobile --}}
        <div class="px-4 sm:px-6 lg:px-8">
            <h2 class="font-extrabold text-xl sm:text-2xl text-gray-800 leading-tight flex items-center gap-2">
                <i class="font-normal ri-user-2-line text-3xl sm:text-4xl"></i>
                {{ __('Siswa / Admin') }}
            </h2>
        </div>
    </x-slot>

    <div class="py-6 sm:py-12">
        {{-- Penyesuaian container utama --}}
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-2xl border border-gray-100 shadowCard p-4 sm:p-6">

                {{-- FILTER & ACTION BAR: Dibuat responsif penuh --}}
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 py-4">

                    {{-- Form Pencarian dan Filter --}}
                    {{-- Di mobile, form akan mengambil lebar penuh (w-full) dan isinya akan wrap --}}
                    <form action="{{ route('siswa.index') }}" method="GET" class="w-full sm:w-auto">

                        {{-- Flex-wrap untuk elemen di dalam form --}}
                        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">

                            {{-- Input Cari --}}
                            <div class="relative w-full sm:w-[200px]">
                                <input type="text" name="cari" value="{{ request('cari') }}"
                                    class="bg-gray-300 border-none rounded-full h-10 pl-12 pr-6 w-full focus:ring-0 focus:outline-none text-sm"
                                    placeholder="Cari data...">
                                <div class="absolute top-1/2 -translate-y-1/2 left-4">
                                    <i class="ri-search-line text-gray-500"></i>
                                </div>
                            </div>

                            {{-- Container Selects: Gunakan flex-wrap untuk menumpuk di mobile --}}
                            <div class="flex flex-wrap gap-3 w-full sm:w-auto">
                                {{-- Select Jenis Kelamin --}}
                                <select name="filter_jk"
                                    class="bg-gray-200 h-10 px-5 pr-10 rounded-full focus:ring-0 focus:outline-none text-gray-700 text-sm w-full sm:w-auto">
                                    <option value="" selected disabled>Jenis Kelamin</option>
                                    <option value="all">Semua</option>
                                    <option value="laki-laki" {{ request('filter_jk') == 'laki-laki' ? 'selected' : '' }}>
                                        Laki-laki</option>
                                    <option value="perempuan" {{ request('filter_jk') == 'perempuan' ? 'selected' : '' }}>
                                        Perempuan</option>
                                </select>

                                {{-- Select Kelas --}}
                                <select name="filter_kelas"
                                    class="bg-gray-200 h-10 px-5 pr-10 rounded-full focus:ring-0 focus:outline-none text-gray-700 text-sm w-full sm:w-auto">
                                    <option value="" selected disabled>Kelas</option>
                                    <option value="all">Semua</option>
                                    @foreach ($kelas as $k)
                                        <option value="{{ $k->id }}" {{ request('filter_kelas') == $k->id ? 'selected' : '' }}>
                                            {{ $k->nama_kelas }}
                                        </option>
                                    @endforeach
                                </select>

                                {{-- Select Tahun Ajar --}}
                                <select name="filter_tahun"
                                    class="bg-gray-200 h-10 px-5 pr-10 rounded-full focus:ring-0 focus:outline-none text-gray-700 text-sm w-full sm:w-auto">
                                    <option value="" selected disabled>Tahun Ajar</option>
                                    <option value="all">Semua</option>
                                    @foreach ($tahunAjar as $t)
                                        <option value="{{ $t->id }}" {{ request('filter_tahun') == $t->kode_tahun_ajar ? 'selected' : '' }}>
                                            {{ $t->nama_tahun_ajar }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Tombol Cari (bersebelahan dengan filter di desktop, di baris baru di mobile) --}}
                            <button type="submit"
                                class="bg-slate-400 hover:bg-slate-500 transition text-white h-10 px-6 rounded-full font-semibold flex items-center justify-center gap-2 text-sm w-full sm:w-auto">
                                <i class="ri-search-line"></i>
                                <span>Cari</span>
                            </button>

                        </div>

                    </form>


                    {{-- Tombol Tambah Data --}}
                    <a href="{{ route('siswa.create') }}"
                        class="bg-gray-200 h-10 flex items-center px-6 rounded-full hover:bg-gray-400 transition duration-150 ease-in-out w-full sm:w-auto justify-center sm:justify-start text-sm sm:text-base">
                        <span>+ Tambah Data</span>
                    </a>

                </div>
                
                {{-- Horizontal Rule untuk pemisah --}}
                <hr class="my-4">

                {{-- Tabel Data --}}
                <div class="overflow-x-auto my-4 sm:my-8 rounded-lg border border-gray-400">
                    <table class="min-w-full bg-white">
                        <thead>
                            <tr class="bg-gray-100 text-gray-600 text-xs sm:text-sm">
                                <th class="px-3 sm:px-6 py-3 text-left font-bold w-10">No</th>
                                <th class="px-3 sm:px-6 py-3 text-left font-semibold">NISN</th>
                                <th class="px-3 sm:px-6 py-3 text-left font-semibold">Nama Lengkap</th>
                                <th class="px-3 sm:px-6 py-3 text-center font-semibold">JK</th>
                                <th class="px-3 sm:px-6 py-3 text-center font-semibold">Jurusan</th>
                                <th class="px-3 sm:px-6 py-3 text-center font-semibold">Kelas</th>
                                <th class="px-3 sm:px-6 py-3 text-center font-semibold">Tahun Ajar</th>
                                <th class="px-3 sm:px-6 py-3 text-center font-semibold">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="text-gray-700">
                            @foreach ($siswa as $s)
                                <tr class="border-t border-gray-200 text-xs sm:text-sm">
                                    <td class="px-3 sm:px-6 py-3 font-bold">{{ $loop->iteration }}</td>
                                    <td class="px-3 sm:px-6 py-3">{{ Str::limit($s->nisn, 8) }}</td>
                                    <td class="px-3 sm:px-6 py-3 capitalize">{{ Str::limit($s->nama_lengkap, 15) }}</td>
                                    <td class="px-3 sm:px-6 py-3 capitalize text-center">
                                        @if($s->jenis_kelamin == 'laki-laki')
                                            <span class="bg-blue-500 px-2 py-1 rounded-full text-white font-semibold text-xs">
                                                L
                                            </span>
                                        @elseif($s->jenis_kelamin == 'perempuan')
                                            <span class="bg-pink-500 px-2 py-1 rounded-full text-white font-semibold text-xs">
                                                P
                                            </span>
                                        @else
                                            <span class="bg-gray-500 px-2 py-1 rounded-full text-white font-semibold text-xs">
                                                -
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-3 sm:px-6 py-3 capitalize text-center text-xs sm:text-sm">
                                        {{ explode(' - ', $s->kelas->jurusan->kode_jurusan)[1] }}
                                    </td>
                                    <td class="px-3 sm:px-6 py-3 capitalize text-center text-xs sm:text-sm">{{ $s->kelas->nama_kelas }}</td>
                                    <td class="px-3 sm:px-6 py-3 capitalize text-center text-xs sm:text-sm">{{ $s->tahunAjar->nama_tahun_ajar }}</td>
                                    <td class="px-3 sm:px-6 py-3 text-center">
                                        {{-- Aksi: Mengurangi jarak gap dan ukuran tombol di mobile --}}
                                        <div class="aksi flex flex-col sm:flex-row gap-2 justify-center">
                                            <a href="{{ route('siswa.edit', $s->id) }}"
                                                class="bg-sky-500 hover:bg-sky-700 transition duration-150 text-white px-3 py-1 sm:px-5 sm:py-2 rounded-full font-semibold text-xs sm:text-sm">
                                                <i class="ri-edit-box-line"></i>
                                                <span class="hidden sm:inline">Edit</span>
                                            </a>
                                            <a href="{{ route('siswa.show', $s->id) }}"
                                                class="bg-emerald-500 hover:bg-emerald-700 transition duration-150 text-white px-3 py-1 sm:px-5 sm:py-2 rounded-full font-semibold text-xs sm:text-sm">
                                                <i class="ri-eye-line"></i>
                                                <span class="hidden sm:inline">Show</span>
                                            </a>
                                            <form action="{{ route('siswa.destroy', $s->id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')"
                                                    class="bg-red-500 hover:bg-red-700 transition duration-150 ease-in-out text-white px-3 py-1 sm:px-5 sm:py-2 rounded-full font-semibold w-full text-xs sm:text-sm">
                                                    <i class="ri-delete-bin-line"></i>
                                                    <span class="hidden sm:inline">Delete</span>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                <div class="py-4 flex justify-end">
                    @if($siswa->count())
                        {{ $siswa->links() }}
                    @endif
                </div>

            </div>
        </div>
    </div>
</x-app-layout>