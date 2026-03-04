<?php

namespace App\Http\Controllers;
use App\Models\barang;
use App\Models\BarangUkuran;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $barang = barang::all();
        return response()->json($barang);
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
    public function show(barang $barang)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(barang $barang)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        // Validasi input
        $request->validate([
            'namabarang' => 'required|string|max:255',
        ]);

        // Cari data barang berdasarkan ID
        $barang = Barang::find($id);

        if (!$barang) {
            return response()->json([
                'message' => 'Barang tidak ditemukan.'
            ], 404);
        }

        // Update nama barang
        $barang->namabarang = $request->namabarang;
        $barang->save();

        return response()->json([
            'message' => 'Barang berhasil diperbarui.',
            'data' => $barang
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $barang = Barang::find($id);
        $barangukuran = BarangUkuran::where('barangid', $id)->get();

        // Jika dua-duanya tidak ditemukan
        if (!$barang && $barangukuran->isEmpty()) {
            return response()->json([
                'message' => 'Barang tidak ditemukan.'
            ], 404);
        }

        // Hapus barang jika ditemukan
        if ($barang) {
            $barang->delete();
        }

        // Hapus semua ukuran terkait barangid
        if (!$barangukuran->isEmpty()) {
            foreach ($barangukuran as $ukuran) {
                $ukuran->delete();
            }
        }

        return response()->json([
            'message' => 'Barang berhasil dihapus.'
        ], 200);
    }

}
