<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class CreateMahasiswaBarusTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('mahasiswa_barus', function (Blueprint $table) {
            $table->string('NIM')->primary();
            $table->string('NamaLengkap');
            $table->string('TempatLahir');
            $table->date('TanggalLahir');
            $table->double('BiayaSemester');
            $table->unsignedBigInteger('AdministratorID');
            $table->unsignedBigInteger('SemesterID');
            $table->timestamps();

            $table->foreign('AdministratorID')->references('AdministratorID')->on('administrators');
            $table->foreign('SemesterID')->references('SemesterID')->on('semesters');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('mahasiswa_barus');
        Schema::enableForeignKeyConstraints();
    }
}