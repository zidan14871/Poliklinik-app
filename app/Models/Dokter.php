<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dokter extends Model
{
    protected $table = 'dokter';

    protected $fillable = [
        'nama_dokter',
        'id_poli',
    ];

    // 🔗 Relasi ke Poli
    public function poli()
    {
        return $this->belongsTo(Poli::class, 'id_poli');
    }

    // 🔗 Relasi ke Jadwal
    public function jadwals()
    {
        return $this->hasMany(JadwalPeriksa::class, 'id_dokter');
    }
}