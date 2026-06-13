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
        Schema::create('customers', function (Blueprint $table) {
$table->id();
$table->string('customer_code')->unique();
$table->string('customer_name');
$table->enum('gender',['Male','Female']);
$table->date('birth_date');
$table->string('phone');
$table->string('email')->unique();
$table->text('address')->nullable();
$table->string('city')->nullable();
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
        Schema::dropIfExists('customers');
    }
};
