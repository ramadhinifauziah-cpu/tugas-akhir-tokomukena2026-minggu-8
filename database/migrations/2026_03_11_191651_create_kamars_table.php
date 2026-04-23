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
        Schema::create('kamar', function (Blueprint $table) {
            // ini juga benerin
            $table->string('No Kamar');
            $table->string('Nama Kamar');
            $table->integer('Lantai Kamar');
            $table->string('Foto Kamar');
            $table->integer('Harga Kamar');
            $table->string('Status Kamar (Kosong/Terisi)');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kamars');
    }
};
