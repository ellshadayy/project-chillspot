<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('tempats', function (Blueprint $table) {
        // Menambah kolom tipe: Indoor, Outdoor, atau Keduanya
        $table->string('tipe')->default('Indoor')->after('suasana');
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
