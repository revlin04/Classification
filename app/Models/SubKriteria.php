<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubKriteria extends Model
{
    use HasFactory;
    protected $table = "sub_kriterias";
    protected $primaryKey = 'id';

    protected $fillable = [
        'kode_kriteria',
        'nama_sub',
        'bobot'
    ];
    public function kriteria()
    {
        return $this->belongsTo(Kriteria::class, 'kode_kriteria', 'kode_kriteria');
    }
}
