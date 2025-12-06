<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class kelasdetail extends Model
{
    use HasFactory;

    protected $table = 'kelasdetails';

    protected $fillable = [
        'siswa_id',
        'kelas_id',
        'tahun_ajar_id',
        'status',
    ];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }

    public function kelas()
    {
         return $this->belongsTo(kelas::class);
    }

    public function tahunAjar()
    {
         return $this->belongsTo(tahun_ajar::class);
    }
}
