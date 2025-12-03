<x-app-layout>
    <x-slot name="header">
        <h2 class="font-extrabold text-xl sm:text-2xl text-gray-800 leading-tight flex items-center gap-2">
            <i class="font-normal ri-calendar-line text-3xl sm:text-4xl"></i>
            {{ __('Tahun Ajar / Admin') }}
        </h2>
    </x-slot>

    <div class="py-6 sm:py-12">
        <div class="max-w-full mx-4 sm:mx-8 px-4 rounded-2xl sm:px-6 lg:px-8 shadowCard bg-white">
            
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 py-4">
                
                <form action="{{ route('tahunAjar.index') }}" method="GET" class="relative w-full sm:w-auto">
                    <div class="flex items-center gap-3 w-full">
                        <div class="relative w-full sm:w-[350px]">
                            <input type="text" name="cari" value="{{ request('cari') }}"
                                class="bg-gray-300 border-none rounded-full h-10 pl-10 w-full focus:ring-0 focus:outline-none text-sm"
                                placeholder="Cari data . . .">
                            <div class="absolute top-1/2 -translate-y-1/2 left-4">
                                <i class="ri-search-line text-gray-500"></i>
                            </div>
                        </div>
                        <a href="{{ route('tahunAjar.index') }}"
                            class="bg-gray-200 h-10 flex items-center py-0 px-4 rounded-full hover:bg-gray-400 transition duration-150 ease-in-out whitespace-nowrap text-sm">Clear</a>
                    </div>
                </form>

                <a href="{{ route('tahunAjar.create') }}"
                    class="bg-gray-200 h-10 flex items-center px-6 rounded-full hover:bg-gray-400 transition duration-150 ease-in-out w-full sm:w-auto justify-center sm:justify-start text-sm sm:text-base">
                    + Tambah Data
                </a>
            </div>

            <div class="overflow-x-auto my-4 rounded-lg border border-gray-400">
                <table class="min-w-full bg-white">
                    <thead>
                        <tr class="bg-gray-100 text-gray-600 text-xs sm:text-sm">
                            <th class="px-3 py-3 text-left font-bold">No</th>
                            <th class="px-3 py-3 text-left font-semibold">Kode Tahun Ajar</th>
                            <th class="px-3 py-3 text-left font-semibold">Nama Tahun Ajar</th>
                            <th class="px-3 py-3 text-center font-semibold">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="text-gray-700">
                        @foreach ($tahunAjar as $t)
                            <tr class="border-t border-gray-400 text-xs sm:text-sm">
                                <td class="px-3 py-3 font-bold">{{ $loop->iteration }}</td>
                                <td class="px-3 py-3">{{ $t->kode_tahun_ajar }}</td>
                                <td class="px-3 py-3 capitalize">{{ $t->nama_tahun_ajar }}</td>
                                <td class="px-3 py-3 text-center">
                                    <div class="aksi flex flex-row gap-2 justify-center">
                                        
                                        <a href="{{ route('tahunAjar.edit', $t->id) }}"
                                            class="bg-sky-500 hover:bg-sky-700 transition duration-150 text-white px-3 py-1 rounded-full font-semibold text-xs">
                                            <i class="ri-edit-box-line"></i>
                                            <span class="hidden sm:inline">Edit</span>
                                        </a>
                                        
                                        <form action="{{ route('tahunAjar.destroy', $t->id) }}" method="POST"
                                            class="bg-red-500 hover:bg-red-700 transition duration-150 ease-in-out text-white px-3 py-1 rounded-full font-semibold text-xs">
                                            @csrf
                                            @method('DELETE')
                                            <i class="ri-delete-bin-line"></i>
                                            <button type="submit"
                                                onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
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
                @if($tahunAjar->count())
                    {{ $tahunAjar->links() }}
                @endif
            </div>

        </div>
    </div>
</x-app-layout>