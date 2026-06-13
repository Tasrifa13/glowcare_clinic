<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dim_customers', function (Blueprint $table) {

            // SURROGATE KEY
            $table->id('id_dim_customer');

            // BUSINESS KEY DARI OLTP
            $table->unsignedBigInteger('id_customer');

            // ATRIBUT DIMENSI
            $table->string('kode_customer',20);

            $table->string('nama_customer',100);

            $table->enum('jenis_kelamin',['L','P']);

            $table->date('tanggal_lahir');

            $table->string('kota',100);

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dim_customers');
    }
};