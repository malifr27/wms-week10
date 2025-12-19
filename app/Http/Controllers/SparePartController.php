<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SparePart; 

class SparePartController extends Controller
{
    // 1. READ
    public function index()
    {
        $gudang = SparePart::all();
        
        $total_barang = $gudang->count();
        $total_unit = $gudang->sum('stok');
        
        $barang_restock = $gudang->filter(function($item) {
            return $item->getStatusStok()['status'] === 'Restock!';
        })->count();

        $persen_restock = $total_barang > 0 ? round(($barang_restock / $total_barang) * 100) : 0;

        return view('inventory', compact(
            'gudang', 
            'total_barang', 
            'total_unit', 
            'barang_restock', 
            'persen_restock'
        ));
    }

    // 2. CREATE
    public function store(Request $request)
    {
        // Validasi input
        $validated = $request->validate([
            'kode_barang' => 'required|unique:spare_parts',
            'nama_barang' => 'required',
            'merk' => 'required',
            'stok' => 'required|numeric',
            'letak_barang' => 'required',
            'kategori' => 'required',
        ]);

        SparePart::create($validated);

        return redirect()->back()->with('success', 'Data spare part berhasil ditambahkan!');
    }

    // 3. DELETE
    public function destroy($id)
    {
        $sparepart = SparePart::findOrFail($id);
        $sparepart->delete();

        return redirect()->back()->with('success', 'Data berhasil dihapus!');
    }
}