<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dokter extends Model
{
    protected $fillable = [
        'nama',
        'spesialisasi',
        'no_telepon',
        'email',
        'alamat',
        'status'
    ];

    public function pemeriksaans()
    {
        return $this->hasMany(Pemeriksaan::class);
    }
}