<?php

namespace App\Http\Controllers;

use App\Models\Bahan;
use App\Models\Pengeluaran;
use App\Models\Pesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BahanController extends Controller
{
    public function index()
    {
        $data = Bahan::with('pesanan')->get();

        return response()->json($data);
    }
    public function store(Request $request, $id)
    {
        $request->validate([
            'namabahan'  => 'required|string|max:255',
            'harga'      => 'required|numeric|min:0',
        ]);

        try {
            DB::beginTransaction();
            $pesanan = Pesanan::find($id);
            $bahan = Bahan::create([
                'pesananid' => $pesanan->pesananid,
                'namabahan' => $request->namabahan,
                'harga'     => $request->harga,
            ]);


            Pengeluaran::create([
                'namabahan' => $request->namabahan,
                'harga'   => $bahan->harga,
            ]);

            DB::commit();

            return response()->json([
                'message' => 'Bahan dan pengeluaran berhasil disimpan.',
                'bahan'   => $bahan,
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Gagal menyimpan data.',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }
    public function update(Request $request, $id)
    {
        $request->validate([
            'namabahan' => 'required|string|max:255',
            'harga'     => 'required|numeric|min:0',
        ]);

        try {
            DB::beginTransaction();

            // Update data bahan berdasarkan ID
            $bahan = Bahan::findOrFail($id);
            $oldNamaBahan = $bahan->namabahan; // simpan nama lama untuk update pengeluaran

            $bahan->update([
                'namabahan' => $request->namabahan,
                'harga'     => $request->harga,
            ]);

            // Update data pengeluaran berdasarkan nama bahan lama
            Pengeluaran::where('namabahan', $oldNamaBahan)->update([
                'namabahan' => $request->namabahan,
                'harga'     => $request->harga,
            ]);

            DB::commit();

            return response()->json([
                'message' => 'Bahan dan pengeluaran berhasil diupdate.',
                'bahan'   => $bahan,
            ], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Gagal mengupdate data.',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

    public function destroy($id) {
        $bahan  =  Bahan::find($id);

        if (!$bahan) {
            return response()->json([
                'message' => 'Barang tidak ditemukan.'
            ], 404);
        }
        $bahan->delete();

        return response()->json([
            'message' => 'Barang berhasil dihapus.'
        ], 200);
        
    }
}
