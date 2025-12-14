<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    // READ
    public function index()
    {
        return response()->json(Kategori::all());
    }

    public function store(Request $request)
{
    $kategori = Kategori::create([
        'nama' => $request->nama
    ]);

    return response()->json($kategori, 201);
}
    // UPDATE
    public function update(Request $request, $id)
    {
        $kategori = Kategori::findOrFail($id);
        $kategori->update([
            'nama' => $request->nama
        ]);

        return response()->json($kategori);
    }

    // DELETE
    public function destroy($id)
    {
        Kategori::destroy($id);

        return response()->json([
            'message' => 'Kategori berhasil dihapus'
        ]);
    }
}
