<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kas;

class KasController extends Controller
{
    // tampil semua data
    public function index()
    {
        return response()->json(Kas::all());
    }

    // tambah data
    public function store(Request $request)
    {
        $kas = Kas::create($request->all());

        return response()->json([
            'message' => 'Data berhasil ditambahkan',
            'data' => $kas
        ]);
    }

    // edit data
    public function update(Request $request, $id)
    {
        $kas = Kas::findOrFail($id);
        $kas->update($request->all());

        return response()->json([
            'message' => 'Data berhasil diupdate',
            'data' => $kas
        ]);
    }

    // hapus data
    public function destroy($id)
    {
        Kas::destroy($id);

        return response()->json([
            'message' => 'Data berhasil dihapus'
        ]);
    }
}
