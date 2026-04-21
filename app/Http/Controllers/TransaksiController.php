<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    /**
     * Menampilkan semua data + saldo
     */
    public function index()
    {
        // Ambil semua data terbaru
        $data = Transaksi::latest()->get();

        // Hitung saldo (tanpa DB::raw biar aman & mudah dipahami)
        $totalMasuk = Transaksi::where('jenis', 'masuk')->sum('jumlah');
        $totalKeluar = Transaksi::where('jenis', 'keluar')->sum('jumlah');

        $saldo = $totalMasuk - $totalKeluar;

        return view('transaksi.index', compact('data', 'saldo'));
    }

    /**
     * Menampilkan form tambah transaksi
     */
    public function create()
    {
        return view('transaksi.create');
    }

    /**
     * Menyimpan data ke database
     */
    public function store(Request $request)
    {
        // Validasi input
        $validated = $request->validate([
            'keterangan' => 'required|string|max:255',
            'jumlah'     => 'required|integer|min:0',
            'jenis'      => 'required|in:masuk,keluar',
            'tanggal'    => 'required|date',
        ]);

        // Simpan data
        Transaksi::create($validated);

        // Redirect ke halaman utama
        return redirect()->route('transaksi.index')
                         ->with('success', 'Transaksi berhasil ditambahkan!');
    }
}