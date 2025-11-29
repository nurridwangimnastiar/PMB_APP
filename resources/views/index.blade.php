<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Utama</title>
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    @vite('resources/css/app.css')
    @vite('resources/js/app.js')
</head>
<body class="bg-green-50">
    <div class="container mx-auto py-10">
        <h1 class="text-3xl font-bold text-center mb-5 text-green-800">Selamat Datang</h1>
        <div class="flex justify-center space-x-5">
            <a href="{{ route('pmb_info') }}" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                Informasi PMB
            </a>
            <a href="{{ route('login_page') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                Login
            </a>
        </div>
    </div>
</body>
</html>