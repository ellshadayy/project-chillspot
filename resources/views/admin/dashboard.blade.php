<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-black text-2xl text-red-600 leading-tight">📊 Admin Analytics Center</h2>
            <span class="bg-red-100 text-red-700 px-4 py-1 rounded-full text-xs font-bold uppercase">Administrator Mode</span>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                <div class="bg-white p-6 rounded-3xl shadow-sm border-l-4 border-indigo-500">
                    <p class="text-xs font-bold text-gray-400 uppercase">Total Cafe</p>
                    <p class="text-3xl font-black text-gray-900">{{ $stats['total_tempat'] }}</p>
                </div>
                <div class="bg-white p-6 rounded-3xl shadow-sm border-l-4 border-green-500">
                    <p class="text-xs font-bold text-gray-400 uppercase">Total Ulasan</p>
                    <p class="text-3xl font-black text-gray-900">{{ $stats['total_ulasan'] }}</p>
                </div>
                <div class="bg-white p-6 rounded-3xl shadow-sm border-l-4 border-yellow-500">
                    <p class="text-xs font-bold text-gray-400 uppercase">Rating Global</p>
                    <p class="text-3xl font-black text-gray-900">⭐ {{ $stats['rating_global'] }}</p>
                </div>
                <div class="bg-white p-6 rounded-3xl shadow-sm border-l-4 border-red-500">
                    <p class="text-xs font-bold text-gray-400 uppercase">Aktif User</p>
                    <p class="text-3xl font-black text-gray-900">{{ $stats['total_user'] }}</p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <div class="lg:col-span-2 bg-white p-8 rounded-3xl shadow-xl">
                    <h3 class="text-lg font-bold mb-6 flex items-center gap-2">
                        <span>🛡️</span> Moderasi Ulasan Terbaru
                    </h3>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead class="text-gray-400 text-[10px] uppercase font-bold border-b">
                                <tr>
                                    <th class="pb-4">User</th>
                                    <th class="pb-4">Komentar</th>
                                    <th class="pb-4 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y">
                                @foreach($allUlasan->take(10) as $u)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="py-4">
                                        <p class="font-bold text-sm">{{ $u->user->name }}</p>
                                        <p class="text-[10px] text-indigo-500">{{ $u->tempat->namaTempat }}</p>
                                    </td>
                                    <td class="py-4 text-xs text-gray-600 italic">"{{ Str::limit($u->komentar, 50) }}"</td>
                                    <td class="py-4 text-center">
                                        <form action="{{ route('admin.ulasan.destroy', $u->ulasanID) }}" method="POST">
                                            @csrf @method('DELETE')
                                            <button class="text-red-500 hover:text-red-700 font-bold text-[10px] border border-red-200 px-2 py-1 rounded-md transition">HAPUS</button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="bg-white p-8 rounded-3xl shadow-xl border border-indigo-50">
                    <h3 class="text-lg font-bold mb-6 flex items-center gap-2">
                        <span>🔥</span> Paling Populer
                    </h3>
                    <div class="space-y-6">
                        @foreach($populer as $p)
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="font-bold text-gray-900 text-sm">{{ $p->namaTempat }}</p>
                                <p class="text-[10px] text-gray-400">{{ $p->ulasans_count }} Ulasan masuk</p>
                            </div>
                            <div class="text-yellow-500 font-bold text-xs">⭐ {{ $p->ratingRataRata }}</div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="bg-white p-8 rounded-3xl shadow-xl">
                <div class="flex flex-col md:flex-row justify-between items-center mb-8 gap-4">
                    <h3 class="text-xl font-black text-gray-900">Manajemen Data Tempat</h3>
                    <a href="{{ route('admin.tempat.create') }}" class="bg-indigo-600 text-white px-6 py-2 rounded-2xl font-bold shadow-lg hover:bg-indigo-800 transition transform active:scale-95">
                        + Tambah Tempat Baru
                    </a>
                </div>

                @if(session('success'))
                    <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-2xl text-sm font-bold">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="text-gray-400 text-[10px] uppercase font-bold border-b tracking-widest">
                                <th class="p-4">Nama Tempat</th>
                                <th class="p-4">Lokasi</th>
                                <th class="p-4">Suasana</th>
                                <th class="p-4 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y">
                            @foreach(\App\Models\Tempat::all() as $t)
                            <tr class="hover:bg-gray-50 transition duration-200">
                                <td class="p-4">
                                    <div class="font-bold text-gray-900">{{ $t->namaTempat }}</div>
                                    <div class="text-[10px] text-gray-400 font-mono">ID: #{{ $t->tempatID }}</div>
                                </td>
                                <td class="p-4 text-sm text-gray-600 italic">{{ Str::limit($t->lokasi, 40) }}</td>
                                <td class="p-4 text-center">
                                    <span class="px-3 py-1 bg-indigo-50 text-indigo-600 rounded-full text-[10px] font-black uppercase">
                                        {{ $t->suasana }}
                                    </span>
                                </td>
                                <td class="p-4">
                                    <div class="flex justify-center gap-2">
                                        <a href="{{ route('admin.tempat.edit', $t->tempatID) }}" class="text-blue-500 font-bold text-[10px] border border-blue-200 px-3 py-1 rounded-xl hover:bg-blue-600 hover:text-white transition">
                                            EDIT
                                        </a>
                                        <form action="{{ route('admin.tempat.destroy', $t->tempatID) }}" method="POST" onsubmit="return confirm('Hapus tempat ini? Semua ulasan di dalamnya akan ikut hilang.')">
                                            @csrf @method('DELETE')
                                            <button class="text-red-500 font-bold text-[10px] border border-red-200 px-3 py-1 rounded-xl hover:bg-red-600 hover:text-white transition uppercase">
                                                HAPUS
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>