<!-- resources/views/admin/dashboard.blade.php -->
@extends('layouts.admin')

@section('content')
    <div class="container mx-auto py-10">
        <!-- Dashboard Header -->
        <div class="flex justify-between items-center mb-5">
            <div>
                <h1 class="text-3xl font-bold text-green-700">Dashboard Administrator</h1>
                <p class="text-gray-700">Selamat datang, Administrator!</p>
            </div>
            <div>
                <a href="{{ route('logout') }}" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">
                    Logout
                </a>
            </div>
        </div>


    </div>
@endsection