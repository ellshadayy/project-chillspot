<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-black text-2xl text-blue-600 leading-tight">Edit Data: {{ $tempat->namaTempat }}</h2>
            <span class="text-xs font-mono text-gray-400">ID: #{{ $tempat->tempatID }}</span>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-8 rounded-[2.5rem] shadow-2xl border-4 border-blue-50">
                
                <form action="{{ route('admin.tempat.update', $tempat->tempatID) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    @method('PUT')
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Nama Tempat</label>
                            <input type="text" name="namaTempat" value="{{ $tempat->namaTempat }}" required class="w-full border-gray-200 rounded-2xl focus:ring-4 focus:ring-blue-100 transition">
                        </div>

                        <div>
                            <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Pilihan Aktivitas</label>
                            <select name="aktivitas" required class="w-full border-gray-200 rounded-2xl focus:ring-4 focus:ring-blue-100 transition">
                                <option value="Kerja / Nugas" {{ $tempat->aktivitas == 'Kerja / Nugas' ? 'selected' : '' }}>Kerja / Nugas</option>
                                <option value="Nongkrong" {{ $tempat->aktivitas == 'Nongkrong' ? 'selected' : '' }}>Nongkrong</option>
                                <option value="Meeting" {{ $tempat->aktivitas == 'Meeting' ? 'selected' : '' }}>Meeting</option>
                                <option value="Me Time" {{ $tempat->aktivitas == 'Me Time' ? 'selected' : '' }}>Me Time</option>
                                <option value="Keluarga" {{ $tempat->aktivitas == 'Keluarga' ? 'selected' : '' }}>Keluarga</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Tipe Area</label>
                            <select name="tipe" required class="w-full border-gray-200 rounded-2xl focus:ring-4 focus:ring-blue-100 transition">
                                <option value="Indoor" {{ $tempat->tipe == 'Indoor' ? 'selected' : '' }}>Indoor</option>
                                <option value="Outdoor" {{ $tempat->tipe == 'Outdoor' ? 'selected' : '' }}>Outdoor</option>
                                <option value="Keduanya" {{ $tempat->tipe == 'Keduanya' ? 'selected' : '' }}>Keduanya</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Alamat Lengkap</label>
                            <input type="text" name="lokasi" value="{{ $tempat->lokasi }}" required class="w-full border-gray-200 rounded-2xl focus:ring-4 focus:ring-blue-100 transition">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Kapasitas (Orang)</label>
                            <input type="number" name="kapasitas" value="{{ $tempat->kapasitas }}" required class="w-full border-gray-200 rounded-2xl focus:ring-4 focus:ring-blue-100 transition">
                        </div>

                        <div>
                            <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Link Google Maps</label>
                            <input type="url" name="linkGmaps" value="{{ $tempat->linkGmaps }}" class="w-full border-gray-200 rounded-2xl focus:ring-4 focus:ring-blue-100 transition">
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Deskripsi Tempat</label>
                        <textarea name="deskripsi" rows="4" required class="w-full border-gray-200 rounded-2xl focus:ring-4 focus:ring-blue-100 transition">{{ $tempat->deskripsi }}</textarea>
                    </div>

                    <div class="p-6 bg-blue-50 rounded-3xl border-2 border-dashed border-blue-200">
                        <label class="block text-xs font-black text-blue-400 uppercase tracking-widest mb-2">Ganti Foto Cover (Kosongkan jika tidak ingin ganti)</label>
                        
                        @if($tempat->foto)
                            <div class="mb-4">
                                <p class="text-[10px] text-gray-400 mb-2 uppercase font-bold italic text-center">Foto Saat Ini:</p>
                                <img src="{{ asset('img/' . $tempat->foto) }}" class="h-32 mx-auto rounded-xl shadow-md border-2 border-white">
                            </div>
                        @endif

                        <input type="file" name="foto" accept="image/*" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-black file:bg-blue-600 file:text-white hover:file:bg-blue-700 transition">
                    </div>

                    <div class="flex gap-4 pt-4">
                        <button type="submit" class="flex-1 bg-blue-600 text-white font-black py-4 rounded-2xl shadow-xl hover:bg-blue-800 transition transform active:scale-95">
                            UPDATE DATA TEMPAT
                        </button>
                        <a href="{{ route('admin.dashboard') }}" class="px-8 py-4 bg-gray-100 text-gray-500 font-black rounded-2xl hover:bg-gray-200 transition">
                            BATAL
                        </a>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>