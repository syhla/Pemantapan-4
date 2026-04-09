<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_transaksi';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_transaksi',
        'id_pelanggan',
        'id_jenis',
        'tanggal_pinjam',
        'tanggal_kembali',
        'lama_hari',
        'denda',
        'total_bayar'
    ];

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class, 'id_pelanggan', 'id_pelanggan');
    }

    public function jenisMobil()
    {
        return $this->belongsTo(JenisMobil::class, 'id_jenis', 'id_jenis');
    }
}