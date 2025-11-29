<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laravel + Tailwind Test</title>
    @vite('resources/css/app.css')
    @vite('resources/js/app.js')
</head>
<body class="antialiased bg-gray-100 flex items-center justify-center h-screen">
    <div class="text-center space-y-4">
        <h1 class="text-5xl font-extrabold text-blue-600">🎉 Tailwind CSS Berhasil!</h1>
        <p class="text-gray-700 text-lg">
            Laravel 12 + Tailwind v4 sudah berjalan dengan baik.
        </p>
        <button class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg shadow">
            Uji Tombol
        </button>
    </div>
</body>
</html>
