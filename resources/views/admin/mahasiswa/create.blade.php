<!-- resources/views/admin/mahasiswa/create.blade.php -->
@extends('layouts.admin')

@section('content')
    <div class="container mx-auto py-10">
        <h1 class="text-3xl font-bold mb-5 text-green-700">Tambah Mahasiswa Baru</h1>
        <div class="w-full max-w-lg">
            <form action="{{ route('admin.mahasiswa.store') }}" method="POST" class="bg-white shadow-md rounded px-8 pt-6 pb-8 mb-4">
                @csrf
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="NIM">
                        NIM
                    </label>
                    <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="NIM" name="NIM" type="text" placeholder="NIM" required>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="NamaLengkap">
                        Nama Lengkap
                    </label>
                    <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="NamaLengkap" name="NamaLengkap" type="text" placeholder="Nama Lengkap" required>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="TempatLahir">
                        Tempat Lahir
                    </label>
                    <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="TempatLahir" name="TempatLahir" type="text" placeholder="Tempat Lahir" required>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="TanggalLahir">
                        Tanggal Lahir
                    </label>
                    <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="TanggalLahir" name="TanggalLahir" type="date" required>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="BiayaSemester">
                        Biaya Semester
                    </label>
                    <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="BiayaSemester" name="BiayaSemester" type="number" step="0.01" placeholder="Biaya Semester" required>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="AdministratorID">
                        Administrator
                    </label>
                    <select class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="AdministratorID" name="AdministratorID" required>
                        @foreach($administrators as $administrator)
                            <option value="{{ $administrator->AdministratorID }}">{{ $administrator->NamaLengkap }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-6">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="SemesterID">
                        Semester
                    </label>
                    <select class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="SemesterID" name="SemesterID" required>
                        @foreach($semesters as $semester)
                            <option value="{{ $semester->SemesterID }}">{{ $semester->NamaSemester }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex items-center justify-between">
                    <button class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline" type="submit">
                        Simpan
                    </button>
                    <a href="{{ route('admin.mahasiswa.index') }}" class="inline-block align-baseline font-bold text-sm text-green-500 hover:text-green-800">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection