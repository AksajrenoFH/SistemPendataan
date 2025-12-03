<x-app-layout>
    <x-slot name="header">
        <h2 class="font-extrabold text-xl md:text-2xl text-gray-800 leading-tight mx-auto flex items-center gap-2">
            <i class="font-normal ri-dashboard-line text-3xl md:text-4xl"></i>
            {{ __('Dashboard') }} / {{ explode(' ', Auth::user()->name)[0] }}
        </h2>
    </x-slot>

    <!-- Top Cards -->
    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">

            <!-- CARD TEMPLATE -->
            <div class="bg-white overflow-hidden rounded-xl shadowCard hover:scale-105 transition-transform duration-200">
                <div class="p-6 text-gray-500">
                    <div class="flex gap-3 items-center font-bold border-b border-gray-300 pb-2 mb-2">
                        <i class="font-normal ri-calendar-line text-3xl"></i>
                        <p class="text-lg">Total Tahun Ajar</p>
                    </div>
                    <p class="text-black font-bold text-3xl font-inter flex flex-wrap gap-2 items-end">
                        {{ $totalTahunAjar }}
                        <span class="font-medium text-2xl">Tahun Ajar</span>
                    </p>
                </div>
            </div>

            <div class="bg-white overflow-hidden rounded-xl shadowCard hover:scale-105 transition-transform duration-200">
                <div class="p-6 text-gray-500">
                    <div class="flex gap-3 items-center font-bold border-b border-gray-300 pb-2 mb-2">
                        <i class="font-normal ri-graduation-cap-line text-3xl"></i>
                        <p class="text-lg">Total Jurusan</p>
                    </div>
                    <p class="text-black font-bold text-3xl font-inter flex gap-2 items-end">
                        {{ $totalJurusan }}
                        <span class="font-medium text-2xl">Jurusan</span>
                    </p>
                </div>
            </div>

            <div class="bg-white overflow-hidden rounded-xl shadowCard hover:scale-105 transition-transform duration-200">
                <div class="p-6 text-gray-500">
                    <div class="flex gap-3 items-center font-bold border-b border-gray-300 pb-2 mb-2">
                        <i class="font-normal ri-school-line text-3xl"></i>
                        <p class="text-lg">Total Kelas</p>
                    </div>
                    <p class="text-black font-bold text-3xl font-inter flex gap-2 items-end">
                        {{ $totalKelas }}
                        <span class="font-medium text-2xl">Kelas</span>
                    </p>
                </div>
            </div>

            <div class="bg-white overflow-hidden rounded-xl shadowCard hover:scale-105 transition-transform duration-200">
                <div class="p-6 text-gray-500">
                    <div class="flex gap-3 items-center font-bold border-b border-gray-300 pb-2 mb-2">
                        <i class="font-normal ri-user-2-line text-3xl"></i>
                        <p class="text-lg">Total Siswa</p>
                    </div>
                    <p class="text-black font-bold text-3xl font-inter flex gap-2 items-end">
                        {{ $totalSiswa }}
                        <span class="font-medium text-2xl">Siswa</span>
                    </p>
                </div>
            </div>

        </div>
    </div>

    <!-- Table + Chart -->
    <div class="pb-12 mt-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-2 gap-6">

            <!-- TABLE -->
            <div class="bg-white overflow-hidden rounded-xl shadowCard py-4 font-inter">
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center px-6">
                    <h2 class="text-gray-700 font-extrabold text-xl sm:text-2xl">Siswa Terbaru</h2>
                    <a href="{{ route('siswa.index') }}"
                       class="bg-gray-200 px-6 py-2 rounded-full hover:bg-gray-400 transition">
                        Lebih Banyak <i class="ri-skip-forward-fill"></i>
                    </a>
                </div>

                <div class="overflow-x-auto mt-6 mx-6 rounded-lg border border-gray-400">
                    <table class="min-w-full bg-white text-sm">
                        <thead>
                            <tr class="bg-gray-100 text-gray-600">
                                <th class="px-6 py-3 text-left font-semibold">Nama Siswa</th>
                                <th class="px-6 py-3 text-left font-semibold">NISN</th>
                                <th class="px-6 py-3 text-left font-semibold">Kelas</th>
                                <th class="px-6 py-3 text-left font-semibold">Jurusan</th>
                            </tr>
                        </thead>
                        <tbody class="text-gray-700">
                            @foreach ($siswa as $s)
                                <tr class="border-t border-gray-300 hover:bg-gray-100 transition">
                                    <td class="px-6 py-3 capitalize">{{ Str::limit($s->nama_lengkap, 10) }}</td>
                                    <td class="px-6 py-3 capitalize">{{ Str::limit($s->nisn, 5) }}</td>
                                    <td class="px-6 py-3 capitalize">{{ $s->kelas->nama_kelas }}</td>
                                    <td class="px-6 py-3 capitalize">{{ explode(' - ', $s->jurusan->kode_jurusan)[1] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- CHART -->
            <div class="bg-white rounded-xl shadowCard p-6 font-inter">
                <h2 class="text-gray-700 font-extrabold text-xl mb-4">Siswa Per Kelas</h2>
                <div class="flex justify-center h-full">
                    <canvas id="kelasChart" class="max-h-[300px]"></canvas>
                </div>
            </div>

        </div>
    </div>

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('kelasChart').getContext('2d');
        const kelasChart = new Chart(ctx, {
            type: 'pie',
            data: {
                labels: @json($kelasName),
                datasets: [{
                    label: 'Jumlah Siswa',
                    data: @json($siswa_PerKelas),
                    backgroundColor: @json($warna)
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { position: 'bottom' }
                }
            }
        });
    </script>

</x-app-layout>
