<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Administrator extends Model
{
    use HasFactory;

    protected $table = 'administrators'; // Nama tabel
    protected $primaryKey = 'AdministratorID'; // Primary key
    public $timestamps = true; // Aktifkan timestamps

    protected $fillable = [
        'username',
        'password',
    ];

    protected $hidden = [
        'password', // Sembunyikan password saat model dikonversi ke array/JSON
    ];
}