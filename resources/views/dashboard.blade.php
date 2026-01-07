<x-app-layout>
    <x-slot name="header">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h2 class="text-3xl font-black text-gray-900 leading-tight">
                Halo, <span class="text-indigo-600">{{ Auth::user()->name }}!</span> 
            </h2>
            <p class="text-gray-500 font-medium mt-1">
                Sudah siap menemukan tempat bersantai hari ini?
            </p>
        </div>
    </div>
    </x-slot>

    <div class="max-w-7xl mx-auto mt-6 px-4 sm:px-6 lg:px-8">
        @if (session('error'))
            <div class="bg-red-500 text-white text-sm font-bold px-6 py-4 rounded-2xl shadow-lg flex items-center gap-3 animate-bounce">
                <span>🚫</span> {{ session('error') }}
            </div>
        @endif
    </div>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                <div class="mb-12 p-8 bg-indigo-900 rounded-[2.5rem] shadow-2xl">
                    <form action="{{ route('dashboard') }}" method="GET" class="flex flex-col lg:flex-row gap-5">
                        <div class="flex-1">
                            <input type="text" name="search" placeholder="Cari tempat bersantaimu..." 
                                class="w-full border-0 rounded-2xl shadow-sm focus:ring-4 focus:ring-yellow-400 py-5 px-8 text-lg" 
                                value="{{ request('search') }}">
                        </div>

                        <div class="flex flex-col md:flex-row items-end gap-4">
                            <div class="flex flex-col flex-1 min-w-[180px]">
                                <label class="text-[10px] font-black uppercase text-white/70 mb-1 ml-1">Pilih Aktivitas</label>
                                <select name="aktivitas" class="w-full border-0 rounded-2xl shadow-sm focus:ring-4 focus:ring-yellow-400 py-3.5 px-6 font-bold text-gray-600 appearance-none">
                                    <option value="">Semua Aktivitas</option>
                                    <option value="Kerja / Nugas" {{ request('aktivitas') == 'Kerja / Nugas' ? 'selected' : '' }}>Kerja / Nugas</option>
                                    <option value="Nongkrong" {{ request('aktivitas') == 'Nongkrong' ? 'selected' : '' }}>Nongkrong</option>
                                    <option value="Meeting" {{ request('aktivitas') == 'Meeting' ? 'selected' : '' }}>Meeting</option>
                                    <option value="Me Time" {{ request('aktivitas') == 'Me Time' ? 'selected' : '' }}>Me Time</option>
                                    <option value="Keluarga" {{ request('aktivitas') == 'Keluarga' ? 'selected' : '' }}>Keluarga</option>
                                </select>
                            </div>

                            <div class="flex flex-col flex-1 min-w-[150px]">
                                <label class="text-[10px] font-black uppercase text-white/70 mb-1 ml-1">Pilihan Area</label>
                                <select name="tipe" class="w-full border-0 rounded-2xl shadow-sm focus:ring-4 focus:ring-yellow-400 py-3.5 px-6 font-bold text-gray-600 appearance-none">
                                    <option value="">Semua Area</option>
                                    <option value="Indoor" {{ request('tipe') == 'Indoor' ? 'selected' : '' }}>Indoor</option>
                                    <option value="Outdoor" {{ request('tipe') == 'Outdoor' ? 'selected' : '' }}>Outdoor</option>
                                    <option value="Keduanya" {{ request('tipe') == 'Keduanya' ? 'selected' : '' }}>Keduanya</option>
                                </select>
                            </div>

                            <div class="flex flex-col w-full md:w-[120px]">
                                <label class="text-[10px] font-black uppercase text-white/70 mb-1 ml-1">Jumlah Orang</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                        <i class="fa-solid fa-users text-gray-400 text-xs"></i>
                                    </div>
                                    <input type="number" name="kapasitas" value="{{ request('kapasitas') }}" placeholder="0" 
                                        class="block w-full pl-10 pr-4 py-3.5 bg-white border-0 rounded-2xl shadow-sm font-bold text-gray-700 focus:ring-4 focus:ring-yellow-400 placeholder:text-gray-300">
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="bg-indigo-600 text-white font-black px-12 py-5 rounded-2xl hover:bg-indigo-500 transition-all shadow-xl hover:-translate-y-1 active:scale-95 text-lg">
                            <i class="fa-solid fa-magnifying-glass mr-2"></i> CARI
                        </button>
                    </form>
                </div>

                <div class="text-center mb-16">
                    <h1 class="text-sm font-bold text-gray-400 uppercase tracking-widest mb-4 font-mono">Terlalu banyak pilihan ?</h1>
                    <a href="{{ route('dashboard', ['acak' => 1]) }}" class="inline-flex items-center gap-4 bg-white border-4 border-indigo-600 text-indigo-600 hover:bg-indigo-600 hover:text-white font-black py-5 px-14 rounded-3xl transition-all duration-500 shadow-2xl group hover:-translate-y-2">
                        <i class="fa-solid fa-shuffle text-2xl group-hover:rotate-180 transition-transform duration-500"></i>
                        <span class="text-xl tracking-tight uppercase">Rekomendasi Cepat</span>
                    </a>
                </div>

                @if(isset($tempat_acak))
                    <div class="mb-20 animate-fade-in">
                        <h3 class="text-center text-xs font-black text-indigo-500 uppercase tracking-[0.4em] mb-8">
                            <i class="fa-solid fa-wand-magic-sparkles mr-2"></i> Rekomendasi Terpilih
                        </h3>

                        <div class="max-w-4xl mx-auto bg-white border border-gray-100 rounded-[3rem] shadow-2xl overflow-hidden group">
                            <div class="flex flex-col md:flex-row">
                                <div class="md:w-1/2 relative h-80 overflow-hidden">
                                    <img src="{{ asset('img/' . ($tempat_acak->foto ?? 'default.jpg')) }}" 
                                        class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700">
                                    <div class="absolute top-6 left-6 bg-white/90 backdrop-blur px-4 py-2 rounded-2xl font-black shadow-xl text-indigo-600">
                                        <i class="fa-solid fa-star text-yellow-400"></i> {{ $tempat_acak->ratingRataRata }}
                                    </div>
                                </div>

                                <div class="md:w-1/2 p-10 flex flex-col justify-center">
                                    <h4 class="text-4xl font-black text-gray-900 mb-2 leading-tight">{{ $tempat_acak->namaTempat }}</h4>
                                    <p class="text-gray-400 mb-8 flex items-center font-medium uppercase tracking-wider text-xs">
                                        <i class="fa-solid fa-location-dot mr-2 text-indigo-500"></i> {{ $tempat_acak->lokasi }}
                                    </p>

                                    <div class="grid grid-cols-2 gap-4">
                                        <a href="{{ route('tempat.show', $tempat_acak->tempatID) }}" 
                                        class="bg-indigo-600 text-white text-center py-4 rounded-2xl font-black text-[10px] uppercase tracking-widest hover:bg-indigo-700 transition shadow-lg">
                                            Detail Lengkap
                                        </a>
                                        <form action="{{ route('bookmark.store') }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="tempatID" value="{{ $tempat_acak->tempatID }}">
                                            <button class="w-full bg-white text-green-600 border-2 border-green-500 py-4 rounded-2xl font-black text-[10px] uppercase tracking-widest hover:bg-green-50 transition">
                                                <i class="fa-solid fa-bookmark mr-2"></i> Simpan
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                <div class="mb-8 flex justify-between items-end px-2">
                    <div>
                        <h3 class="text-3xl font-black text-gray-900 tracking-tight flex items-center gap-3">
                            @if(request('search') || request('aktivitas') || request('tipe') || request('kapasitas'))
                                <i class="fa-solid fa-magnifying-glass text-indigo-600"></i>
                                <span>Hasil Pencarian</span>
                            @else
                                <i class="fa-solid fa-house-chimney text-indigo-600"></i>
                                <span>Jelajah Tempat</span>
                            @endif
                        </h3>
                    </div>
                    <span class="text-xs font-bold bg-gray-100 px-4 py-2 rounded-full text-gray-500 uppercase">{{ $tempats->count() }} Pilihan</span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                    @forelse($tempats as $t)
                        <div class="bg-white border border-gray-100 rounded-3xl shadow-sm overflow-hidden hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 flex flex-col h-full group">
                            <a href="{{ route('tempat.show', $t->tempatID) }}" class="relative h-44 overflow-hidden block">
                                <img src="{{ asset('img/' . ($t->foto ?? 'default.jpg')) }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                                <div class="absolute top-3 right-3 bg-white/90 backdrop-blur px-2 py-1 rounded-xl text-[10px] font-black text-yellow-600 shadow-sm border border-yellow-100 flex items-center gap-1">
                                    <i class="fa-solid fa-star text-[10px]"></i>
                                    <span>{{ $t->ratingRataRata }}</span>
                                </div>
                            </a>

                            <div class="p-5 flex-1 flex flex-col">
                                <h4 class="font-bold text-lg text-gray-900 leading-tight mb-1">{{ $t->namaTempat }}</h4>
                                <p class="text-[10px] text-gray-400 mb-4 flex items-center font-medium uppercase tracking-wider">
                                    <i class="fa-solid fa-location-dot mr-2 text-indigo-500"></i>
                                    <span>{{ Str::limit($t->lokasi, 25) }}</span>
                                </p>

                                <div class="mb-4 space-y-2">
                                    <div class="flex items-center gap-2 text-[11px] font-bold text-gray-400">
                                        <i class="fa-solid fa-users text-indigo-400 w-4"></i>
                                        <span>Kapasitas: {{ $t->kapasitas }} Orang</span>
                                    </div>
                                    <div class="flex flex-wrap gap-1.5 mt-2">
                                        <span class="px-2 py-1 bg-indigo-50 text-indigo-600 text-[9px] font-black uppercase rounded-lg border border-indigo-100">{{ $t->aktivitas }}</span>
                                        <span class="px-2 py-1 bg-green-50 text-green-600 text-[9px] font-black uppercase rounded-lg border border-green-100">{{ $t->tipe }}</span>
                                    </div>
                                </div>
                                
                                <div class="mt-auto space-y-2">
                                    <div class="flex gap-2">
                                        <a href="{{ $t->linkGmaps }}" target="_blank" class="flex-1 text-center py-2 bg-blue-50 text-blue-600 text-[10px] font-black rounded-xl border border-blue-100 uppercase tracking-tighter">MAPS</a>
                                        <form action="{{ route('bookmark.store') }}" method="POST" class="flex-1">
                                            @csrf
                                            <input type="hidden" name="tempatID" value="{{ $t->tempatID }}">
                                            <button class="w-full py-2 bg-green-50 text-green-600 text-[10px] font-black rounded-xl border border-green-100 uppercase tracking-tighter">SIMPAN</button>
                                        </form>
                                    </div>
                                    <a href="{{ route('tempat.show', $t->tempatID) }}" class="block text-center py-2 bg-indigo-50 text-indigo-700 text-[10px] font-black rounded-xl uppercase">Detail Lengkap</a>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-full text-center py-32 bg-gray-50 rounded-[3rem] border-4 border-dashed border-gray-100 flex flex-col items-center justify-center">
                            <div class="relative mb-6">
                                <i class="fa-solid fa-magnifying-glass text-7xl text-gray-200"></i>
                                <i class="fa-solid fa-circle-exclamation absolute -bottom-2 -right-2 text-3xl text-indigo-400 bg-gray-50 rounded-full p-1"></i>
                            </div>
                            
                            <h3 class="text-xl font-black text-gray-400 uppercase tracking-widest mb-2">
                                Yah, Pencarian Nihil...
                            </h3>
                            <p class="text-gray-400 font-medium italic text-sm max-w-xs mx-auto">
                                Sepertinya tempat dengan kriteria tersebut belum masuk radar kami. Coba ganti filter atau kata kuncinya?
                            </p>
                            
                            <a href="{{ route('dashboard') }}" class="mt-8 text-indigo-600 font-black text-xs uppercase tracking-[0.2em] hover:underline transition">
                                <i class="fa-solid fa-arrow-left mr-2"></i> Lihat Semua Tempat
                            </a>
                        </div>
                    @endforelse
                </div>

            </div>
        </div>
    </div>
</x-app-layout>