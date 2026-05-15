<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\barangUkuran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class BarangUkuranController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $barangUkuran = barangUkuran::with(['barang', 'ukuran'])
            ->get()
            ->sortBy(function ($item) {
                return $item->barang->namabarang ?? ''; // pastikan relasi barang tidak null
            })
            ->values(); // reset indeks agar array-nya rapi

        return response()->json($barangUkuran);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create() {}

    /**
     * Store a newly created resource in storage.
     */

    public function store(Request $request)
    {
        if ($request->filled('barangukuran') && is_string($request->barangukuran)) {
            $request->merge([
                'barangukuran' => json_decode($request->barangukuran, true),
            ]);
        }

        $request->validate([
            'namabarang' => 'required|string|max:255',
            'barangukuran' => 'required|array|min:1',
            'barangukuran.*.ukuranid' => 'required|exists:ukuran,ukuranid',
            'barangukuran.*.harga' => 'required|numeric|min:0',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png',
        ]);

        DB::beginTransaction();

        try {
            $barang = DB::table('barang')->where('namabarang', $request->namabarang)->first();

            if (!$barang) {
                $barangId = DB::table('barang')->insertGetId([
                    'namabarang' => $request->namabarang,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            } else {
                $barangId = $barang->barangid;
            }

            $gambarPath = null;
            if ($request->hasFile('gambar')) {
                $ext = $request->file('gambar')->getClientOriginalExtension();
                $filename = 'barang_' . $barangId . '.' . $ext;

                Storage::disk('public')->putFileAs('gambar-barang', $request->file('gambar'), $filename);
                $gambarPath = 'gambar-barang/' . $filename;
            }

            $hasil = [];

            foreach ($request->barangukuran as $ukuran) {
                $ukuranid = $ukuran['ukuranid'];
                $harga = $ukuran['harga'];

                $existing = DB::table('barang_ukuran')->where('barangid', $barangId)->where('ukuranid', $ukuranid)->first();

                if ($existing) {
                    DB::table('barang_ukuran')
                        ->where('barangid', $barangId)
                        ->where('ukuranid', $ukuranid)
                        ->update([
                            'harga' => $harga,
                            'gambar' => $gambarPath ?? $existing->gambar,
                            'updated_at' => now(),
                        ]);
                } else {
                    DB::table('barang_ukuran')->insert([
                        'barangid' => $barangId,
                        'ukuranid' => $ukuranid,
                        'harga' => $harga,
                        'gambar' => $gambarPath,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }

                $hasil[] = [
                    'barangid' => $barangId,
                    'ukuranid' => $ukuranid,
                    'harga' => $harga,
                    'gambar' => $gambarPath,
                ];
            }

            DB::commit();

            return response()->json(
                [
                    'message' => 'Data berhasil disimpan.',
                    'data' => $hasil,
                ],
                201,
            );
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(
                [
                    'message' => 'Gagal menyimpan data.',
                    'error' => $e->getMessage(),
                ],
                500,
            );
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $data = BarangUkuran::with(['barang', 'ukuran'])->find($id);

        if (!$data) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }

        return response()->json($data);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(barangUkuran $barangUkuran) {}

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'namabarang' => 'required|string|max:255',
            'daftarHarga' => 'required|numeric|min:0',
        ]);

        // Cari data barang_ukuran dan relasi barang
        $barangUkuran = BarangUkuran::with('barang')->find($id);

        if (!$barangUkuran) {
            return response()->json(
                [
                    'message' => 'Data barang ukuran tidak ditemukan.',
                ],
                404,
            );
        }

        // Update harga barang untuk ukuran tersebut
        $barangUkuran->harga = $request->daftarHarga;
        $barangUkuran->save();

        // Update nama barang utama (relasi ke tabel barang)
        $barang = $barangUkuran->barang;
        if ($barang) {
            $barang->namabarang = $request->namabarang;
            $barang->save();
        }

        return response()->json([
            'message' => 'Data berhasil diperbarui.',
            'data' => [
                'barang' => $barang,
                'barang_ukuran' => $barangUkuran,
            ],
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $barangUkuran = BarangUkuran::find($id);

        if (!$barangUkuran) {
            return response()->json(
                [
                    'message' => 'Data barang ukuran tidak ditemukan.',
                ],
                404,
            );
        }

        $barangId = $barangUkuran->barangid;

        // Hapus barang_ukuran
        $barangUkuran->delete();

        // Cek apakah barang masih punya ukuran lain
        $masihAdaUkuran = BarangUkuran::where('barangid', $barangId)->exists();

        if (!$masihAdaUkuran) {
            Barang::where('barangid', $barangId)->delete();
        }

        return response()->json([
            'message' => 'Data berhasil dihapus.',
        ]);
    }

    public function getByBarangId($barangid)
    {
        $data = DB::table('barang_ukuran')
            ->join('ukuran', 'barang_ukuran.ukuranid', '=', 'ukuran.ukuranid')
            ->where('barang_ukuran.barangid', $barangid)
            ->select('barang_ukuran.barangid', 'barang_ukuran.barangukuranid', 'barang_ukuran.harga', 'ukuran.ukuranid', 'ukuran.ukuran')
            ->get();

        return response()->json($data);
    }
}
