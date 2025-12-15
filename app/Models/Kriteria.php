<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kriteria extends Model
{
    use HasFactory;

    protected $table = 'kriterias';

    // Mengatur kode_kriteria sebagai primary key
    protected $primaryKey = 'kode_kriteria';

    // Tipe data primary key
    protected $keyType = 'string';

    // Menonaktifkan auto-incrementing
    public $incrementing = false;

    protected $fillable = [
        'kode_kriteria',
        'nama_kriteria',
        'jenis',
        'bobot'
    ];

    public function subkriteria()
    {
        return $this->hasMany(subkriteria::class, 'kode_kriteria');
    }
}
