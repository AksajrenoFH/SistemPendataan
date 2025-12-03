<?php

namespace App\Http\Controllers;

use App\Models\Jurusan;
use App\Models\Kelas;
use Illuminate\Http\Request;

class KelasController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $cari = $request->cari;

        $query = Kelas::query();

        if($cari){
            $query->where('nama_kelas', 'like', "%$cari%")->orWhere('level_kelas', 'like', "%$cari%")
            ->orWhereHas(
                'jurusan', function($q) use ($cari) {
                    $q->where('kode_jurusan', 'like', "%$cari%");
                }
            );
        }

        $kelas = $query->orderBy('level_kelas', 'asc')->paginate(8)->appends(['cari' => $cari]);
        $jurusan = Jurusan::all();

        return view('admin.kelas.kelas', compact('kelas', 'jurusan'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $jurusan = Jurusan::all();

        return view('admin.kelas.create', compact('jurusan'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_kelas' => 'required|string',
            'level_kelas' => 'required|string',
            'kode_jurusan' => 'required|exists:jurusans,kode_jurusan',
        ]);

        $jurusan = Jurusan::where('kode_jurusan', $data['kode_jurusan'])->firstOrFail();

        Kelas::create([
            'nama_kelas' => $data['nama_kelas'],
            'level_kelas' => $data['level_kelas'],
            'jurusan_id' => $jurusan->id
        ]);

        return redirect()->route('kelas.index');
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
        $kelas = Kelas::findOrFail($id);
        $jurusan = Jurusan::all();
        return view('admin.kelas.edit', compact('kelas', 'jurusan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $data = $request->validate([
            'nama_kelas' => 'required|string',
            'level_kelas' => 'required|string',
            'kode_jurusan' => 'required|exists:jurusans,kode_jurusan',
        ]);

        $jurusan = Jurusan::where('kode_jurusan', $data['kode_jurusan'])->firstOrFail();

        $kelas = Kelas::findOrFail($id);
        $kelas->update([
            'nama_kelas' => $data['nama_kelas'],
            'level_kelas' => $data['level_kelas'],
            'jurusan_id' => $jurusan->id
        ]);

        return redirect()->route('kelas.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $kelas = Kelas::findOrFail($id);
        $kelas->delete();

        return redirect()->route('kelas.index');
    }
}
