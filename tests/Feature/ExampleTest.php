<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Tempat;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ExampleTest extends TestCase
{
    // Menggunakan RefreshDatabase agar database di-reset setiap kali test jalan (bersih)
    use RefreshDatabase;

    /**
     * Skenario 1: Dashboard Default
     * "User harus login terlebih dahulu... Sistem menampilkan seluruh data."
     */
    public function test_dashboard_default_akses_berhasil()
    {
        // 1. Buat user & login
        $user = User::factory()->create();
        
        // 2. Buat data dummy tempat
        Tempat::factory()->create(['namaTempat' => 'Kafe Santuy']);

        // 3. Akses /dashboard
        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertStatus(200);
        $response->assertSee('Kafe Santuy');
    }

    /**
     * Skenario 2: Search Kopi
     * "Sistem menampilkan daftar tempat yang namanya mengandung kata Kopi"
     */
    public function test_search_kopi_menampilkan_data_sesuai()
    {
        $user = User::factory()->create();
        
        // Data yang HARUS muncul
        Tempat::factory()->create(['namaTempat' => 'Kopi Kenangan']);
        // Data yang TIDAK BOLEH muncul
        Tempat::factory()->create(['namaTempat' => 'Es Teh Indonesia']);

        $response = $this->actingAs($user)->get('/dashboard?search=Kopi');

        $response->assertStatus(200);
        $response->assertSee('Kopi Kenangan'); 
        $response->assertDontSee('Es Teh Indonesia'); 
    }

    /**
     * Skenario 3: Filter Aktivitas Nugas
     */
    public function test_filter_aktivitas_nugas()
    {
        $user = User::factory()->create();
        
        // Data Aktivitas Nugas
        Tempat::factory()->create(['namaTempat' => 'Work Coffee', 'aktivitas' => 'Nugas, Meeting']);
        // Data Aktivitas Lain
        Tempat::factory()->create(['namaTempat' => 'Club Malam', 'aktivitas' => 'Party']);

        $response = $this->actingAs($user)->get('/dashboard?aktivitas=Nugas');

        $response->assertStatus(200);
        $response->assertSee('Work Coffee');
        $response->assertDontSee('Club Malam');
    }

    /**
     * Skenario 4: Filter Tipe Indoor
     * "Sistem menampilkan tempat dengan tipe Indoor saja (mengabaikan Outdoor)."
     */
    public function test_filter_tipe_indoor()
    {
        $user = User::factory()->create();
        
        Tempat::factory()->create(['namaTempat' => 'Ruang AC', 'tipe' => 'Indoor']);
        Tempat::factory()->create(['namaTempat' => 'Taman Kota', 'tipe' => 'Outdoor']);

        $response = $this->actingAs($user)->get('/dashboard?tipe=Indoor');

        $response->assertStatus(200);
        $response->assertSee('Ruang AC');
        $response->assertDontSee('Taman Kota');
    }

    /**
     * Skenario 5: Filter Tipe Outdoor
     * "Sistem menampilkan tempat dengan tipe Outdoor saja."
     */
    public function test_filter_tipe_outdoor()
    {
        $user = User::factory()->create();
        
        Tempat::factory()->create(['namaTempat' => 'Ruang AC', 'tipe' => 'Indoor']);
        Tempat::factory()->create(['namaTempat' => 'Taman Kota', 'tipe' => 'Outdoor']);

        $response = $this->actingAs($user)->get('/dashboard?tipe=Outdoor');

        $response->assertStatus(200);
        $response->assertSee('Taman Kota');
        $response->assertDontSee('Ruang AC');
    }

    /**
     * Skenario 6: Filter Tipe Keduanya
     * "Sistem menampilkan tempat yang memiliki Indoor dan Outdoor."
     */
    public function test_filter_tipe_keduanya()
    {
        $user = User::factory()->create();
        
        Tempat::factory()->create(['namaTempat' => 'Kafe Hybrid', 'tipe' => 'Indoor, Outdoor']);
        Tempat::factory()->create(['namaTempat' => 'Warung Biasa', 'tipe' => 'Indoor']);

        $response = $this->actingAs($user)->get('/dashboard?tipe=Keduanya');

        $response->assertStatus(200);
        $response->assertSee('Kafe Hybrid');
    }

    /**
     * Skenario 7: Tipe Invalid (Gudang)
     * "Sistem menangani input salah dengan menampilkan data kosong (Pesan Nihil)."
     */
    public function test_filter_tipe_invalid_gudang_menampilkan_nihil()
    {
        $user = User::factory()->create();
        
        Tempat::factory()->create(['namaTempat' => 'Apapun']);

        $response = $this->actingAs($user)->get('/dashboard?tipe=Gudang');

        $response->assertStatus(200);
        
        $dataTempat = $response->original->gatherData()['tempats'];
        $this->assertCount(0, $dataTempat);

    }

    /**
     * Skenario 8: Filter Kapasitas 50 (Ascending)
     */
    public function test_filter_kapasitas_50_ascending()
    {
        $user = User::factory()->create();
        
   
        $tempatA = Tempat::factory()->create(['namaTempat' => 'Gedung Besar', 'kapasitas' => 100]);
        $tempatB = Tempat::factory()->create(['namaTempat' => 'Kelas Sedang', 'kapasitas' => 50]);
        $tempatC = Tempat::factory()->create(['namaTempat' => 'Warung Kecil', 'kapasitas' => 10]); // Ini harusnya gak muncul (<50)

        $response = $this->actingAs($user)->get('/dashboard?kapasitas=50');

        $response->assertStatus(200);
        
        // 1. Cek Filter: 
        $response->assertDontSee('Warung Kecil');
        $response->assertSee('Kelas Sedang');
        $response->assertSee('Gedung Besar');

        // 2. Cek Sorting: 
        $data = $response->original->gatherData()['tempats'];
        $this->assertEquals('Kelas Sedang', $data->first()->namaTempat);
        $this->assertEquals('Gedung Besar', $data->last()->namaTempat);
    }

    /**
     * Skenario 9: Fitur Acak
     */
    public function test_fitur_acak_ada_variabel_rekomendasi()
    {
        $user = User::factory()->create();
        Tempat::factory()->create(['namaTempat' => 'Tempat Random']);

        $response = $this->actingAs($user)->get('/dashboard?acak=1');

        $response->assertStatus(200);
        
        $response->assertViewHas('tempat_acak');
        $this->assertNotNull($response->original->gatherData()['tempat_acak']);
    }

    public function test_akses_detail_tempat_berhasil()
    {
        $user = User::factory()->create();
        $tempat = Tempat::factory()->create(['namaTempat' => 'Detail Kafe']);

        // Akses URL /tempat/{id}
        $response = $this->actingAs($user)->get("/tempat/{$tempat->tempatID}");

        $response->assertStatus(200);
        $response->assertSee('Detail Kafe'); 
    }

    public function test_akses_detail_tempat_gagal_404()
    {
        $user = User::factory()->create();
        
        // Akses ID 999999 yang pasti tidak ada
        $response = $this->actingAs($user)->get("/tempat/999999");

        // Sistem melempar Error 404
        $response->assertStatus(404);
    }

}