<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pasien extends Model
{
    protected $fillable = [
        'no_rm',
        'nama',
        'jenis_kelamin',
        'tanggal_lahir',
        'no_telepon',
        'alamat'
    ];

    public function pemeriksaans()
    {
        return $this->hasMany(Pemeriksaan::class);
    }
}