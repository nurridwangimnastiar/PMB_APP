<?php

namespace App\Http\Controllers;

use App\Models\MahasiswaBaru;
use App\Models\Administrator;
use App\Models\Semester;
use Illuminate\Http\Request;

class AdminMahasiswaBaruController extends Controller
{
    public function index()
    {
        $mahasiswaBarus = MahasiswaBaru::with(['administrator', 'semester'])->get();
        return view('admin.mahasiswa.index', compact('mahasiswaBarus'));
    }

    public function create()
    {
        $administrators = Administrator::all();
        $semesters = Semester::all();
        return view('admin.mahasiswa.create', compact('administrators', 'semesters'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'NIM' => 'required|string|unique:mahasiswa_barus',
            'NamaLengkap' => 'required|string',
            'TempatLahir' => 'required|string',
            'TanggalLahir' => 'required|date',
            'BiayaSemester' => 'required|numeric',
            'AdministratorID' => 'required|exists:administrators,AdministratorID',
            'SemesterID' => 'required|exists:semesters,SemesterID',
        ]);

        MahasiswaBaru::create($request->all());

        return redirect()->route('admin.mahasiswa.index')->with('success', 'Mahasiswa baru berhasil ditambahkan.');
    }

    public function show(MahasiswaBaru $mahasiswaBaru)
    {
    $mahasiswaBaru->load('administrator', 'semester'); // Eager load relasi
    return view('admin.mahasiswa.show', compact('mahasiswaBaru'));
    }

    public function edit(MahasiswaBaru $mahasiswaBaru)
    {
    $administrators = Administrator::all();
    $semesters = Semester::all();
    return view('admin.mahasiswa.edit', compact('mahasiswaBaru', 'administrators', 'semesters'));
    }

    public function update(Request $request, $NIM)
    {
    $mahasiswaBaru = MahasiswaBaru::findOrFail($NIM);

    $request->validate([
        'NamaLengkap' => 'required|string',
        'TempatLahir' => 'required|string',
        'TanggalLahir' => 'required|date',
        'BiayaSemester' => 'required|numeric',
        'AdministratorID' => 'required|exists:administrators,AdministratorID',
        'SemesterID' => 'required|exists:semesters,SemesterID',
    ]);

    $mahasiswaBaru->update($request->all());

    return redirect()->route('admin.mahasiswa.index')->with('success', 'Mahasiswa baru berhasil diperbarui.');
    }

    public function destroy($NIM)
    {
    $mahasiswaBaru = MahasiswaBaru::findOrFail($NIM);
    $mahasiswaBaru->delete();

    return redirect()->route('admin.mahasiswa.index')->with('success', 'Mahasiswa baru berhasil dihapus.');
    }
}