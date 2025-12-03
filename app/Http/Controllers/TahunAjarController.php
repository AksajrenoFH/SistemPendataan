<?php

namespace App\Http\Controllers;

use App\Models\TahunAjar;
use Illuminate\Http\Request;

class TahunAjarController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $cari = $request->cari;

        $query = TahunAjar::query();

        if($cari){
            $query->where('kode_tahun_ajar', 'like', "%$cari%")->orWhere('nama_tahun_ajar', 'like', "%$cari%");
        }

        $tahunAjar = $query->orderBy('kode_tahun_ajar', 'asc')->paginate(8)->appends(['cari' => $cari]);

        return view('admin.tahunAjar.tahunAjar', compact('tahunAjar'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.tahunAjar.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'kode_tahun_ajar' => 'required|string',
            'nama_tahun_ajar' => 'required|string',
        ]);

        TahunAjar::create($data);

        return redirect()->route('tahunAjar.index');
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
        $tahunAjar = TahunAjar::find($id);

        return view('admin.tahunAjar.edit', compact('tahunAjar'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $data = $request->validate([
            'kode_tahun_ajar' => 'required|string',
            'nama_tahun_ajar' => 'required|string',
        ]);

        $tahunAjar = TahunAjar::find($id);
        $tahunAjar->update($data);

        return redirect()->route('tahunAjar.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $tahunAjar = TahunAjar::find($id);
        $tahunAjar->delete();

        return redirect()->route('tahunAjar.index');
    }
}
