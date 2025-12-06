<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class tahun_ajar extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_tahun_ajara',
        'nama_tahun_ajaran',
    ];

    public function siswas()
    {
        return $this->hasMany(Siswa::class);
    }  

    public function KelasDetails()
    {
        return $this->hasMany(kelasdetail::class);
    }
}
