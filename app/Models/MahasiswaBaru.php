<?php
// app/Models/MahasiswaBaru.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Administrator;
use App\Models\Semester; // Tambahkan baris ini

class MahasiswaBaru extends Model
{
    use HasFactory;

    protected $table = 'mahasiswa_barus';
    protected $primaryKey = 'NIM';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'NIM',
        'NamaLengkap',
        'TempatLahir',
        'TanggalLahir',
        'BiayaSemester',
        'AdministratorID',
        'SemesterID',
    ];

    public function administrator()
    {
        return $this->belongsTo(Administrator::class, 'AdministratorID', 'AdministratorID');
    }

    public function semester()
    {
        return $this->belongsTo(Semester::class, 'SemesterID', 'SemesterID');
    }
}