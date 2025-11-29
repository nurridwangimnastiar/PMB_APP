@extends('layouts.admin')

@section('content')
    <div class="container mx-auto py-10">
        <h1 class="text-3xl font-bold mb-5 text-green-700">Data Mahasiswa Baru</h1>
        <div class="mb-5">
            <a href="{{ route('admin.mahasiswa.create') }}" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                Tambah Mahasiswa Baru
            </a>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full bg-white rounded shadow-md">
                <thead>
                    <tr class="bg-green-100">
                        <th class="py-2 px-4 border-b text-green-700">NIM</th>
                        <th class="py-2 px-4 border-b text-green-700">Nama Lengkap</th>
                        <th class="py-2 px-4 border-b text-green-700">Tempat Lahir</th>
                        <th class="py-2 px-4 border-b text-green-700">Tanggal Lahir</th>
                        <th class="py-2 px-4 border-b text-green-700">Biaya Semester</th>
                        <th class="py-2 px-4 border-b text-green-700">Administrator</th>
                        <th class="py-2 px-4 border-b text-green-700">Semester</th>
                        <th class="py-2 px-4 border-b text-green-700">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($mahasiswaBarus as $mahasiswaBaru)
                        <tr>
                            <td class="py-2 px-4 border-b">{{ $mahasiswaBaru->NIM }}</td>
                            <td class="py-2 px-4 border-b">{{ $mahasiswaBaru->NamaLengkap }}</td>
                            <td class="py-2 px-4 border-b">{{ $mahasiswaBaru->TempatLahir }}</td>
                            <td class="py-2 px-4 border-b">{{ $mahasiswaBaru->TanggalLahir }}</td>
                            <td class="py-2 px-4 border-b">{{ $mahasiswaBaru->BiayaSemester }}</td>
                            <td class="py-2 px-4 border-b">{{ $mahasiswaBaru->administrator->NamaLengkap }}</td>
                            <td class="py-2 px-4 border-b">{{ $mahasiswaBaru->semester->NamaSemester }}</td>
                            <td class="py-2 px-4 border-b">
                                <a href="{{ route('admin.mahasiswa.edit', $mahasiswaBaru->NIM) }}" class="text-yellow-500 hover:text-yellow-700">Edit</a>
                                <form action="{{ route('admin.mahasiswa.destroy', $mahasiswaBaru->NIM) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-500 hover:text-red-700" onclick="return confirm('Apakah Anda yakin ingin menghapus?')">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection