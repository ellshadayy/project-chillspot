<nav x-data="{ open: false }" class="bg-white border-b border-gray-100 shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-3 group">
                        
                        <span class="text-xl font-black tracking-tighter text-gray-900 group-hover:text-indigo-600 transition-colors">
                            CHILL<span class="text-indigo-600">SPOT.</span>
                        </span>
                    </a>
                </div>

                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="text-lg font-bold">
                        <i class="fa-solid fa-compass mr-2 text-sm"></i> {{ __('Jelajah') }}
                    </x-nav-link>

                   <x-nav-link :href="route('bookmark.index')" :active="request()->routeIs('bookmark.*')" class="text-lg font-black">
                        <i class="fa-solid fa-bookmark mr-2"></i> {{ __('Koleksi') }}
                    </x-nav-link>
                </div>
            </div>

            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-4 py-2 border border-gray-100 text-sm leading-4 font-bold rounded-xl text-gray-500 bg-gray-50 hover:text-indigo-600 hover:bg-white transition ease-in-out duration-150 shadow-sm">
                            <i class="fa-solid fa-user-circle mr-2 text-lg"></i>
                            <div>{{ Auth::user()->name }}</div>

                            <div class="ms-1">
                                <i class="fa-solid fa-chevron-down text-[10px]"></i>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        @if(Auth::user()->role === 'admin')
                            <x-dropdown-link :href="route('admin.dashboard')" class="text-indigo-600 font-bold">
                                <i class="fa-solid fa-user-shield mr-2"></i> {{ __('Panel Admin') }}
                            </x-dropdown-link>
                            <hr class="border-gray-100">
                        @endif

                        <x-dropdown-link :href="route('profile.edit')">
                            <i class="fa-solid fa-user-pen mr-2"></i> {{ __('Profil Saya') }}
                        </x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault(); this.closest('form').submit();" class="text-red-500">
                                <i class="fa-solid fa-right-from-bracket mr-2"></i> {{ __('Keluar') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-indigo-500 hover:bg-gray-100 focus:outline-none transition duration-150">
                    <i :class="{'hidden': open, 'block': ! open }" class="fa-solid fa-bars text-xl"></i>
                    <i :class="{'hidden': ! open, 'block': open }" class="fa-solid fa-xmark text-xl hidden"></i>
                </button>
            </div>
        </div>
    </div>

    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-gray-50 border-t border-gray-100">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                <i class="fa-solid fa-compass mr-2"></i> {{ __('Jelajah') }}
            </x-responsive-nav-link>

           <x-responsive-nav-link :href="route('bookmark.index')" :active="request()->routeIs('bookmark.*')">
                {{ __('Koleksi') }}
            </x-responsive-nav-link>
        </div>

        <div class="pt-4 pb-1 border-t border-gray-200">
            <div class="px-4 flex items-center gap-3">
                <div class="h-10 w-10 bg-indigo-100 rounded-full flex items-center justify-center text-indigo-600">
                    <i class="fa-solid fa-user text-lg"></i>
                </div>
                <div>
                    <div class="font-bold text-base text-gray-800">{{ Auth::user()->name }}</div>
                    <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
                </div>
            </div>

            <div class="mt-3 space-y-1">
                @if(Auth::user()->role === 'admin')
                    <x-responsive-nav-link :href="route('admin.dashboard')" class="text-indigo-600 font-bold">
                         <i class="fa-solid fa-user-shield mr-2"></i> {{ __('Panel Admin') }}
                    </x-responsive-nav-link>
                @endif

                <x-responsive-nav-link :href="route('profile.edit')">
                    <i class="fa-solid fa-user-pen mr-2"></i> {{ __('Profil Saya') }}
                </x-responsive-nav-link>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault(); this.closest('form').submit();" class="text-red-500">
                        <i class="fa-solid fa-right-from-bracket mr-2"></i> {{ __('Keluar') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>