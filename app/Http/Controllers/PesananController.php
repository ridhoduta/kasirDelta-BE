<?php

namespace App\Http\Controllers;

use App\Models\Bahan;
use App\Models\DetailPesanan;
use App\Models\Pemasukan;
use App\Models\Pengeluaran;
use App\Models\Pesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PesananController extends Controller
{
    public function index(){
        $pesanan = Pesanan::with(['detailPesanan.barang', 'bahan'])
                    ->orderBy('created_at', 'desc')
                    ->get();
        return response()->json($pesanan);
        
    }
    public function store(Request $request)
    {
        // Validasi input utama
        $request->validate([
            'totalharga' => 'required|numeric|min:0',
            'detail' => 'required|array|min:1',
            'detail.*.barangid' => 'required|integer|exists:barang,barangid',
            'detail.*.ukuran' => 'required|string',
            'detail.*.namapesanan' => 'required|string',
            'detail.*.jumlah' => 'required|integer|min:1',
            'detail.*.hargatotal' => 'required|numeric|min:0',
            // 'detail.*.keterangan' => 'nullable|min:0',
            'detail.*.alamat' => 'required|min:0',
        ]);

        DB::beginTransaction();

        try {
            // Simpan data ke tabel pesanan
            $pesanan = new Pesanan();
            $pesanan->tanggal = now();
            $pesanan->totalharga = $request->totalharga;
            $pesanan->save();

            $pemasukan = new Pemasukan();
            $pemasukan->namapemesan = $request->detail[0]['namapesanan']; // ambil dari item pertama
            $pemasukan->harga = $pesanan->totalharga;
            $pemasukan->save();


            // Simpan detail ke tabel detail_pesanan
            foreach ($request->detail as $item) {
                $detail = new DetailPesanan();
                $detail->pesananid = $pesanan->pesananid;
                $detail->barangid = $item['barangid'];
                $detail->ukuran = $item['ukuran'];
                $detail->namapesanan = $item['namapesanan'];
                // $detail->keterangan = $item['keterangan'];
                $detail->alamat = $item['alamat'];
                $detail->jumlah = $item['jumlah'];
                $detail->hargatotal = $item['hargatotal'];
                $detail->save();
            }
            
            DB::commit();
            
            // Load relations so FE gets the full data
            $pesanan->load('detailPesanan');

            return response()->json($pesanan, 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Gagal menyimpan pesanan.',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    public function destroy($id)
    {
        $pesanan = Pesanan::find($id);

        if (!$pesanan) {
            return response()->json([
                'message' => 'Pesanan tidak ditemukan.'
            ], 404);
        }

        try {
            DB::beginTransaction();

            // Hapus semua data terkait
            Bahan::where('pesananid', $id)->delete();
            // Pemasukan::where('pesananid', $id)->delete();
            // Pengeluaran::where('pesananid', $id)->delete();
            DetailPesanan::where('pesananid', $id)->delete();

            // Hapus pesanan itu sendiri
            $pesanan->delete();

            DB::commit();

            return response()->json([
                'message' => 'Pesanan dan data terkait berhasil dihapus.'
            ], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Gagal menghapus pesanan.',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    public function updateShippingStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:menunggu,diproses,dikirim,selesai',
        ]);

    $pesanan = Pesanan::findOrFail($id);
    $pesanan->update(['pengiriman_status' => $request->status]);

    return response()->json([
        'message' => 'Status pengiriman berhasil diperbarui.',
        'pesanan' => $pesanan
    ]);
}
}