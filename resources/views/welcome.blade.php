<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ChillSpot - Temukan Tempat Nyamanmu</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased font-sans bg-gray-50">
    <nav class="p-6 flex justify-between items-center max-w-7xl mx-auto">
        <h1 class="text-2xl font-black text-indigo-600 tracking-tighter">CHILL<span class="text-gray-900">SPOT.</span></h1>
        <div class="space-x-4">
            @if (Route::has('login'))
                @auth
                    <a href="{{ url('/dashboard') }}" class="text-sm font-bold text-gray-700 hover:text-indigo-600 transition">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="text-sm font-bold text-gray-700 hover:text-indigo-600 transition">Masuk</a>
                    <a href="{{ route('register') }}" class="ml-4 px-6 py-2 bg-indigo-600 text-white rounded-full text-sm font-bold shadow-lg hover:bg-indigo-700 transition">Daftar</a>
                @endauth
            @endif
        </div>
    </nav>

  <main class="max-w-7xl mx-auto px-6 h-[calc(100vh-100px)] flex flex-col md:flex-row items-center justify-between overflow-hidden">
    <div class="md:w-1/2 space-y-4 text-center md:text-left">
        <h2 class="text-4xl md:text-6xl font-black text-gray-900 leading-tight">
            Cari Tempat <span class="text-indigo-600">Bersantai</span> Makin Gampang.
        </h2>
        <p class="text-gray-500 text-base md:pr-20">
            Temukan berbagai tempat dengan suasana yang pas buat kamu.
        </p>
        </div>

    <div class="md:w-1/2 mt-8 md:mt-0 relative">
        <div class="w-full h-[380px] bg-indigo-100 rounded-[3rem] overflow-hidden shadow-2xl rotate-3">
             <img src="{{ asset('img/cafe.jpg') }}" class="w-full h-full object-cover">
        </div>
    </div>
</main>
</body>
</html> 