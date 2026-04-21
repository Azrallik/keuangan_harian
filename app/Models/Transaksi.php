<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    use HasFactory;

    // Nama tabel (opsional jika sudah sesuai konvensi)
    protected $table = 'transaksi';

    // Field yang boleh diisi (mass assignment)
    protected $fillable = [
        'keterangan',
        'jumlah',
        'jenis',
        'tanggal',
    ];

    // Casting tipe data (biar otomatis sesuai tipe)
    protected $casts = [
        'tanggal' => 'date',
        'jumlah' => 'integer',
    ];
}