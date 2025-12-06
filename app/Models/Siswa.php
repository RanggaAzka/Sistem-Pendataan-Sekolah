<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    use HasFactory;

    protected $fillable = [
        'nisn',
        'nama_lengkap',
        'jenis_kelamin',
        'alamat',
        'jurusan_id',
        'tanggal_lahir',
        'kelas_id',
        'tahun_ajar_id',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
    ];

    public function jurusan()
    {
        return $this->belongsTo(jurusan::class);
    }

    public function kelas()
    {
        return $this->belongsTo(kelas::class);
    }

    public function tahunAjar()
    {
        return $this->belongsTo(tahun_ajar::class);
    }

    public function kelasDetails()
    {
        return $this->hasMany(kelasdetail::class);
    }
}
