<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KbkModel extends Model
{
    use HasFactory;

    protected $table = 'tbl_kbk';
    protected $primaryKey = 'id_kbk';

    protected $fillable = [
        'kbk',
        'deskripsi',
    ];

    public function dosen()
    {
        return $this->hasMany(DosenModel::class, 'id_kbk', 'id_kbk');
    }
}
