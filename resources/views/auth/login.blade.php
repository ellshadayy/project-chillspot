<x-guest-layout>
    <div class="text-center mb-6">
        <h2 class="text-2xl font-black text-gray-800 tracking-tight">Masuk</h2>
        <p class="text-xs text-gray-500 font-medium">Temukan tempat chill favoritmu sekarang.</p>
    </div>

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf
        
        <div>
            <label for="email" class="block mb-1.5 ml-1 text-[10px] font-bold text-gray-400 uppercase tracking-widest">
                <i class="fa-solid fa-envelope mr-1"></i> Alamat Email
            </label>
            <input id="email" type="email" name="email" :value="old('email')" required autofocus 
                   class="w-full px-5 py-3 bg-white/50 border border-gray-100 rounded-2xl focus:ring-2 focus:ring-indigo-400 placeholder-gray-300 text-sm shadow-sm transition" 
                   placeholder="contoh: elsha@xyz.com">
            <x-input-error :messages="$errors->get('email')" class="mt-1" />
        </div>

        <div x-data="{ show: false }">
            <label for="password" class="block mb-1.5 ml-1 text-[10px] font-bold text-gray-400 uppercase tracking-widest">
                <i class="fa-solid fa-lock mr-1"></i> Kata Sandi
            </label>
            <div class="relative">
                <input id="password" :type="show ? 'text' : 'password'" name="password" required 
                       class="w-full px-5 py-3 bg-white/50 border border-gray-100 rounded-2xl focus:ring-2 focus:ring-indigo-400 placeholder-gray-300 text-sm shadow-sm transition" 
                       placeholder="Masukkan password">
                
                <button type="button" @click="show = !show" class="absolute right-4 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-indigo-600 focus:outline-none">
                    <i x-show="!show" class="fa-solid fa-eye"></i>
                    <i x-show="show" class="fa-solid fa-eye-slash" style="display: none;"></i>
                </button>
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-1" />
        </div>

        <div class="flex items-center justify-between text-[11px] font-bold uppercase tracking-wider">
            <label class="flex items-center text-gray-500 hover:text-indigo-600 transition cursor-pointer">
                <input type="checkbox" name="remember" class="w-4 h-4 rounded border-gray-300 bg-white text-indigo-600 focus:ring-indigo-500 shadow-sm">
                <span class="ml-2">Ingat Saya</span>
            </label>
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="text-indigo-500 hover:text-indigo-700 font-black">
                    Lupa Password?
                </a>
            @endif
        </div>

        <div class="pt-2">
            <button type="submit" class="w-full py-4 bg-indigo-600 text-white rounded-2xl font-black text-xs uppercase tracking-[0.2em] shadow-lg shadow-indigo-200 hover:bg-indigo-700 transform active:scale-95 transition">
                <i class="fa-solid fa-right-to-bracket mr-2"></i> Masuk
            </button>
        </div>

        <div class="text-center pt-4">
            <p class="text-xs text-gray-400 font-medium">
                Belum punya akun? 
                <a href="{{ route('register') }}" class="text-indigo-600 font-black hover:underline ml-1">
                   Daftar Sekarang
                </a>
            </p>
        </div>
    </form>
</x-guest-layout>