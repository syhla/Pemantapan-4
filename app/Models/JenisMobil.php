<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class JenisMobil extends Model
{
    use HasFactory;

    protected $table = 'jenis_mobils';
    protected $primaryKey = 'id_jenis';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_jenis',
        'nama_jenis',
        'harga_sewa',
        'status'
    ];

    public function transaksis()
    {
        return $this->hasMany(Transaksi::class, 'id_jenis', 'id_jenis');
    }
}