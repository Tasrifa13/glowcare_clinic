<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
       Schema::create('transactions', function (Blueprint $table) {

    $table->id();

    $table->string('transaction_code')->unique();

    $table->foreignId('customer_id')->constrained('customers');
    $table->foreignId('branch_id')->constrained('branches');

    $table->dateTime('transaction_date');

    $table->decimal('total', 12, 2);
    $table->decimal('discount', 12, 2)->default(0);
    $table->decimal('grand_total', 12, 2);

    $table->string('payment_method');
    $table->string('payment_status');

    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('transactions');
    }
};
