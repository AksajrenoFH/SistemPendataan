<?php

namespace App\Http\Controllers;

use App\Models\Jurusan;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\TahunAjar;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $totalTahunAjar = TahunAjar::count();
        $totalJurusan = Jurusan::count();
        $totalKelas = Kelas::count();
        $totalSiswa = Siswa::count();

        $siswa = Siswa::orderBy('created_at', 'desc')->limit(5)->get();

        $kelasName = Kelas::pluck('nama_kelas');
        $siswa_PerKelas = Kelas::withCount('siswas')->pluck('siswas_count');

        $dataBulan = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $siswaPerBulan = Siswa::selectRaw('COUNT(*) as total')->whereYear('created_at', date('Y'))->groupByRaw('MONTH(created_at)')->pluck('total');

        $warna = [];

        foreach($kelasName as $k){
            $warna[] = 'rgba(' . rand(0,255) . ',' . rand(0,255) . ',' . rand(0,255) . ',1)';
        }

        return view('admin.dashboard', compact('siswa', 'totalTahunAjar', 'totalJurusan', 'totalKelas', 'totalSiswa', 'kelasName', 'siswa_PerKelas', 'warna'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
