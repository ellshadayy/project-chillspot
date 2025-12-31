<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 py-2">
            <div>
                <h2 class="text-3xl font-black text-gray-900 leading-tight">
                    <span class="text-indigo-600">Koleksi</span> Saya 
                </h2>
                <p class="text-sm text-gray-500 font-bold mt-1 uppercase tracking-wider">
                   Jejak dan rencana tempatmu
                </p>
            </div>
            <div class="bg-indigo-50 border border-indigo-100 px-6 py-3 rounded-2xl flex items-center gap-3">
                <span class="text-xs font-black text-indigo-600 uppercase">{{ $bookmarks->count() }} TEMPAT TERSIMPAN</span>
            </div>
        </div>
    </x-slot>

    <div class="py-12 bg-gray-50">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if($bookmarks->isEmpty())
                <div class="text-center py-32 bg-white rounded-[3rem] border-4 border-dashed border-gray-100 shadow-sm">
                    <div class="relative mb-6 inline-block">
                        <i class="fa-solid fa-bookmark text-7xl text-gray-100"></i>
                        <i class="fa-solid fa-circle-question absolute -bottom-2 -right-2 text-3xl text-indigo-300 bg-white rounded-full p-1"></i>
                    </div>
                    <h3 class="text-xl font-black text-gray-400 uppercase tracking-widest mb-2">Belum ada Koleksi</h3>
                    <p class="text-gray-400 font-medium italic text-sm mb-8">Mulailah menjelajah dan simpan tempat yang kamu sukai!</p>
                    <a href="{{ route('dashboard') }}" class="bg-indigo-600 text-white font-black px-10 py-4 rounded-2xl hover:bg-indigo-700 transition shadow-lg uppercase text-xs tracking-widest">
                        Cari Tempat Sekarang
                    </a>
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
                    @foreach($bookmarks as $b)
                        @php $t = $b->tempat; @endphp <div class="bg-white border border-gray-100 rounded-[2.5rem] shadow-sm overflow-hidden hover:shadow-2xl hover:-translate-y-2 transition-all duration-500 flex flex-col h-full group">
                            
                            <div class="relative h-52 overflow-hidden">
                                <img src="{{ asset('img/' . ($t->foto ?? 'default.jpg')) }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                                <div class="absolute top-4 right-4 bg-white/90 backdrop-blur-md px-3 py-1.5 rounded-xl text-[10px] font-black text-yellow-600 shadow-sm border border-yellow-100 flex items-center gap-1">
                                    <i class="fa-solid fa-star"></i> {{ $t->ratingRataRata }}
                                </div>
                            </div>

                            <div class="p-6 flex-1 flex flex-col">
                                <h4 class="font-black text-xl text-gray-900 leading-tight mb-2">{{ $t->namaTempat }}</h4>
                                <p class="text-[11px] text-gray-400 mb-4 flex items-center font-bold uppercase tracking-wider">
                                    <i class="fa-solid fa-location-dot mr-2 text-indigo-500"></i> {{ Str::limit($t->lokasi, 30) }}
                                </p>

                                <div class="mb-6 space-y-2">
                                    <div class="flex items-center gap-2 text-[11px] font-bold text-gray-500">
                                        <i class="fa-solid fa-users text-indigo-400 w-4"></i>
                                        <span>Hingga {{ $t->kapasitas }} Orang</span>
                                    </div>
                                    <div class="flex flex-wrap gap-2">
                                        <span class="px-3 py-1 bg-indigo-50 text-indigo-600 text-[9px] font-black uppercase rounded-lg">{{ $t->aktivitas }}</span>
                                        <span class="px-3 py-1 bg-green-50 text-green-600 text-[9px] font-black uppercase rounded-lg">{{ $t->tipe }}</span>
                                    </div>
                                </div>

                                <div class="mt-auto space-y-3">
                                    <a href="{{ route('tempat.show', $t->tempatID) }}" class="block text-center py-3 bg-indigo-600 text-white text-[10px] font-black rounded-xl hover:bg-indigo-700 transition-all uppercase tracking-widest shadow-md">
                                        Lihat Detail Lengkap
                                    </a>

                                    <div class="flex gap-2">
                                        <a href="{{ $t->linkGmaps }}" target="_blank" class="flex-1 text-center py-2.5 bg-gray-50 text-gray-600 text-[10px] font-black rounded-xl border border-gray-100 hover:bg-gray-100 transition-all uppercase">
                                            <i class="fa-solid fa-map mr-1"></i> Maps
                                        </a>
                                        
                                       <form action="{{ route('bookmarks.destroy', $b->getKey()) }}" method="POST" class="flex-1">
                                            @csrf
                                            @method('DELETE')
                                            <button onclick="return confirm('Hapus dari simpanan?')" 
                                                    class="w-full py-2.5 bg-red-50 text-red-600 text-[10px] font-black rounded-xl border border-red-100 hover:bg-red-600 hover:text-white transition-all uppercase">
                                                <i class="fa-solid fa-trash mr-1"></i> Hapus
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

        </div>
    </div>
</x-app-layout>