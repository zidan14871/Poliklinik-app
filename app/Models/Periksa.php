<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
<<<<<<< HEAD
=======
use App\Models\DaftarPoli;
use App\Models\DetailPeriksa;
>>>>>>> 560471751d6c4635e20b86cda26e6142c14df4d8

class Periksa extends Model
{
    protected $table = 'periksa';

    protected $fillable = [
        'id_daftar_poli',
<<<<<<< HEAD
        'tanggal_periksa',
=======
        'tgl_periksa',
>>>>>>> 560471751d6c4635e20b86cda26e6142c14df4d8
        'catatan',
        'biaya_periksa',
    ];

    public function daftarPoli()
    {
        return $this->belongsTo(DaftarPoli::class, 'id_daftar_poli');
    }

<<<<<<< HEAD
    public function detailPeriksa()
    {
        return $this->hasMany(\App\Models\DetailPeriksa::class, 'id_periksa');
    }

    public function pembayaran()
    {
        return $this->hasOne(Pembayaran::class);
=======
    public function detailPeriksas()
    {
        return $this->hasMany(DetailPeriksa::class, 'id_periksa');
>>>>>>> 560471751d6c4635e20b86cda26e6142c14df4d8
    }
}