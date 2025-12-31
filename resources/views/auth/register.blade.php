<x-guest-layout>
    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <div>
            <x-input-label for="name">
                <i class="fa-solid fa-user mr-1 text-gray-400"></i> {{ __('Nama Lengkap') }}
            </x-input-label>
            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="email">
                <i class="fa-solid fa-envelope mr-1 text-gray-400"></i> {{ __('Alamat Email') }}
            </x-input-label>
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="mt-4" x-data="{ show: false }">
            <x-input-label for="password">
                <i class="fa-solid fa-lock mr-1 text-gray-400"></i> {{ __('Kata Sandi Baru') }}
            </x-input-label>
            
            <div class="relative mt-1">
                <x-text-input id="password" 
                            class="block w-full pr-10"
                            ::type="show ? 'text' : 'password'"
                            name="password"
                            required autocomplete="new-password" />
                
                <button type="button" @click="show = !show" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-indigo-600">
                    <i x-show="!show" class="fa-solid fa-eye"></i>
                    <i x-show="show" class="fa-solid fa-eye-slash" style="display: none;"></i>
                </button>
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="mt-4" x-data="{ show: false }">
            <x-input-label for="password_confirmation">
                <i class="fa-solid fa-shield-check mr-1 text-gray-400"></i> {{ __('Konfirmasi Kata Sandi') }}
            </x-input-label>

            <div class="relative mt-1">
                <x-text-input id="password_confirmation" 
                            class="block w-full pr-10"
                            ::type="show ? 'text' : 'password'"
                            name="password_confirmation" required autocomplete="new-password" />

                <button type="button" @click="show = !show" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-indigo-600">
                    <i x-show="!show" class="fa-solid fa-eye"></i>
                    <i x-show="show" class="fa-solid fa-eye-slash" style="display: none;"></i>
                </button>
            </div>
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center justify-between mt-6">
            <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none" href="{{ route('login') }}">
                {{ __('Sudah punya akun?') }}
            </a>

            <x-primary-button class="ms-4">
                <i class="fa-solid fa-user-plus mr-2"></i> {{ __('Daftar') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>