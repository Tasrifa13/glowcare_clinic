<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fact_transaksi', function (Blueprint $table) {

            // PRIMARY KEY
            $table->id('id_fact');

            /*
            |--------------------------------------------------------------------------
            | FOREIGN KEY DIMENSIONS
            |--------------------------------------------------------------------------
            */

            $table->foreignId('id_waktu')
                ->constrained('dim_waktu', 'id_waktu');

            $table->foreignId('id_dim_cabang')
                ->constrained('dim_cabang', 'id_dim_cabang');

            $table->foreignId('id_dim_customer')
                ->constrained('dim_customers', 'id_dim_customer');

            $table->foreignId('id_dim_treatment')
                ->constrained('dim_treatments', 'id_dim_treatment');

            /*
            |--------------------------------------------------------------------------
            | MEASURES
            |--------------------------------------------------------------------------
            */

            $table->integer('qty');

            $table->decimal('harga',12,2);

            $table->decimal('subtotal',12,2);

            $table->decimal('diskon',12,2)
                ->default(0);

            $table->decimal('grand_total',12,2);

            /*
            |--------------------------------------------------------------------------
            | TRANSACTION ATTRIBUTE
            |--------------------------------------------------------------------------
            */

            $table->string('payment_method',50)
                ->nullable();

            /*
            |--------------------------------------------------------------------------
            | TIMESTAMP
            |--------------------------------------------------------------------------
            */

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fact_transaksi');
    }
};

