<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(){
    Schema::table('tempats', function (Blueprint $table) {
        $table->dropColumn('suasana'); // Hapus yang lama
        $table->string('aktivitas')->default('Nongkrong')->after('namaTempat');
        // Kolom 'tipe' (Area) pastikan sudah ada, jika belum:
        // $table->string('tipe')->default('Indoor')->after('aktivitas');
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tempats', function (Blueprint $table) {
            //
        });
    }
};
