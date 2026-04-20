<?php
<<<<<<< HEAD

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
=======
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\DetailPeriksa;
>>>>>>> 560471751d6c4635e20b86cda26e6142c14df4d8

class Obat extends Model
{
    protected $table = 'obat';

    protected $fillable = [
        'nama_obat',
<<<<<<< HEAD
        'stok',
=======
        'kemasan',
>>>>>>> 560471751d6c4635e20b86cda26e6142c14df4d8
        'harga',
    ];

    public function detailPeriksas()
    {
        return $this->hasMany(DetailPeriksa::class, 'id_obat');
    }
}