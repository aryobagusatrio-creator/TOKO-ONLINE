<?php

namespace App\Http\Controllers;

use App\Models\LogAktivitas;
use Illuminate\Http\Request;

class LogAktivitasController extends Controller
{
    public function index(Request $request)
    {
        $modul = $request->query('modul', 'semua');
        $query = LogAktivitas::with('user')->latest();

        if ($modul !== 'semua') {
            $query->where('modul', $modul);
        }

        $moduls = ['Auth', 'Produk', 'Stok', 'Kategori', 'User', 'Transaksi'];

        return view('backend.v_log.index', [
            'rows' => $query->limit(500)->get(),
            'modul' => $modul,
            'moduls' => $moduls,
        ]);
    }
}
