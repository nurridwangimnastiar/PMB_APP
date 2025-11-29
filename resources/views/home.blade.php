<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda</title>
    @vite('resources/css/app.css')
    @vite('resources/js/app.js')
</head>
<body class="bg-green-50">
    <div class="container mx-auto p-8">
        <h1 class="text-3xl font-semibold text-green-800 mb-6">Selamat Datang di PMB UNILAM</h1>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-white shadow-lg rounded-lg overflow-hidden">
                <a href="{{ route('pmb') }}" class="block px-6 py-4 bg-green-100 hover:bg-green-200 transition duration-300 ease-in-out">
                    <div class="text-xl font-medium text-green-700">Informasi PMB UNILAM</div>
                </a>
            </div>

            <div class="bg-white shadow-lg rounded-lg overflow-hidden">
                <a href="{{ route('admin') }}" class="block px-6 py-4 bg-green-100 hover:bg-green-200 transition duration-300 ease-in-out">
                    <div class="text-xl font-medium text-green-700">Login Administrator</div>
                </a>
            </div>
        </div>
    </div>
</body>
</html>