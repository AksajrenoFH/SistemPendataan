<x-app-layout>
    <x-slot name="header">
        <h2 class="font-extrabold text-xl sm:text-2xl text-gray-800 leading-tight flex items-center gap-2">
            <i class="font-normal ri-graduation-cap-line text-3xl sm:text-4xl"></i>
            {{ __('Jurusan / Admin') }}
        </h2>
    </x-slot>

    <div class="py-6 sm:py-12">
        <div class="max-w-full mx-4 sm:mx-8 px-4 py-4 rounded-2xl sm:px-6 lg:px-8 shadowCard bg-white">
            
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 py-4">
                
                <form action="{{ route('jurusan.index') }}" method="GET" class="relative w-full sm:w-auto">
                    <div class="flex items-center gap-2 sm:gap-3 w-full">
                        <div class="relative w-full sm:w-[350px]">
                            <input type="text" name="cari" value="{{ request('cari') }}"
                                class="bg-gray-300 border-none rounded-full h-10 pl-10 w-full focus:ring-0 focus:outline-none text-sm"
                                placeholder="Cari data . . .">
                            <div class="absolute top-1/2 -translate-y-1/2 left-4">
                                <i class="ri-search-line text-gray-500"></i>
                            </div>
                        </div>
                        <a href="{{ route('jurusan.index') }}"
                            class="bg-gray-200 h-10 flex items-center py-0 px-4 rounded-full hover:bg-gray-400 transition duration-150 ease-in-out whitespace-nowrap text-sm">Clear</a>
                    </div>
                </form>

                <a href="{{ route('jurusan.create') }}"
                    class="bg-gray-200 h-10 flex items-center px-6 rounded-full hover:bg-gray-400 transition duration-150 ease-in-out w-full sm:w-auto justify-center sm:justify-start text-sm sm:text-base">
                    + Tambah Data
                </a>
            </div>

            <div class="overflow-x-auto my-4 rounded-lg border border-gray-400">
                <table class="min-w-full bg-white">
                    <thead>
                        <tr class="bg-gray-100 text-gray-600 text-sm sm:text-md">
                            <th class="px-3 py-3 text-left font-bold whitespace-nowrap">No</th>
                            <th class="px-3 py-3 text-left font-semibold whitespace-nowrap">Kode Jurusan</th>
                            <th class="px-3 py-3 text-left font-semibold whitespace-nowrap">Nama Jurusan</th>
                            <th class="px-3 py-3 text-center font-semibold whitespace-nowrap">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="text-gray-700">
                        @foreach ($jurusan as $j)
                            <tr class="border-t border-gray-400 text-sm sm:text-md">
                                <td class="px-3 py-3 font-bold">{{ $loop->iteration }}</td>
                                <td class="px-3 py-3 whitespace-nowrap">{{ $j->kode_jurusan }}</td>
                                <td class="px-3 py-3 capitalize whitespace-nowrap">{{ $j->nama_jurusan }}</td>
                                <td class="px-3 py-3 text-center">
                                    <div class="aksi flex flex-row gap-2 justify-center">
                                        
                                        <a href="{{ route('jurusan.edit', $j->id) }}"
                                            class="bg-sky-500 hover:bg-sky-700 transition duration-150 text-white px-3 py-1 rounded-full font-semibold text-xs">
                                            <i class="ri-edit-box-line"></i>
                                            <span class="hidden sm:inline">Edit</span>
                                        </a>
                                        
                                        <form action="{{ route('jurusan.destroy', $j->id) }}" method="POST"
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
            
            <div class="py-4 sm:py-8 flex justify-center sm:justify-end">
                @if($jurusan->count())
                    {{ $jurusan->links() }}
                @endif
            </div>

        </div>
    </div>
</x-app-layout>