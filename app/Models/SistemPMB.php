<?php
// app/Models/SistemPmb.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SistemPMB extends Model
{
    protected $table = 'sistem_pmbs';
    protected $fillable = ['total_program_studi'];
}