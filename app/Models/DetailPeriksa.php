<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
<<<<<<< HEAD
=======
use App\Models\Obat;
use App\Models\Periksa;
>>>>>>> 560471751d6c4635e20b86cda26e6142c14df4d8

class DetailPeriksa extends Model
{
    protected $table = 'detail_periksa';

    protected $fillable = [
        'id_periksa',
<<<<<<< HEAD
        'id_obat',
    ];

=======
        'id_obat'
    ];

    public function obat()
    {
        return $this->belongsTo(Obat::class, 'id_obat');
    }

>>>>>>> 560471751d6c4635e20b86cda26e6142c14df4d8
    public function periksa()
    {
        return $this->belongsTo(Periksa::class, 'id_periksa');
    }
<<<<<<< HEAD

    public function obat()
    {
        return $this->belongsTo(\App\Models\Obat::class, 'id_obat');
    }
}
=======
}
>>>>>>> 560471751d6c4635e20b86cda26e6142c14df4d8
