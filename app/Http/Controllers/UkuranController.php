<?php

namespace App\Http\Controllers;

use App\Models\ukuran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UkuranController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $ukuran = ukuran::all();
        return response()->json($ukuran);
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
        // Validasi input
        $request->validate([
            'ukuran' => 'required|string|max:5|unique:ukuran,ukuran', // pastikan unik
        ]);

        try {
            // Simpan data ke tabel ukuran
            $ukuran = DB::table('ukuran')->insert([
                'ukuran' => $request->ukuran,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return response()->json([
                'message' => 'Ukuran berhasil ditambahkan.',
                'data' => [
                    'ukuran' => $request->ukuran
                ]
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Gagal menambahkan ukuran.',
                'error' => $e->getMessage()
            ], 500);
        }
    }


    /**
     * Display the specified resource.
     */
    public function show(ukuran $ukuran)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $ukuran = Ukuran::findOrFail($id);

        return response()->json([
            'data' => $ukuran
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'ukuran' => 'required|string|max:5|unique:ukuran,ukuran,' . $id . ',ukuranid'
        ]);

        $ukuran = Ukuran::findOrFail($id);
        $ukuran->ukuran = $request->ukuran;
        $ukuran->save();

        return response()->json([
            'message' => 'Ukuran berhasil diperbarui.',
            'data' => $ukuran
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            $ukuran = Ukuran::findOrFail($id); // cari berdasarkan ID

            $ukuran->delete(); // hapus ukuran

            return response()->json([
                'message' => 'Ukuran berhasil dihapus.'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Gagal menghapus ukuran.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

}
