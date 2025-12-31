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
    Schema::create('tempats', function (Blueprint $table) {
        $table->id('tempatID'); 
        $table->string('namaTempat'); 
        $table->string('lokasi'); 
        $table->text('deskripsi'); 
        $table->integer('kapasitas'); 
        $table->string('foto')->nullable(); 
        $table->string('linkGmaps')->nullable(); 
        $table->string('suasana'); 
        $table->float('ratingRataRata')->default(0); 
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tempats');
    }
};
