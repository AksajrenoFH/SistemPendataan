<x-app-layout>
    <x-slot name="header">
        <h2 class="font-extrabold text-xl sm:text-2xl text-gray-800 leading-tight flex items-center gap-2">
            <i class="font-normal ri-school-line text-3xl sm:text-4xl"></i>
            {{ __('Kelas / Admin') }}
        </h2>
    </x-slot>

    <div class="py-6 sm:py-12">
        <div class="max-w-full mx-4 sm:mx-8 px-4 py-4 rounded-2xl sm:px-6 lg:px-8 shadowCard bg-white">
            
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 py-4">
                
                <form action="{{ route('kelas.index') }}" method="GET" class="relative w-full sm:w-auto">
                    <div class="flex items-center gap-2 sm:gap-3 w-full">
                        <div class="relative w-full sm:w-[350px]">
                            <input type="text" name="cari" value="{{ request('cari') }}"
                                class="bg-gray-300 border-none rounded-full h-10 pl-10 w-full focus:ring-0 focus:outline-none text-sm"
                                placeholder="Cari data . . .">
                            <div class="absolute top-1/2 -translate-y-1/2 left-4">
                                <i class="ri-search-line text-gray-500"></i>
                            </div>
                        </div>
                        <a href="{{ route('kelas.index') }}"
                            class="bg-gray-200 h-10 flex items-center py-0 px-4 rounded-full hover:bg-gray-400 transition duration-150 ease-in-out whitespace-nowrap text-sm">Clear</a>
                    </div>
                </form>

                <a href="{{ route('kelas.create') }}"
                    class="bg-gray-200 h-10 flex items-center px-6 rounded-full hover:bg-gray-400 transition duration-150 ease-in-out w-full sm:w-auto justify-center sm:justify-start text-sm sm:text-base">
                    + Tambah Data
                </a>
            </div>

            <div class="overflow-x-auto my-4 rounded-lg border border-gray-400">
                <table class="min-w-full bg-white divide-y divide-gray-200">
                    <thead>
                        <tr class="bg-gray-100 text-gray-600 text-xs sm:text-sm">
                            <th class="px-3 py-3 text-left font-bold whitespace-nowrap">No</th>
                            <th class="px-3 py-3 text-left font-semibold whitespace-nowrap">Nama Kelas</th>
                            <th class="px-3 py-3 text-center font-semibold whitespace-nowrap">Level Kelas</th>
                            <th class="px-3 py-3 text-center font-semibold whitespace-nowrap">Nama Jurusan</th>
                            <th class="px-3 py-3 text-center font-semibold whitespace-nowrap">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="text-gray-700 divide-y divide-gray-200">
                        @foreach ($kelas as $k)
                            <tr class="text-xs sm:text-sm">
                                <td class="px-3 py-3 font-bold">{{ $loop->iteration }}</td>
                                <td class="px-3 py-3 whitespace-nowrap">{{ $k->nama_kelas }}</td>
                                <td class="px-3 py-3 text-center capitalize whitespace-nowrap">{{ $k->level_kelas }}</td>
                                <td class="px-3 py-3 text-center capitalize whitespace-nowrap">
                                    {{ isset($k->jurusan->kode_jurusan) ? explode(' - ', $k->jurusan->kode_jurusan)[1] : 'N/A' }}
                                </td>
                                <td class="px-3 py-3 text-center whitespace-nowrap">
                                    
                                    <div class="aksi flex flex-row gap-2 justify-center">
                                        
                                        <a href="{{ route('kelas.edit', $k->id) }}"
                                            class="bg-sky-500 hover:bg-sky-700 transition duration-150 text-white px-3 py-1 rounded-full font-semibold text-xs">
                                            <i class="ri-edit-box-line"></i>
                                            <span class="hidden sm:inline">Edit</span>
                                        </a>
                                        
                                        <form action="{{ route('kelas.destroy', $k->id) }}" method="POST"
                                            class="bg-red-500 hover:bg-red-700 transition duration-150 ease-in-out text-white px-3 py-1 rounded-full font-semibold text-xs">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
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
            
            <div class="mt-4 sm:mt-8 flex justify-center sm:justify-end">
                @if($kelas->count())
                    {{ $kelas->links() }}
                @endif
            </div>

        </div>
    </div>
</x-app-layout>