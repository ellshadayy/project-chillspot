<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Tempat;

class TempatSeeder extends Seeder
{
    public function run(): void
    {
        Tempat::create([ 
            'namaTempat' => 'Diagram Coffee', 
            'lokasi' => 'Jl. Telekomunikasi No. 1, Dayeuhkolot, Bandung', 
            'aktivitas' => 'Nongkrong / Nugas', 
            'tipe' => 'Indoor / Outdoor', 
            'kapasitas' => 80, 
            'foto' => 'diagram_coffee.jpg', 
            'deskripsi' => 'Cafe 4 lantai populer di kalangan mahasiswa Telkom, suasana cozy dengan banyak spot kerja.', 
            'linkGmaps' => 'https://maps.app.goo.gl/vM2hyRBsqyn6Pt4N8', ]);

        Tempat::create([ 
            'namaTempat' => 'Tel-U Coffee', 
            'lokasi' => 'Dekat Kantin GKU, Telkom University, Bandung', 
            'aktivitas' => 'Kerja / Meeting / Nongkrong', 
            'tipe' => 'Indoor', 
            'kapasitas' => 60, 'foto' => 'telu_coffee.jpg', 
            'deskripsi' => 'Cafe kampus dengan interior modern, nyaman untuk tugas maupun kumpul bersama teman.', 
            'linkGmaps' => 'https://maps.app.goo.gl/Eits2d9oXazEebhH8', ]);

        Tempat::create([ 
            'namaTempat' => 'Bandung Techno Park', 
            'lokasi' => 'Jl. Telekomunikasi, Terusan Buah Batu, Bandung', 
            'aktivitas' => 'Kerja / Nugas / Me time', 
            'tipe' => 'Outdoor', 'kapasitas' => 200, 
            'foto' => 'bandung_techno_park.jpg', 
            'deskripsi' => 'Area taman teknologi dengan ruang terbuka hijau, cocok untuk bersantai atau sekadar refreshing.', 
            'linkGmaps' => 'https://maps.app.goo.gl/qwerty987654', ]);
        
         Tempat::create([ 
            'namaTempat' => 'Taman Ceria Sektor 6 sub 9 Baleendah', 
            'lokasi' => 'Jl. Terusan Bojongsoang No.173b, Baleendah, Kabupaten Bandung, Jawa Barat 40288', 
            'aktivitas' => 'keluarga, me time', 
            'tipe' => 'Outdoor', 
            'kapasitas' => 150, 
            'foto' => 'taman_ceria.jpeg', 
            'deskripsi' => 'Taman komunitas dengan suasana ceria, cocok untuk keluarga dan aktivitas santai.', 
            'linkGmaps' => 'hhttps://share.google/FzFQ2pjkoqs53wImN', ]);

        Tempat::create([ 
            'namaTempat' => 'Taman Telkom', 
            'lokasi' => 'Jl. Japati No.1, Sadang Serang, Coblong, Bandung City, West Java 40133', 
            'aktivitas' => 'keluarga', 
            'tipe' => 'Outdoor', 
            'kapasitas' => 200, 
            'foto' => 'taman_telkom.jpg', 
            'deskripsi' => 'Taman populer dengan area hijau luas, cocok untuk keluarga dan rekreasi.', 
            'linkGmaps' => 'https://share.google/JcaPB6zZ9hdZTsUjn', ]);

        Tempat::create([ 
            'namaTempat' => 'Taman Air Citarum Harum', 
            'lokasi' => 'Jl. Terusan Bojongsoang, Baleendah, Kabupaten Bandung, Jawa Barat 40375', 
            'aktivitas' => 'me time', 
            'tipe' => 'Outdoor', 
            'kapasitas' => 180, 
            'foto' => 'taman_citarum.jpg', 
            'deskripsi' => 'Taman dengan nuansa air dan lingkungan hijau, cocok untuk relaksasi pribadi.', 
            'linkGmaps' => 'https://share.google/j4lqo1FWDrcpxSgBB', ]);

        Tempat::create([
            'namaTempat' => 'Taman Siduru',
            'lokasi' => 'Jl. Kinagara Regency, Lengkong, Bojongsoang, Kabupaten Bandung, Jawa Barat 40287',
            'aktivitas' => 'nongkrong',
            'tipe' => 'Outdoor',
            'kapasitas' => 120,
            'foto' => 'taman_siduru.jpg',
            'deskripsi' => 'Taman komunitas dengan nuansa lokal, sering jadi tempat nongkrong santai.',
            'linkGmaps' => 'https://www.google.com/maps/search/?api=1&query=Taman+Siduru+Bojongsoang' ]);

        Tempat::create([
            'namaTempat' => 'Taman Melati',
            'lokasi' => 'Blok E2 No.12, Bojongsoang, Bandung Regency, West Java 40288',
            'aktivitas' => 'keluarga',
            'tipe' => 'Outdoor',
            'kapasitas' => 100,
            'foto' => 'taman_melati.jpg',
            'deskripsi' => 'Taman kecil dengan suasana asri, cocok untuk keluarga dan anak-anak.',
            'linkGmaps' => 'https://www.google.com/maps/search/?api=1&query=Blok+E2+No.12+Bojongsoang+Bandung'
        ]);

        Tempat::create([
            'namaTempat' => 'Taman Superhero',
            'lokasi' => 'Jl. Anggrek No.51-61, Cihapit, Bandung Wetan, Kota Bandung, Jawa Barat 40114',
            'aktivitas' => 'keluarga',
            'tipe' => 'Outdoor',
            'kapasitas' => 500,
            'foto' => 'taman_superhero.jpg',
            'deskripsi' => 'Taman kota dengan patung pahlawan super dan area bermain anak, cocok untuk keluarga.',
            'linkGmaps' => 'https://www.google.com/maps/place/Taman+Superhero+Bandung'
        ]);

        Tempat::create([
            'namaTempat' => 'Taman Film',
            'lokasi' => 'Jl. Layang Pasupati, Tamansari, Bandung Wetan, Kota Bandung, Jawa Barat 40116',
            'aktivitas' => 'nongkrong',
            'tipe' => 'Outdoor',
            'kapasitas' => 400,
            'foto' => 'taman_film.png',
            'deskripsi' => 'Taman kreatif dengan bioskop outdoor, cocok untuk nongkrong dan menikmati film bersama.',
            'linkGmaps' => 'https://www.google.com/maps/place/Taman+Film+Bandung'
        ]);

        Tempat::create([
            'namaTempat' => 'Kinokimi Backyard',
            'lokasi' => 'Jl. Buah Batu No.132, Cijagra, Lengkong, Kota Bandung, Jawa Barat',
            'aktivitas' => 'nongkrong, nugas/kerja, me time',
            'tipe' => 'indoor/outdoor',
            'kapasitas' => 90,
            'foto' => 'kinokimi_backyard.jpg',
            'deskripsi' => 'Cafe dengan area backyard yang luas dan nyaman, cocok untuk kerja santai dan nongkrong.',
            'linkGmaps' => 'https://www.google.com/maps/place/Kinokimi+Backyard'
        ]);

        Tempat::create([
            'namaTempat' => 'Kopi Sedjati',
            'lokasi' => 'Jl. Margacinta No.91, Margasari, Buahbatu, Kota Bandung, Jawa Barat',
            'aktivitas' => 'nongkrong, nugas/kerja, me time',
            'tipe' => 'indoor/outdoor',
            'kapasitas' => 80,
            'foto' => 'kopi_sedjati.jpg',
            'deskripsi' => 'Coffee shop populer dengan suasana tenang, cocok untuk nugas dan ngobrol santai.',
            'linkGmaps' => 'https://www.google.com/maps/place/Kopi+Sedjati'
        ]);

        Tempat::create([
            'namaTempat' => 'Kundu Kofi',
            'lokasi' => 'Jl. Logam No.5, Cijaura, Buahbatu, Kota Bandung, Jawa Barat',
            'aktivitas' => 'nongkrong, me time, keluarga',
            'tipe' => 'indoor/outdoor',
            'kapasitas' => 70,
            'foto' => 'kundu_kofi.jpg',
            'deskripsi' => 'Cafe nyaman dekat Margacinta Park, cocok untuk santai bersama teman atau keluarga.',
            'linkGmaps' => 'https://www.google.com/maps/place/Kundu+Kofi'
        ]);

        Tempat::create([
            'namaTempat' => 'Yumaju Coffee',
            'lokasi' => 'Jl. Buah Batu No.140, Cijagra, Lengkong, Kota Bandung, Jawa Barat',
            'aktivitas' => 'nongkrong, me time',
            'tipe' => 'indoor/outdoor',
            'kapasitas' => 60,
            'foto' => 'yumaju_coffee.jpg',
            'deskripsi' => 'Cafe aesthetic dengan ambience santai untuk ngobrol dan quality time.',
            'linkGmaps' => 'https://www.google.com/maps/place/Yumaju+Coffee'
        ]);

        Tempat::create([
            'namaTempat' => 'Fore Coffee Buah Batu',
            'lokasi' => 'Jl. Buah Batu No.183-185, Turangga, Kota Bandung, Jawa Barat',
            'aktivitas' => 'nugas/kerja, meeting, me time',
            'tipe' => 'indoor',
            'kapasitas' => 60,
            'foto' => 'fore_coffee_buah_batu.jpg',
            'deskripsi' => 'Cafe modern dengan colokan dan WiFi, cocok untuk kerja dan meeting kecil.',
            'linkGmaps' => 'https://www.google.com/maps/place/Fore+Coffee+Buah+Batu'
        ]);

        Tempat::create([
            'namaTempat' => 'TOMORO COFFEE Buah Batu',
            'lokasi' => 'Jl. Buah Batu No.282, Cijagra, Lengkong, Kota Bandung, Jawa Barat',
            'aktivitas' => 'nongkrong, me time',
            'tipe' => 'indoor',
            'kapasitas' => 50,
            'foto' => 'tomoro_coffee.jpg',
            'deskripsi' => 'Coffee shop minimalis untuk ngopi cepat atau santai sebentar.',
            'linkGmaps' => 'https://www.google.com/maps/place/TOMORO+COFFEE+Buah+Batu'
        ]);

        Tempat::create([
            'namaTempat' => 'Rock Star Music Cafe',
            'lokasi' => 'MTC Soekarno Hatta, Jl. Soekarno-Hatta No.25, Buahbatu, Kota Bandung',
            'aktivitas' => 'nongkrong, meeting, keluarga',
            'tipe' => 'indoor/outdoor',
            'kapasitas' => 150,
            'foto' => 'rock_star_music_cafe.jpg',
            'deskripsi' => 'Cafe besar dengan live music dan area luas, cocok untuk kumpul rame-rame.',
            'linkGmaps' => 'https://www.google.com/maps/place/Rock+Star+Music+Cafe+Bandung'
        ]);

        Tempat::create([
            'namaTempat' => 'Margacinta Park',
            'lokasi' => 'Jl. Margacinta No.98, Cijaura, Buahbatu, Kota Bandung, Jawa Barat',
            'aktivitas' => 'keluarga, me time, nongkrong',
            'tipe' => 'outdoor',
            'kapasitas' => 500,
            'foto' => 'margacinta_park.jpg',
            'deskripsi' => 'Taman keluarga dengan area luas, playground, dan ruang terbuka hijau.',
            'linkGmaps' => 'https://www.google.com/maps/place/Margacinta+Park'
        ]);

                Tempat::create([
            'namaTempat' => 'Kopi Toko Djawa',
            'lokasi' => 'Jl. Terusan Buah Batu No.65, Sukapura, Dayeuhkolot, Kabupaten Bandung',
            'aktivitas' => 'nongkrong, nugas/kerja, me time',
            'tipe' => 'indoor/outdoor',
            'kapasitas' => 80,
            'foto' => 'kopi_toko_djawa.jpg',
            'deskripsi' => 'Cafe klasik-modern dengan area outdoor luas, sering jadi tempat nugas mahasiswa Telkom.',
            'linkGmaps' => 'https://www.google.com/maps/place/Kopi+Toko+Djawa+Buah+Batu'
        ]);

        Tempat::create([
            'namaTempat' => 'Sejiwa Coffee Terusan Buah Batu',
            'lokasi' => 'Jl. Terusan Buah Batu No.45, Sukapura, Dayeuhkolot, Kabupaten Bandung',
            'aktivitas' => 'nongkrong, nugas/kerja, me time',
            'tipe' => 'indoor',
            'kapasitas' => 60,
            'foto' => 'sejiwa_coffee.jpg',
            'deskripsi' => 'Coffee shop nyaman dengan ambience tenang, cocok untuk kerja atau me time.',
            'linkGmaps' => 'https://www.google.com/maps/place/Sejiwa+Coffee+Buah+Batu'
        ]);

        Tempat::create([
            'namaTempat' => 'Jardin Coffee Terusan Buah Batu',
            'lokasi' => 'Jl. Terusan Buah Batu No.29, Sukapura, Dayeuhkolot, Kabupaten Bandung',
            'aktivitas' => 'nongkrong, me time',
            'tipe' => 'indoor/outdoor',
            'kapasitas' => 70,
            'foto' => 'jardin_coffee.jpg',
            'deskripsi' => 'Cafe aesthetic dengan area outdoor hijau, cocok untuk nongkrong santai.',
            'linkGmaps' => 'https://www.google.com/maps/place/Jardin+Coffee+Buah+Batu'
        ]);

        Tempat::create([
            'namaTempat' => 'Kopi Soe Terusan Buah Batu',
            'lokasi' => 'Jl. Terusan Buah Batu No.58, Sukapura, Dayeuhkolot, Kabupaten Bandung',
            'aktivitas' => 'nongkrong, me time',
            'tipe' => 'indoor',
            'kapasitas' => 50,
            'foto' => 'kopi_soe_buah_batu.jpg',
            'deskripsi' => 'Coffee shop modern favorit mahasiswa untuk nongkrong cepat.',
            'linkGmaps' => 'https://www.google.com/maps/place/Kopi+Soe+Buah+Batu'
        ]);

        Tempat::create([
            'namaTempat' => 'Janji Jiwa Terusan Buah Batu',
            'lokasi' => 'Jl. Terusan Buah Batu No.60, Sukapura, Dayeuhkolot, Kabupaten Bandung',
            'aktivitas' => 'nongkrong, me time',
            'tipe' => 'indoor',
            'kapasitas' => 50,
            'foto' => 'janji_jiwa_buah_batu.jpg',
            'deskripsi' => 'Tempat ngopi cepat dengan suasana casual, cocok untuk rehat singkat.',
            'linkGmaps' => 'https://www.google.com/maps/place/Kopi+Janji+Jiwa+Buah+Batu'
        ]);

        Tempat::create([
            'namaTempat' => 'Coffee Toffee Buah Batu',
            'lokasi' => 'Jl. Terusan Buah Batu No.5, Sukapura, Dayeuhkolot, Kabupaten Bandung',
            'aktivitas' => 'meeting, nugas/kerja, nongkrong',
            'tipe' => 'indoor',
            'kapasitas' => 100,
            'foto' => 'coffee_toffee_buah_batu.jpg',
            'deskripsi' => 'Cafe luas dengan meja besar, cocok untuk meeting dan diskusi kelompok.',
            'linkGmaps' => 'https://www.google.com/maps/place/Coffee+Toffee+Buah+Batu'
        ]);

        Tempat::create([
            'namaTempat' => 'Warkop Modjok',
            'lokasi' => 'Jl. Sukapura No.17, Dayeuhkolot, Kabupaten Bandung',
            'aktivitas' => 'nongkrong, nugas/kerja',
            'tipe' => 'indoor',
            'kapasitas' => 70,
            'foto' => 'warkop_modjok.jpeg',
            'deskripsi' => 'Warkop modern dengan harga ramah mahasiswa, sering dipakai nugas rame-rame.',
            'linkGmaps' => 'https://www.google.com/maps/place/Warkop+Modjok+Buah+Batu'
        ]);

         Tempat::create([
            'namaTempat' => 'Kopi Kenangan Terusan Buah Batu',
            'lokasi' => 'Jl. Terusan Buah Batu No.62, Sukapura, Dayeuhkolot, Kabupaten Bandung',
            'aktivitas' => 'nongkrong, me time',
            'tipe' => 'indoor',
            'kapasitas' => 45,
            'foto' => 'kopi_kenangan_buah_batu.jpg',
            'deskripsi' => 'Coffee shop praktis untuk nongkrong singkat atau rehat setelah aktivitas kampus.',
            'linkGmaps' => 'https://www.google.com/maps/place/Kopi+Kenangan+Buah+Batu'
        ]);

        Tempat::create([
            'namaTempat' => 'Ngopi Doeloe Terusan Buah Batu',
            'lokasi' => 'Jl. Terusan Buah Batu No.59, Sukapura, Dayeuhkolot, Kabupaten Bandung',
            'aktivitas' => 'nongkrong, nugas/kerja, me time',
            'tipe' => 'indoor',
            'kapasitas' => 60,
            'foto' => 'ngopi_doeloe_buah_batu.jpg',
            'deskripsi' => 'Cafe nyaman dengan menu kopi lokal, sering jadi tempat nugas mahasiswa.',
            'linkGmaps' => 'https://www.google.com/maps/place/Ngopi+Doeloe+Buah+Batu'
        ]);

        Tempat::create([
            'namaTempat' => 'Waroeng Kopi Modjok (Cabang Buah Batu)',
            'lokasi' => 'Jl. Terusan Buah Batu, Sukapura, Dayeuhkolot, Kabupaten Bandung',
            'aktivitas' => 'nongkrong, nugas/kerja',
            'tipe' => 'indoor',
            'kapasitas' => 80,
            'foto' => 'modjok_buah_batu.jpg',
            'deskripsi' => 'Warkop modern favorit mahasiswa, meja besar cocok buat kerja kelompok.',
            'linkGmaps' => 'https://www.google.com/maps/place/Waroeng+Kopi+Modjok'
        ]);

        Tempat::create([
            'namaTempat' => 'Warung Kopi Purnama Buah Batu',
            'lokasi' => 'Jl. Terusan Buah Batu, Dayeuhkolot, Kabupaten Bandung',
            'aktivitas' => 'nongkrong, keluarga',
            'tipe' => 'indoor',
            'kapasitas' => 70,
            'foto' => 'kopi_purnama_buah_batu.jpg',
            'deskripsi' => 'Warung kopi legendaris dengan suasana santai dan menu klasik.',
            'linkGmaps' => 'https://www.google.com/maps/place/Warung+Kopi+Purnama+Bandung'
        ]);

        Tempat::create([
            'namaTempat' => 'Kopi Nako Dago (akses masih dekat dari Telkom)',
            'lokasi' => 'Jl. Ir. H. Juanda No.143, Dago, Kota Bandung, Jawa Barat',
            'aktivitas' => 'nongkrong, me time, keluarga',
            'tipe' => 'indoor/outdoor',
            'kapasitas' => 200,
            'foto' => 'kopi_nako.jpg',
            'deskripsi' => 'Coffee shop luas dan populer, cocok untuk nongkrong lama dan quality time.',
            'linkGmaps' => 'https://www.google.com/maps/place/Kopi+Nako+Bandung'
        ]);

        Tempat::create([
            'namaTempat' => 'Taman GBA (Green Buah Batu Area)',
            'lokasi' => 'Komplek GBA, Buahbatu, Kota Bandung, Jawa Barat',
            'aktivitas' => 'keluarga, me time, nongkrong',
            'tipe' => 'outdoor',
            'kapasitas' => 400,
            'foto' => 'taman_gba.jpg',
            'deskripsi' => 'Ruang terbuka hijau di area perumahan, cocok untuk santai sore dan olahraga ringan.',
            'linkGmaps' => 'https://www.google.com/maps/search/?api=1&query=Green+Buah+Batu+Area'
        ]);

        Tempat::create([
            'namaTempat' => 'Taman Cijagra',
            'lokasi' => 'Cijagra, Lengkong, Kota Bandung, Jawa Barat',
            'aktivitas' => 'keluarga, me time, nongkrong',
            'tipe' => 'outdoor',
            'kapasitas' => 300,
            'foto' => 'taman_cijagra.jpg',
            'deskripsi' => 'Taman lingkungan dengan suasana tenang, cocok untuk santai dan kumpul keluarga.',
            'linkGmaps' => 'https://www.google.com/maps/search/?api=1&query=Taman+Cijagra+Bandung'
        ]);

        Tempat::create([
            'namaTempat' => 'Dago Bakery Punclut',
            'lokasi' => 'Jl. Pagermaneuh No.57, Punclut, Bandung',
            'aktivitas' => 'nongkrong, keluarga, me time',
            'tipe' => 'indoor/outdoor',
            'kapasitas' => 300,
            'foto' => 'dago_bakery_punclut.jpg',
            'deskripsi' => 'Cafe dengan view kota Bandung dari atas, cocok untuk santai dan quality time.',
            'linkGmaps' => 'https://www.google.com/maps/place/Dago+Bakery+Punclut'
        ]);

        Tempat::create([
            'namaTempat' => 'Kopi Nako Braga',
            'lokasi' => 'Jl. Braga No.30, Sumur Bandung, Kota Bandung',
            'aktivitas' => 'nongkrong, me time, keluarga',
            'tipe' => 'indoor/outdoor',
            'kapasitas' => 150,
            'foto' => 'kopi_nako_braga.jpg',
            'deskripsi' => 'Cafe kaca modern di pusat kota, cocok buat nongkrong santai dan foto-foto.',
            'linkGmaps' => 'https://www.google.com/maps/place/Kopi+Nako+Braga'
        ]);

        Tempat::create([
            'namaTempat' => 'Two Hands Full',
            'lokasi' => 'Jl. Cimanuk No.4, Riau, Bandung',
            'aktivitas' => 'nugas/kerja, me time, nongkrong',
            'tipe' => 'indoor',
            'kapasitas' => 80,
            'foto' => 'two_hands_full.jpg',
            'deskripsi' => 'Cafe tenang dengan ambience nyaman, favorit untuk kerja dan me time.',
            'linkGmaps' => 'https://www.google.com/maps/place/Two+Hands+Full'
        ]);

        Tempat::create([
            'namaTempat' => 'Sejiwa Coffee',
            'lokasi' => 'Jl. Progo No.15, Riau, Bandung',
            'aktivitas' => 'nugas/kerja, meeting, me time',
            'tipe' => 'indoor',
            'kapasitas' => 90,
            'foto' => 'sejiwa_coffee_progo.jpg',
            'deskripsi' => 'Cafe minimalis dengan suasana tenang, cocok untuk kerja dan diskusi.',
            'linkGmaps' => 'https://www.google.com/maps/place/Sejiwa+Coffee'
        ]);

        Tempat::create([
            'namaTempat' => 'Hummingbird Eatery',
            'lokasi' => 'Jl. Progo No.3, Riau, Bandung',
            'aktivitas' => 'nongkrong, keluarga, me time',
            'tipe' => 'indoor/outdoor',
            'kapasitas' => 120,
            'foto' => 'hummingbird_eatery.jpg',
            'deskripsi' => 'Cafe populer dengan area outdoor hijau, cocok untuk santai lama.',
            'linkGmaps' => 'https://www.google.com/maps/place/Hummingbird+Eatery'
        ]);

        Tempat::create([
            'namaTempat' => 'Kopi Toko Djawa',
            'lokasi' => 'Jl. Aceh No.37, Bandung',
            'aktivitas' => 'nongkrong, me time',
            'tipe' => 'indoor/outdoor',
            'kapasitas' => 70,
            'foto' => 'kopi_toko_djawa.jpg',
            'deskripsi' => 'Coffee shop dengan konsep klasik modern di pusat kota.',
            'linkGmaps' => 'https://www.google.com/maps/place/Kopi+Toko+Djawa'
        ]);

        Tempat::create([
            'namaTempat' => 'Taman Lansia',
            'lokasi' => 'Jl. Cisangkuy, Citarum, Bandung Wetan, Kota Bandung',
            'aktivitas' => 'me time, keluarga, nongkrong',
            'tipe' => 'outdoor',
            'kapasitas' => 500,
            'foto' => 'taman_lansia.jpg',
            'deskripsi' => 'Taman kota yang asri dan tenang, cocok untuk santai pagi atau sore.',
            'linkGmaps' => 'https://www.google.com/maps/place/Taman+Lansia'
        ]);

        Tempat::create([
            'namaTempat' => 'Taman Balai Kota Bandung',
            'lokasi' => 'Jl. Wastukencana No.2, Bandung',
            'aktivitas' => 'keluarga, nongkrong, me time',
            'tipe' => 'outdoor',
            'kapasitas' => 800,
            'foto' => 'taman_balai_kota.jpg',
            'deskripsi' => 'Ruang terbuka hijau ikonik di pusat kota Bandung.',
            'linkGmaps' => 'https://www.google.com/maps/place/Taman+Balai+Kota+Bandung'
        ]);

        Tempat::create([
            'namaTempat' => 'Sudut Pandang Bandung',
            'lokasi' => 'Jl. Pagermaneuh, Punclut, Bandung',
            'aktivitas' => 'me time, keluarga, nongkrong',
            'tipe' => 'outdoor',
            'kapasitas' => 200,
            'foto' => 'sudut_pandang_bandung.jpg',
            'deskripsi' => 'Spot santai dengan pemandangan alam dan city view Bandung.',
            'linkGmaps' => 'https://www.google.com/maps/place/Sudut+Pandang+Bandung'
        ]);

        Tempat::create([
            'namaTempat' => 'Kuro Koffee',
            'lokasi' => 'Jl. Terusan Cibaduyut No.60, Bandung',
            'aktivitas' => 'me time, nugas/kerja',
            'tipe' => 'indoor',
            'kapasitas' => 20,
            'foto' => 'kuro_koffee.jpg',
            'deskripsi' => 'Coffee shop kecil dengan suasana tenang, cocok untuk fokus dan me time.',
            'linkGmaps' => 'https://www.google.com/maps/place/Kuro+Koffee'
        ]);

        Tempat::create([
            'namaTempat' => 'Sawo Coffee',
            'lokasi' => 'Jl. Sawo No.32, Turangga, Bandung',
            'aktivitas' => 'me time, nongkrong',
            'tipe' => 'indoor',
            'kapasitas' => 25,
            'foto' => 'sawo_coffee.jpg',
            'deskripsi' => 'Cafe mungil di area perumahan, suasana homey dan tidak bising.',
            'linkGmaps' => 'https://www.google.com/maps/place/Sawo+Coffee+Bandung'
        ]);

        Tempat::create([
            'namaTempat' => 'Kopi Tepi Jalan',
            'lokasi' => 'Jl. Ciumbuleuit, Bandung',
            'aktivitas' => 'nongkrong, me time',
            'tipe' => 'outdoor',
            'kapasitas' => 15,
            'foto' => 'kopi_tepi_jalan.jpg',
            'deskripsi' => 'Kedai kopi kecil outdoor dengan konsep sederhana dan santai.',
            'linkGmaps' => 'https://www.google.com/maps/search/?api=1&query=Kopi+Tepi+Jalan+Bandung'
        ]);

        Tempat::create([
            'namaTempat' => 'Halu Kopi',
            'lokasi' => 'Jl. Ciganitri No.88, Bandung',
            'aktivitas' => 'me time, nugas/kerja',
            'tipe' => 'indoor',
            'kapasitas' => 20,
            'foto' => 'halu_kopi.jpg',
            'deskripsi' => 'Coffee shop kecil dengan ambience calm, cocok buat kerja sendiri.',
            'linkGmaps' => 'https://www.google.com/maps/place/Halu+Kopi'
        ]);

        Tempat::create([
            'namaTempat' => 'Kopi Nalar',
            'lokasi' => 'Jl. Cipaganti No.87, Bandung',
            'aktivitas' => 'me time, nugas/kerja',
            'tipe' => 'indoor',
            'kapasitas' => 30,
            'foto' => 'kopi_nalar.jpg',
            'deskripsi' => 'Cafe kecil dengan suasana intelektual dan tenang, cocok untuk mikir & nulis.',
            'linkGmaps' => 'https://www.google.com/maps/place/Kopi+Nalar'
        ]);

        Tempat::create([
            'namaTempat' => 'Kedai Kopi Tjap Kuring',
            'lokasi' => 'Jl. Cibogo No.10, Bandung',
            'aktivitas' => 'nongkrong, me time',
            'tipe' => 'indoor',
            'kapasitas' => 25,
            'foto' => 'tjap_kuring.jpg',
            'deskripsi' => 'Kedai kopi kecil dengan nuansa lokal dan suasana santai.',
            'linkGmaps' => 'https://www.google.com/maps/place/Tjap+Kuring'
        ]);

        Tempat::create([
            'namaTempat' => 'Kopi Anjis',
            'lokasi' => 'Jl. Sederhana No.14, Bandung',
            'aktivitas' => 'nongkrong, me time',
            'tipe' => 'indoor',
            'kapasitas' => 30,
            'foto' => 'kopi_anjis.jpg',
            'deskripsi' => 'Coffee shop sederhana dan kecil, cocok buat nongkrong santai.',
            'linkGmaps' => 'https://www.google.com/maps/place/Kopi+Anjis'
        ]);

        Tempat::create([
            'namaTempat' => 'Kopi Kecil',
            'lokasi' => 'Jl. Cijagra No.21, Bandung',
            'aktivitas' => 'me time, nugas/kerja',
            'tipe' => 'indoor',
            'kapasitas' => 18,
            'foto' => 'kopi_kecil.jpg',
            'deskripsi' => 'Sesuai namanya, cafe kecil dan tenang untuk fokus sendiri.',
            'linkGmaps' => 'https://www.google.com/maps/search/?api=1&query=Kopi+Kecil+Bandung'
        ]);

        Tempat::create([
            'namaTempat' => 'Co&Co Space',
            'lokasi' => 'Jl. Dipatiukur No.112, Coblong, Kota Bandung, Jawa Barat',
            'aktivitas' => 'nugas/kerja, meeting',
            'tipe' => 'indoor',
            'kapasitas' => 120,
            'foto' => 'coandco_space.jpg',
            'deskripsi' => 'Coworking space populer dengan fasilitas lengkap untuk kerja dan meeting.',
            'linkGmaps' => 'https://www.google.com/maps/place/Co%26Co+Space'
        ]);

        Tempat::create([
            'namaTempat' => 'Bandung Digital Valley',
            'lokasi' => 'Jl. Gegerkalong Hilir No.47, Sukarasa, Kota Bandung, Jawa Barat',
            'aktivitas' => 'nugas/kerja, meeting',
            'tipe' => 'indoor',
            'kapasitas' => 200,
            'foto' => 'bandung_digital_valley.jpg',
            'deskripsi' => 'Coworking space dari Telkom Group, sering dipakai startup dan komunitas teknologi.',
            'linkGmaps' => 'https://www.google.com/maps/place/Bandung+Digital+Valley'
        ]);

        Tempat::create([
            'namaTempat' => 'DILo Bandung',
            'lokasi' => 'Jl. Ir. H. Juanda No.84, Coblong, Kota Bandung, Jawa Barat',
            'aktivitas' => 'nugas/kerja, meeting',
            'tipe' => 'indoor',
            'kapasitas' => 150,
            'foto' => 'dilo_bandung.jpg',
            'deskripsi' => 'Digital innovation lounge dengan suasana kerja profesional.',
            'linkGmaps' => 'https://www.google.com/maps/place/DILo+Bandung'
        ]);

        Tempat::create([
            'namaTempat' => 'Conclave Bandung',
            'lokasi' => 'Jl. Cihampelas No.105, Coblong, Kota Bandung, Jawa Barat',
            'aktivitas' => 'nugas/kerja, meeting',
            'tipe' => 'indoor',
            'kapasitas' => 100,
            'foto' => 'conclave_bandung.jpg',
            'deskripsi' => 'Coworking space modern dengan meeting room dan event space.',
            'linkGmaps' => 'https://www.google.com/maps/place/Conclave+Bandung'
        ]);

        Tempat::create([
            'namaTempat' => 'Koridor Coworking Space',
            'lokasi' => 'Jl. Sultan Tirtayasa No.3, Bandung',
            'aktivitas' => 'nugas/kerja, meeting',
            'tipe' => 'indoor',
            'kapasitas' => 80,
            'foto' => 'koridor_coworking.jpg',
            'deskripsi' => 'Coworking space tenang dan rapi, cocok untuk fokus kerja.',
            'linkGmaps' => 'https://www.google.com/maps/place/Koridor+Coworking+Space'
        ]);

        Tempat::create([
            'namaTempat' => 'Work Coffee Indonesia',
            'lokasi' => 'Jl. Asia Afrika No.65, Sumur Bandung, Kota Bandung, Jawa Barat',
            'aktivitas' => 'nugas/kerja, meeting, nongkrong',
            'tipe' => 'indoor',
            'kapasitas' => 90,
            'foto' => 'work_coffee_bandung.jpg',
            'deskripsi' => 'Perpaduan cafe dan coworking, cocok untuk kerja santai.',
            'linkGmaps' => 'https://www.google.com/maps/place/Work+Coffee+Indonesia'
        ]);

        Tempat::create([
            'namaTempat' => 'GoWork Bandung',
            'lokasi' => 'Jl. Asia Afrika No.8, Bandung',
            'aktivitas' => 'nugas/kerja, meeting',
            'tipe' => 'indoor',
            'kapasitas' => 250,
            'foto' => 'gowork_bandung.jpg',
            'deskripsi' => 'Coworking space premium dengan fasilitas kantor profesional.',
            'linkGmaps' => 'https://www.google.com/maps/place/GoWork+Bandung'
        ]);

        Tempat::create([
            'namaTempat' => 'The Thinking Room',
            'lokasi' => 'Jl. Riau No.30, Bandung',
            'aktivitas' => 'nugas/kerja, meeting',
            'tipe' => 'indoor',
            'kapasitas' => 60,
            'foto' => 'thinking_room.jpg',
            'deskripsi' => 'Coworking space kecil dan tenang untuk kerja fokus.',
            'linkGmaps' => 'https://www.google.com/maps/place/The+Thinking+Room+Bandung'
        ]);



    }
}