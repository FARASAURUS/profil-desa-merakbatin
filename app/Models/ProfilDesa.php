<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProfilDesa extends Model
{
    use HasFactory;

    protected $table = 'profil_desa';

    // Mass assignable attributes
    protected $fillable = [
        'nama_desa',
        'sejarah',
        'visi',
        'misi',
        'alamat',
        'kecamatan',
        'kabupaten',
        'provinsi',
    ];
}
