<?php

namespace App\Http\Controllers;

use App\Models\Pengeluaran;
use Illuminate\Http\Request;

class PengeluaranController extends Controller
{
    public function index() {
        $pengeluaran = Pengeluaran::orderBy('created_at', 'desc')->get();

        return response()->json($pengeluaran);
    }
}
