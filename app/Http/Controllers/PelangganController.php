<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Http\Request;

class PelangganController extends Controller
{
    // READ
    public function index()
    {
        return response()->json(Pelanggan::all());
    }

    // CREATE
    public function store(Request $request)
    {
        $pelanggan = Pelanggan::create([
            'nama'  => $request->nama,
            'email' => $request->email
        ]);

        return response()->json($pelanggan, 201);
    }

    // UPDATE
    public function update(Request $request, $id)
    {
        $pelanggan = Pelanggan::findOrFail($id);
        $pelanggan->update([
            'nama'  => $request->nama,
            'email' => $request->email
        ]);

        return response()->json($pelanggan);
    }

    // DELETE
    public function destroy($id)
    {
        Pelanggan::destroy($id);

        return response()->json([
            'message' => 'Pelanggan berhasil dihapus'
        ]);
    }
}
