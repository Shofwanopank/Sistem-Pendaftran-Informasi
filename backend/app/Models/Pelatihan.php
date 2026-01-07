<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pelatihan extends Model
{
    protected $fillable = [
        'judul',
        'deskripsi',
        'tanggal_mulai',
        'tanggal_selesai',
        'kuota'
    ];


    public function pendaftarans()
{
    return $this->hasMany(Pendaftaran::class);
}

}

