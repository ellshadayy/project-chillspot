<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('bookmarks', function (Blueprint $table) {
        $table->id('bookmarkID'); // 
        $table->foreignId('userID')->constrained('users')->onDelete('cascade'); 
        $table->foreignId('tempatID')->constrained('tempats', 'tempatID')->onDelete('cascade'); 
        $table->date('tanggalSimpan'); 
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookmarks');
    }
};
