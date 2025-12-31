<x-app-layout>
    <x-slot name="header">
        <h2 class="font-black text-2xl text-indigo-600 leading-tight">➕ Tambah Tempat Baru</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-8 rounded-[2.5rem] shadow-2xl border-4 border-indigo-50">
                <form action="{{ route('admin.tempat.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Nama Tempat</label>
                            <input type="text" name="namaTempat" required class="w-full border-gray-200 rounded-2xl focus:ring-4 focus:ring-indigo-100 transition" placeholder="Kopi Nako">
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Pilihan Aktivitas</label>
                            <select name="aktivitas" required class="w-full border-gray-200 rounded-2xl focus:ring-4 focus:ring-indigo-100 transition">
                                <option value="Kerja / Nugas">Kerja / Nugas</option>
                                <option value="Nongkrong">Nongkrong</option>
                                <option value="Meeting">Meeting</option>
                                <option value="Me Time">Me Time</option>
                                <option value="Keluarga">Keluarga</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Tipe Area</label>
                            <select name="tipe" required class="w-full border-gray-200 rounded-2xl focus:ring-4 focus:ring-indigo-100 transition">
                                <option value="Indoor"> Indoor</option>
                                <option value="Outdoor"> Outdoor</option>
                                <option value="Keduanya"> Keduanya</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Alamat Lengkap</label>
                        <input type="text" name="lokasi" required class="w-full border-gray-200 rounded-2xl focus:ring-4 focus:ring-indigo-100 transition" placeholder="Jl. Raya No. 123">
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Kapasitas (Orang)</label>
                            <input type="number" name="kapasitas" required class="w-full border-gray-200 rounded-2xl focus:ring-4 focus:ring-indigo-100 transition" placeholder="25">
                        </div>
                        <div>
                            <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Link Google Maps</label>
                            <input type="url" name="linkGmaps" class="w-full border-gray-200 rounded-2xl focus:ring-4 focus:ring-indigo-100 transition" placeholder="https://maps.google.com/...">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Deskripsi</label>
                        <textarea name="deskripsi" rows="4" required class="w-full border-gray-200 rounded-2xl focus:ring-4 focus:ring-indigo-100 transition"></textarea>
                    </div>

                    <div class="p-6 bg-indigo-50 rounded-3xl border-2 border-dashed border-indigo-200">
                        <label class="block text-xs font-black text-indigo-400 uppercase tracking-widest mb-2">Foto Cover</label>
                        <input type="file" name="foto" accept="image/*" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:bg-indigo-600 file:text-white">
                    </div>

                    <div class="flex gap-4 pt-4">
                        <button type="submit" class="flex-1 bg-indigo-600 text-white font-black py-4 rounded-2xl shadow-xl hover:bg-indigo-800 transition transform active:scale-95">SIMPAN DATA</button>
                        <a href="{{ route('admin.dashboard') }}" class="px-8 py-4 bg-gray-100 text-gray-500 font-black rounded-2xl">BATAL</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>