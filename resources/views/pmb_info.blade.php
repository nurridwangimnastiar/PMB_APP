<!-- resources/views/pmb_info.blade.php -->
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Informasi PMB</title>
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    @vite('resources/css/app.css')
    @vite('resources/js/app.js')
</head>
<body class="bg-green-50">
    <div class="container mx-auto py-10">
        <h1 class="text-2xl font-bold mb-5 text-green-800">Informasi Penerimaan Mahasiswa Baru</h1>
        <p class="text-gray-700">Berikut adalah informasi terkait penerimaan mahasiswa baru:</p>

        @if(count($sistemPmbs) > 0)
            <ul>
                @foreach($sistemPmbs as $sistemPmb)
                    <li class="text-gray-700">Total Program Studi: {{ $sistemPmb->total_program_studi }}</li>
                @endforeach
            </ul>
        @else
            <p class="text-gray-700">Tidak ada informasi PMB yang tersedia.</p>
        @endif

        <a href="{{ route('index') }}" class="inline-block mt-5 bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
            Kembali ke Halaman Utama
        </a>
    </div>
</body>
</html>