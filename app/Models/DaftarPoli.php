<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
<<<<<<< HEAD
=======
use App\Models\User;
use App\Models\Periksa;
use App\Models\JadwalPeriksa;
>>>>>>> 560471751d6c4635e20b86cda26e6142c14df4d8

class DaftarPoli extends Model
{
    protected $table = 'daftar_poli';

    protected $fillable = [
        'id_jadwal',
        'id_pasien',
        'keluhan',
<<<<<<< HEAD
        'no_antrian'
=======
        'no_antrian',
        'status'
>>>>>>> 560471751d6c4635e20b86cda26e6142c14df4d8
    ];

    public function pasien()
    {
        return $this->belongsTo(User::class, 'id_pasien');
    }

<<<<<<< HEAD
    public function jadwal()
=======
    public function jadwalPeriksa()
>>>>>>> 560471751d6c4635e20b86cda26e6142c14df4d8
    {
        return $this->belongsTo(JadwalPeriksa::class, 'id_jadwal');
    }

    public function periksa()
    {
        return $this->hasOne(Periksa::class, 'id_daftar_poli');
    }
<<<<<<< HEAD
}
=======
}
>>>>>>> 560471751d6c4635e20b86cda26e6142c14df4d8
