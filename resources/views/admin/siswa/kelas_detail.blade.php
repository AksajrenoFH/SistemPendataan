<style>
    select option {
        padding: 10px;
    }
</style>
<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-extrabold text-2xl text-gray-800 leading-tight flex items-center gap-2">
                <i class="font-normal ri-user-2-line text-4xl"></i>
                {{ __('Siswa / Detail - ' . Str::limit($siswa->nama_lengkap ?? 'Detail Siswa', 10)) }}
            </h2>
            <a href="{{ route('siswa.index') }}"
                class="bg-gray-200 h-10 flex items-center px-6 rounded-full text-sm hover:bg-gray-300 transition duration-150 ease-in-out flex gap-2 font-medium">
                <span class="text-xl leading-none">&larr;</span> Kembali
            </a>
        </div>
    </x-slot>

    <div class="py-10 mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex gap-8 flex-col md:flex-row">
            <div class="bg-white shadowCard rounded-xl p-8 sm:w-1/2 w-full space-y-6">

                <h3 class="text-xl font-bold text-gray-800">{{ $siswa->nama_lengkap }}</h3>

                <div class="space-y-3 text-gray-700 text-sm capitalize">
                    <div class="flex items-start">
                        <div class="w-1/3 font-semibold text-gray-500">NISN</div>
                        <div class="w-2/3">{{ $siswa->nisn }}</div>
                    </div>
                    <div x-data="{ expanded: false }" class="flex items-start">
                        <div class="w-1/3 font-semibold text-gray-500">Alamat</div>

                        <div class="w-2/3 text-gray-600">
                            <div class="italic break-all transition-all duration-300"
                                :class="expanded ? '' : 'line-clamp-2'">
                                {{ $siswa->alamat }}
                            </div>

                            <button type="button" class="text-blue-600 text-xs mt-1 hover:underline"
                                @click="expanded = !expanded">
                                <span x-show="!expanded">Read more…</span>
                                <span x-show="expanded">Read less</span>
                            </button>
                        </div>
                    </div>

                    <div class="flex items-start">
                        <div class="w-1/3 font-semibold text-gray-500">Nama Siswa</div>
                        <div class="w-2/3">{{ $siswa->nama_lengkap }}</div>
                    </div>
                    <div class="flex items-start">
                        <div class="w-1/3 font-semibold text-gray-500">Jenis Kelamin</div>
                        <div class="w-2/3">{{ $siswa->jenis_kelamin }}</div>
                    </div>
                    <div class="flex items-start">
                        <div class="w-1/3 font-semibold text-gray-500">Tanggal Lahir</div>
                        <div class="w-2/3">{{ \Carbon\Carbon::parse($siswa->tanggal_lahir)->format('Y-m-d') }}</div>
                    </div>
                    <div class="flex items-start">
                        <div class="w-1/3 font-semibold text-gray-500">Kelas</div>
                        <div class="w-2/3">{{ $siswa->kelas->nama_kelas }}</div>
                    </div>
                    <div class="flex items-start">
                        <div class="w-1/3 font-semibold text-gray-500">Tahun Ajar</div>
                        <div class="w-2/3">{{ $siswa->tahunAjar->nama_tahun_ajar }}</div>
                    </div>
                </div>
            </div>

            <div class="bg-white shadowCard rounded-xl p-8 sm:w-1/2 w-full">
                <h3 class="text-xl font-bold mb-6 text-gray-800">Update Kelas dan Tahun Ajar</h3>

                <form action="{{ route('siswa.kelasUpdate', $siswa->id) }}" method="POST" class="space-y-6" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="kelas" class="font-semibold text-gray-700 block mb-1">Kelas</label>
                        <select name="kelas_id" onfocus="this.size=4" onblur="this.size=1"
                            onchange="this.size=1; this.blur()" size="1"
                            class="w-full border-gray-300 rounded-lg focus:border-blue-500 focus:ring-blue-500 p-4"
                            required>
                            <option value="" disabled selected>-- Pilih Kelas --</option>
                            @foreach ($kelas as $k)
                                <option value="{{ $k->id }}">{{ $k->nama_kelas }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="tahun_ajar" class="font-semibold text-gray-700 block mb-1">Tahun Ajar</label>
                        <select name="tahun_ajar_id" onfocus="this.size=4" onblur="this.size=1"
                            onchange="this.size=1; this.blur()" size="1"
                            class="w-full border-gray-300 rounded-lg focus:border-blue-500 focus:ring-blue-500 p-4"
                            required>
                            <option value="" disabled selected>-- Pilih Tahun Ajar --</option>
                            @foreach ($tahunAjar as $t)
                                <option value="{{ $t->id }}">{{ $t->kode_tahun_ajar }}</option>
                            @endforeach
                        </select>
                    </div>

                    <button type="submit"
                        class="bg-blue-600 text-white px-6 py-2.5 rounded-lg font-semibold hover:bg-blue-700 transition-all text-sm shadow-md">
                        Update
                    </button>
                </form>
            </div>

        </div>
        <div class="bg-white shadowCard rounded-xl mt-10 p-8 w-full">
            <h3 class="text-3xl font-bold mb-6 text-gray-800">Riwayat Kelas dan Tahun Ajar</h3>
            <hr class="border-gray-200 mb-6 border-2">
            <div class="overflow-x-auto">
                <table class="min-w-full bg-white">
                    <thead>
                        <tr class="bg-gray-100 text-gray-600 text-sm">
                            <th class="px-6 py-3 text-left font-bold">Kelas</th>
                            <th class="px-6 py-3 text-left font-semibold">Tahun Ajar</th>
                            <th class="px-6 py-3 text-left font-semibold">Status</th>
                        </tr>
                    </thead>

                    <tbody class="text-gray-700">
                        @foreach ($kelasDetail as $ks)
                        <tr class="border-t border-gray-400 text-sm">
                            <td class="px-6 py-3 uppercase">
                                {{ $ks->kelas->nama_kelas }}
                            </td>
                            <td class="px-6 py-3 capitalize">
                                {{ $ks->tahunAjar->nama_tahun_ajar }}
                            </td>
                            <td class="px-6 py-3 capitalize">
                                {{ $ks->status }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

</x-app-layout>