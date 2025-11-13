<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pelanggan extends Model
{
    protected $primaryKey = 'id_pelanggan';
    protected $fillable = ['nama', 'nomor_telepon', 'email'];

    public function reservasis()
    {
        return $this->hasMany(Reservation::class, 'id_pelanggan');
    }
}

