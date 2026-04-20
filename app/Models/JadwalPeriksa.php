<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
<<<<<<< HEAD
=======
use App\Models\Dokter;
use App\Models\DaftarPoli;
>>>>>>> 560471751d6c4635e20b86cda26e6142c14df4d8

class JadwalPeriksa extends Model
{
    protected $table = 'jadwal_periksa';

    protected $fillable = [
<<<<<<< HEAD
        'id_poli',     
=======
>>>>>>> 560471751d6c4635e20b86cda26e6142c14df4d8
        'id_dokter',
        'hari',
        'jam_mulai',
        'jam_selesai',
    ];

<<<<<<< HEAD
    // RELASI KE POLI
    public function poli()
    {
        return $this->belongsTo(Poli::class, 'id_poli');
    }

    // RELASI KE DOKTER
    public function dokter()
    {
        return $this->belongsTo(User::class, 'id_dokter');
    }

    // RELASI KE PENDAFTARAN
    public function daftarPoli()
=======
    public function dokter()
    {
        return $this->belongsTo(Dokter::class, 'id_dokter');
    }

    public function daftarPolis()
>>>>>>> 560471751d6c4635e20b86cda26e6142c14df4d8
    {
        return $this->hasMany(DaftarPoli::class, 'id_jadwal');
    }
}