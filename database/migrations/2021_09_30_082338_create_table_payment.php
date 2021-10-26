<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTablePayment extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->string('payment_code')->primary();
            $table->string('job_code');
            $table->enum('status' , ['done' , 'cancel' , 'waiting']);
            $table->string('methode');
            $table->string('number_payment');
            $table->unsignedBigInteger('total_payment');
            $table->dateTime('expired_at');
            $table->text('description');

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
        Schema::dropIfExists('payments');
    }
}
