<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DosenModel extends Model
{
    use HasFactory;

    protected $table = 'tbl_dosen';

    protected $fillable = [
        'nip', 'nama', 'email', 'id_dosen', 'kode_dosen', 'status_dosen', 'role_dosen', 'id_kbk',
    ];

    public function kbk()
    {
        return $this->belongsTo(KbkModel::class, 'id_kbk', 'id_kbk');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'nip', 'nomor_induk');
    }
}
