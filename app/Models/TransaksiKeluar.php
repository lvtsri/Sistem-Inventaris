<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransaksiKeluar extends Model
{
    protected $table = 'transaksi_keluar';
    protected $primaryKey = 'id_keluar';

    protected $fillable = [
        'id_barang',
        'jumlah',
        'tanggal_keluar',
        'tujuan',
        'keterangan'
    ];
    public $timestamps = false;

    public function barang()
    {
        return $this->belongsTo(Barang::class, 'id_barang');
    }
}
