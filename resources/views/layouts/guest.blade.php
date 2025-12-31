<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>ChillSpot - Join Us</title>
    
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    
        <style>
            .mesh-bg {
                background-color: #ffffff;
                background-image: 
                    radial-gradient(at 0% 0%, hsla(253,16%,7%,1) 0, transparent 50%), 
                    radial-gradient(at 50% 0%, hsla(225,39%,30%,1) 0, transparent 50%), 
                    radial-gradient(at 100% 0%, hsla(339,49%,30%,1) 0, transparent 50%);
            }
        </style>
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen w-full flex flex-col justify-center items-center relative py-10 px-4" 
             style="background: radial-gradient(circle at top left, #e0e7ff, #f5f3ff, #fdf2f8);">
            
            <div class="absolute top-20 left-10 w-72 h-72 bg-purple-200 rounded-full mix-blend-multiply filter blur-[80px] opacity-70"></div>
            <div class="absolute bottom-20 right-10 w-72 h-72 bg-indigo-200 rounded-full mix-blend-multiply filter blur-[80px] opacity-70"></div>
            <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-96 h-96 bg-pink-100 rounded-full mix-blend-multiply filter blur-[100px] opacity-50"></div>

            <div class="z-10 w-full sm:max-w-md">
                <div class="text-center mb-8">
                    <h1 class="text-4xl font-black text-gray-900 tracking-tighter drop-shadow-sm">
                        CHILL<span class="text-indigo-600">SPOT.</span>
                    </h1>
                </div>

                <div class="bg-white/70 backdrop-blur-xl border border-white/50 shadow-[0_8px_32px_0_rgba(31,38,135,0.07)] rounded-[2.5rem] px-8 py-10">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </body>
</html>