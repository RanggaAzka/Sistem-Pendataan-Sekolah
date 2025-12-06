<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class kelas extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_kelas',
        'level_kelas',
        'jurusan_id',
    ];

    public function jurusan()
    {
        return $this->belongsTo(jurusan::class);
    }

    public function kelasDetails()
    {
        return $this->hasMany(kelasdetail::class);
    }

    public function siswas()
    {
        return $this->hasMany(Siswa::class);
    }
}
