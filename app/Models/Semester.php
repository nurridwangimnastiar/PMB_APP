<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Semester extends Model
{
    use HasFactory;

    protected $table = 'semesters';
    protected $primaryKey = 'SemesterID';
    public $timestamps = true; // Karena ada kolom timestamps
    protected $fillable = [
        'NamaSemester',
        'TanggalMulai',
        'TanggalSelesai',
    ];
}