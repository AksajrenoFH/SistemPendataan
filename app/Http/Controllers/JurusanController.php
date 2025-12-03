<?php

namespace App\Http\Controllers;

use App\Models\Jurusan;
use Illuminate\Http\Request;

class JurusanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $cari = $request->cari;

        $query = Jurusan::query();

        if($cari){
            $query->where('kode_jurusan', 'like', "%$cari%")->orWhere('nama_jurusan', 'like', "%$cari%");
        }

        $jurusan = $query->orderBy('kode_jurusan', 'asc')->paginate(8)->appends(['cari' => $cari]);

        return view('admin.jurusan.jurusan', compact('jurusan'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.jurusan.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'kode_jurusan' => 'required|string',
            'nama_jurusan' => 'required|string',
        ]);

        Jurusan::create($data);

        return redirect()->route('jurusan.index');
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
        $jurusan = Jurusan::find($id);

        return view('admin.jurusan.edit', compact('jurusan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $data = $request->validate([
            'kode_jurusan' => 'required|string',
            'nama_jurusan' => 'required|string',
        ]);

        $jurusan = Jurusan::find($id);
        $jurusan->update($data);

        return redirect()->route('jurusan.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $jurusan = Jurusan::find($id);
        $jurusan->delete();

        return redirect()->route('jurusan.index');
    }
}
