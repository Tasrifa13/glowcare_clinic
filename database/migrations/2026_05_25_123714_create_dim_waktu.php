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
        Schema::create('dim_waktu', function (Blueprint $table) {

            /*
            |--------------------------------------------------------------------------
            | SURROGATE KEY
            |--------------------------------------------------------------------------
            */

            $table->id('id_waktu');

            /*
            |--------------------------------------------------------------------------
            | TIME ATTRIBUTES
            |--------------------------------------------------------------------------
            */

            $table->date('tanggal');

            $table->integer('hari');

            $table->string('nama_hari',20);

            $table->integer('bulan');

            $table->string('nama_bulan',20);

            $table->integer('tahun');

            /*
            |--------------------------------------------------------------------------
            | TIMESTAMPS
            |--------------------------------------------------------------------------
            */

            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dim_waktu');
    }
};