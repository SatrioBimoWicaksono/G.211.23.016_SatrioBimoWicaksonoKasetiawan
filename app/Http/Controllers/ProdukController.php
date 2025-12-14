<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    //create
    public function store(Request $request)
{
    return Produk::create([
        'nama' => $request->nama,
        'harga' => $request->harga
    ]);
}
//read
public function index()
{
    return Produk::all();
}
//update
public function update(Request $request, $id)
{
    $produk = Produk::findOrFail($id);
    $produk->update($request->all());
    return $produk;
}
//delete
public function destroy($id)
{
    Produk::destroy($id);
    return response()->json(['message'=>'Produk dihapus']);
}
}
