<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTransactionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->string('payment_id');
            $table->string('proof')->nullable();
            $table->text('description')->nullable();
            $table->dateTime('transaction_date')->useCurrent();
            $table->dateTime('transaction_updated')->useCurrent();
            $table->softDeletes('transaction_deleted');

            $table->foreign('payment_id')->on('payments')->references('id');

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
}
