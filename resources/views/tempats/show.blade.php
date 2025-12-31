<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-4">
            <a href="{{ route('dashboard') }}" class="text-gray-400 hover:text-indigo-600 transition">
                <i class="fa-solid fa-arrow-left text-xl"></i>
            </a>
            <h2 class="font-black text-2xl text-gray-800 leading-tight">
                Detail <span class="text-indigo-600">Spot</span>
            </h2>
        </div>
    </x-slot>

    <div class="py-12 bg-gray-50">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-2xl rounded-[2.5rem] border border-gray-100 mb-8">
                <div class="h-96 w-full relative">
                    <img src="{{ asset('img/' . ($tempat->foto ?? 'default.jpg')) }}" class="w-full h-full object-cover">
                    <div class="absolute bottom-6 right-6 bg-white/95 backdrop-blur px-5 py-3 rounded-2xl shadow-xl flex items-center gap-2 border border-gray-100">
                        <i class="fa-solid fa-star text-yellow-400 text-xl"></i>
                        <span class="text-3xl font-black text-gray-800">{{ $tempat->ratingRataRata }}</span>
                        <span class="text-xs font-bold text-gray-400">/ 5.0</span>
                    </div>
                </div>

                <div class="p-10">
                    <div class="flex flex-col md:flex-row justify-between items-start gap-6">
                        <div class="flex-1">
                            <h3 class="text-5xl font-black text-gray-900 leading-tight mb-3">{{ $tempat->namaTempat }}</h3>
                            <p class="text-gray-500 flex items-center font-medium italic">
                                <i class="fa-solid fa-location-dot mr-2 text-indigo-500"></i>
                                {{ $tempat->lokasi }}
                            </p>
                        </div>
                        
                        <form action="{{ route('bookmark.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="tempatID" value="{{ $tempat->tempatID }}">
                            <button type="submit" class="flex items-center gap-2 bg-green-50 text-green-700 border-2 border-green-200 px-8 py-4 rounded-2xl font-black hover:bg-green-600 hover:text-white transition-all shadow-lg active:scale-95">
                                <i class="fa-solid fa-bookmark"></i> Simpan
                            </button>
                        </form>
                    </div>

                    <div class="mt-10 grid grid-cols-2 md:grid-cols-4 gap-4">
                        <div class="bg-indigo-50 p-5 rounded-2xl border border-indigo-100">
                            <p class="text-[10px] text-indigo-500 uppercase font-black tracking-widest mb-1">Aktivitas</p>
                            <p class="text-base font-bold text-indigo-900 flex items-center gap-2">
                                <i class="fa-solid fa-star-of-life text-xs"></i> {{ $tempat->aktivitas }}
                            </p>
                        </div>
                        <div class="bg-orange-50 p-5 rounded-2xl border border-orange-100">
                            <p class="text-[10px] text-orange-500 uppercase font-black tracking-widest mb-1">Kapasitas</p>
                            <p class="text-base font-bold text-orange-900 flex items-center gap-2">
                                <i class="fa-solid fa-users text-xs"></i> {{ $tempat->kapasitas }} Orang
                            </p>
                        </div>
                        <div class="bg-green-50 p-5 rounded-2xl border border-green-100">
                            <p class="text-[10px] text-green-500 uppercase font-black tracking-widest mb-1">Area</p>
                            <p class="text-base font-bold text-green-900 flex items-center gap-2">
                                <i class="fa-solid fa-house-laptop text-xs"></i> {{ $tempat->tipe }}
                            </p>
                        </div>
                        <div class="bg-blue-50 p-5 rounded-2xl border border-blue-100">
                            <a href="{{ $tempat->linkGmaps }}" target="_blank" class="group">
                                <p class="text-[10px] text-blue-500 uppercase font-black tracking-widest mb-1">Google Maps</p>
                                <p class="text-base font-bold text-blue-900 group-hover:underline flex items-center gap-1">
                                    Lokasi <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
                                </p>
                            </a>
                        </div>
                    </div>

                    <div class="mt-12">
                        <h4 class="text-xs font-black text-gray-400 uppercase tracking-[0.3em] mb-4">Tentang Tempat</h4>
                        <p class="text-gray-600 text-lg leading-relaxed font-medium">{{ $tempat->deskripsi }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-indigo-900 rounded-[2.5rem] p-10 mb-8 text-white shadow-2xl relative overflow-hidden">
                <div class="relative z-10">
                    <h4 class="text-3xl font-black mb-2">Pernah ke sini?</h4>
                    <p class="text-indigo-200 mb-8 italic text-sm">Bagikan pengalamanmu untuk membantu pengunjung lain.</p>

                    <form action="{{ route('ulasan.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="tempatID" value="{{ $tempat->tempatID }}">
                        
                        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                            <div class="md:col-span-1">
                                <label class="block text-[10px] font-black mb-3 uppercase tracking-widest text-indigo-300">Rating</label>
                                <select name="rating" class="w-full bg-white text-gray-900 border-0 rounded-2xl focus:ring-4 focus:ring-yellow-400 py-4 font-bold">
                                    <option value="5">⭐⭐⭐⭐⭐ (5)</option>
                                    <option value="4">⭐⭐⭐⭐ (4)</option>
                                    <option value="3">⭐⭐⭐ (3)</option>
                                    <option value="2">⭐⭐ (2)</option>
                                    <option value="1">⭐ (1)</option>
                                </select>
                            </div>
                            <div class="md:col-span-3 flex flex-col md:flex-row gap-4 items-end">
                                <div class="w-full">
                                    <label class="block text-[10px] font-black mb-3 uppercase tracking-widest text-indigo-300">Ceritakan Pengalamanmu</label>
                                    <input type="text" name="komentar" placeholder="Contoh: Kopinya enak, tapi WiFi agak lemot..." 
                                           class="w-full bg-white text-gray-900 border-0 rounded-2xl focus:ring-4 focus:ring-yellow-400 py-4 px-6 font-medium">
                                </div>
                                <button type="submit" class="w-full md:w-auto bg-yellow-400 hover:bg-yellow-500 text-indigo-950 font-black px-10 py-4 rounded-2xl transition-all active:scale-95 shadow-xl uppercase tracking-tighter">
                                    KIRIM
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
                <i class="fa-solid fa-quote-right absolute -bottom-10 -right-10 text-[15rem] text-white/5"></i>
            </div>

            <div class="bg-white rounded-[2.5rem] shadow-xl p-10 border border-gray-100">
                <div class="flex items-center justify-between mb-10 border-b border-gray-100 pb-6">
                    <h4 class="text-2xl font-black text-gray-900 uppercase tracking-tighter">Ulasan Komunitas</h4>
                    <span class="bg-gray-100 text-gray-500 px-4 py-1 rounded-full text-xs font-bold">{{ $tempat->ulasans->count() }} Review</span>
                </div>
                
                <div class="space-y-6">
                    @forelse($tempat->ulasans->sortByDesc('created_at') as $u)
                        <div class="group p-8 bg-gray-50 rounded-[2rem] hover:bg-indigo-50 transition-all duration-300 border border-transparent hover:border-indigo-100">
                            <div class="flex justify-between items-start">
                                <div class="flex items-center gap-4">
                                    <div class="h-12 w-12 bg-indigo-600 rounded-2xl flex items-center justify-center text-white font-black shadow-lg shadow-indigo-200">
                                        {{ substr($u->user->name, 0, 1) }}
                                    </div>
                                    <div>
                                        <p class="font-black text-gray-900 text-lg leading-none mb-1">{{ $u->user->name }}</p>
                                        <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest">
                                            <i class="fa-solid fa-clock mr-1"></i> {{ $u->created_at->diffForHumans() }}
                                        </p>
                                    </div>
                                </div>
                                <div class="bg-white px-4 py-2 rounded-xl shadow-sm border border-gray-100 flex items-center gap-2">
                                    <i class="fa-solid fa-star text-yellow-400"></i>
                                    <span class="font-black text-gray-800">{{ $u->rating }}</span>
                                </div>
                            </div>
                            <p class="mt-6 text-gray-600 italic leading-relaxed text-lg">"{{ $u->komentar ?? 'Hanya memberikan rating.' }}"</p>
                        </div>
                    @empty
                        <div class="text-center py-16">
                            <i class="fa-solid fa-comments text-5xl text-gray-200 mb-4 block"></i>
                            <p class="text-gray-400 font-bold italic tracking-wide">Belum ada ulasan. Jadilah yang pertama!</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>