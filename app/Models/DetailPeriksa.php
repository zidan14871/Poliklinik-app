<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Obat;
use App\Models\Periksa;

class DetailPeriksa extends Model
{
    protected $table = 'detail_periksa';

    protected $fillable = [
        'id_periksa',
        'id_obat'
    ];

    public function obat()
    {
        return $this->belongsTo(Obat::class, 'id_obat');
    }

    public function periksa()
    {
        return $this->belongsTo(Periksa::class, 'id_periksa');
    }
}