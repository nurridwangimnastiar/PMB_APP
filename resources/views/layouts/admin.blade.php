<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-green-50">
    <div class="flex h-screen">
        <!-- Sidebar -->
        <div class="bg-green-800 text-white w-64 py-4 px-6">
            <div class="font-bold text-2xl mb-4">Admin Panel</div>
            <ul>
                <li class="mb-2">
                    <a href="{{ route('admin.dashboard') }}" class="hover:text-green-300">Dashboard</a>
                </li>
                <li class="mb-2">
                    <a href="{{ route('admin.mahasiswa.index') }}" class="hover:text-green-300">Mahasiswa Baru</a>
                </li>
                <!-- Tambahkan menu lain sesuai kebutuhan -->
            </ul>
        </div>

        <!-- Content -->
        <div class="flex-1 overflow-x-hidden overflow-y-auto">
            <div class="container mx-auto py-10">
                @yield('content')
            </div>
        </div>
    </div>
</body>
</html>