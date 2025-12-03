<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\KelasDetail;
use App\Models\Siswa;
use App\Models\TahunAjar;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Siswa::query();

        if ($request->filled('cari')) {
            $query->where(function ($q) use ($request) {
                $q->where('nama_lengkap', 'like', '%' . $request->cari . '%')
                    ->orWhere('nisn', 'like', '%' . $request->cari . '%')
                    ->orWhereHas(
                        'jurusan',
                        function ($q) use ($request) {
                            $q->where('kode_jurusan', 'like', '%' . $request->cari . '%');
                        }
                    );
            });
        }

        if ($request->get('filter_jk') && $request->get('filter_jk') !== 'all') {
            $query->where('jenis_kelamin', $request->filter_jk);
        }

        if ($request->get('filter_kelas') && $request->get('filter_kelas') !== 'all') {
            $query->where('kelas_id', $request->filter_kelas);
        }

        if ($request->get('filter_tahun') && $request->get('filter_tahun') !== 'all') {
            $query->where('tahun_ajar_id', $request->filter_tahun);
        }

        $siswa = $query->paginate(8);

        $kelas = Kelas::orderBy('level_kelas', 'asc')->get();
        $tahunAjar = TahunAjar::orderBy('kode_tahun_ajar', 'asc')->get();

        return view('admin.siswa.siswa', compact('siswa', 'kelas', 'tahunAjar'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $tahunAjar = TahunAjar::orderBy('kode_tahun_ajar', 'asc')->get();
        $kelas = Kelas::orderBy('level_kelas', 'asc')->get();
        return view('admin.siswa.create', compact('tahunAjar', 'kelas'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'nisn' => 'required|numeric|unique:siswas,nisn',
            'nama_lengkap' => 'required|string',
            'jenis_kelamin' => 'required|in:laki-laki,perempuan',
            'tanggal_lahir' => 'required|date',
            'alamat' => 'required|string',
            'kelas_id' => 'required|exists:kelas,id',
            'tahun_ajar_id' => 'required|exists:tahun_ajars,id',
        ]);

        $kelas = Kelas::with('jurusan')->findOrFail($data['kelas_id']);
        $tahunAjar = TahunAjar::findOrFail($data['tahun_ajar_id']);

        Siswa::create([
            'nisn' => $data['nisn'],
            'nama_lengkap' => $data['nama_lengkap'],
            'jenis_kelamin' => $data['jenis_kelamin'],
            'tanggal_lahir' => $data['tanggal_lahir'],
            'alamat' => $data['alamat'],
            'jurusan_id' => $kelas->jurusan->id,
            'kelas_id' => $kelas->id,
            'tahun_ajar_id' => $tahunAjar->id,
        ]);

        return redirect()->route('siswa.index');
    }



    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $siswa = Siswa::findOrFail($id);
        $tahunAjar = TahunAjar::orderBy('kode_tahun_ajar', 'asc')->get();
        $kelas = Kelas::orderBy('level_kelas', 'asc')->get();
        $kelasDetail = KelasDetail::where('siswa_id', $id)->orderBy('id', 'desc')->get();

        return view('admin.siswa.kelas_detail', compact('siswa', 'kelas', 'tahunAjar', 'kelasDetail'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function kelasUpdate(Request $request, string $id)
    {
        $data = $request->validate([
            'kelas_id' => 'required|exists:kelas,id',
            'tahun_ajar_id' => 'required|exists:tahun_ajars,id'
        ]);

        $kelas = Kelas::with('jurusan')->findOrFail($data['kelas_id']);
        $tahunAjar = TahunAjar::findOrFail($data['tahun_ajar_id']);

        $siswa = Siswa::findOrFail($id);

        $siswa->update([
            'jurusan_id' => $kelas->jurusan->id,
            'kelas_id' => $kelas->id,
            'tahun_ajar_id' => $tahunAjar->id
        ]);

        KelasDetail::where('siswa_id', $siswa->id)->update(['status' => 'nonaktif']);

        KelasDetail::create([
            'siswa_id' => $siswa->id,
            'kelas_id' => $kelas->id,
            'tahun_ajar_id' => $tahunAjar->id,
            'status' => 'aktif'
        ]);

        return redirect('siswa/' . $siswa->id);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $siswa = Siswa::findOrFail($id);
        $tahunAjar = TahunAjar::orderBy('kode_tahun_ajar', 'asc')->get();
        $kelas = Kelas::orderBy('level_kelas', 'asc')->get();

        return view('admin.siswa.edit', compact('siswa', 'kelas', 'tahunAjar'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $data = $request->validate([
            'nisn' => 'required|numeric',
            'nama_lengkap' => 'required|string',
            'jenis_kelamin' => 'required|in:laki-laki,perempuan',
            'tanggal_lahir' => 'required|date',
            'alamat' => 'required|string',
            'kelas_id' => 'required|exists:kelas,id',
            'tahun_ajar_id' => 'required|exists:tahun_ajars,id',
        ]);

        $kelas = Kelas::with('jurusan')->findOrFail($data['kelas_id']);
        $tahunAjar = TahunAjar::findOrFail($data['tahun_ajar_id']);

        $siswa = Siswa::findOrFail($id);
        $siswa->update([
            'nisn' => $data['nisn'],
            'nama_lengkap' => $data['nama_lengkap'],
            'jenis_kelamin' => $data['jenis_kelamin'],
            'tanggal_lahir' => $data['tanggal_lahir'],
            'alamat' => $data['alamat'],
            'jurusan_id' => $kelas->jurusan->id,
            'kelas_id' => $kelas->id,
            'tahun_ajar_id' => $tahunAjar->id,
        ]);

        return redirect()->route('siswa.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $siswa = Siswa::findOrFail($id);
        $siswa->delete();
        return redirect()->route('siswa.index');
    }
}
