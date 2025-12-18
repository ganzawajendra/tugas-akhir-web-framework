<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UseCase extends Model
{
    // Nama tabel jika berbeda dengan jamak bahasa inggris (opsional)
    protected $table = 'use_cases';

    // Daftar kolom yang boleh diisi secara massal
    protected $fillable = [
        'title',
        'description',
        'difficulty',
        'isActive'
    ];
}
