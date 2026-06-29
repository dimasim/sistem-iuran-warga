<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Iuran extends Model
{
    protected $table = 'iuran';

    protected $fillable = ['id_warga', 'bulan', 'jumlah_iuran', 'status'];

    public function warga()
    {
        return $this->belongsTo(Warga::class, 'id_warga');
    }
}
