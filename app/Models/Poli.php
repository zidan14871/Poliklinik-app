<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Poli extends Model
{
    protected $table = 'poli';

    protected $fillable = [
        'nama_poli',
        'keterangan',
    ];

    public function dokters()
    {
        return $this->hasMany(User::class, 'id_poli');
    }
<<<<<<< HEAD

    public function getNamaAttribute()
    {
        return $this->nama_poli;
    }
=======
>>>>>>> 560471751d6c4635e20b86cda26e6142c14df4d8
}
