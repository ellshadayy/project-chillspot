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
        Schema::create('ulasans', function (Blueprint $table) {
        $table->id('ulasanID');
        $table->foreignId('userID')->constrained('users')->onDelete('cascade');
        $table->foreignId('tempatID')->constrained('tempats', 'tempatID')->onDelete('cascade');
        $table->integer('rating'); // Angka 1-5
        $table->text('komentar')->nullable();
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ulasans');
    }
};
