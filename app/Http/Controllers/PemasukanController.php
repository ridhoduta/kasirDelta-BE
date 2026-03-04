<?php

namespace App\Http\Controllers;

use App\Models\Pemasukan;
use Illuminate\Http\Request;

class PemasukanController extends Controller
{
    //
    public function index() {
    $pemasukan = Pemasukan::with('pesanan.detailPesanan')
                    ->orderBy('created_at', 'desc')
                    ->get();

    return response()->json($pemasukan);
    }
    public function destroy($id) {
        $pemasukan  =  Pemasukan::where('pemasukkanid', $id);

        if (!$pemasukan) {
            return response()->json([
                'message' => 'Pemasukan tidak ditemukan.'
            ], 404);
        }
        $pemasukan->delete();

        return response()->json([
            'message' => 'Pemasukan berhasil dihapus.'
        ], 200);
        
    }
}
