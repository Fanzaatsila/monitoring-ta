<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MahasiswaModel extends Model
{
    use HasFactory;

    protected $table = 'tbl_mahasiswa';

    protected $fillable = [
        'nim', 'nama', 'email', 'tahun_masuk', 'kelas', 'id_prodi', 'status_ta', 'tahun_ta',
    ];

    public function prodi()
    {
        return $this->belongsTo(ProdiModel::class, 'id_prodi', 'id_prodi');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'nim', 'nomor_induk');
    }

    public function kota()
    {
        return $this->belongsTo(KotaModel::class, 'id_kota', 'id');
    }
}
