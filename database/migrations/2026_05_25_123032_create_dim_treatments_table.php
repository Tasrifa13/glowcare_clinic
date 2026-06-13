<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dim_treatments', function (Blueprint $table) {

            /*
            |--------------------------------------------------------------------------
            | SURROGATE KEY
            |--------------------------------------------------------------------------
            */

            $table->id('id_dim_treatment');

            /*
            |--------------------------------------------------------------------------
            | BUSINESS KEY
            |--------------------------------------------------------------------------
            */

            $table->unsignedBigInteger('id_treatment');

            /*
            |--------------------------------------------------------------------------
            | DIMENSION ATTRIBUTES
            |--------------------------------------------------------------------------
            */

            $table->string('kode_treatment');

            $table->string('nama_treatment');

            $table->string('nama_kategori');

            $table->decimal('harga',12,2);

            /*
            |--------------------------------------------------------------------------
            | TIMESTAMPS
            |--------------------------------------------------------------------------
            */

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dim_treatments');
    }
};