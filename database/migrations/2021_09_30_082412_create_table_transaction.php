<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableTransaction extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->string('tarnsaction_code')->primary();
            $table->string('proof')->nullable();
            $table->string('payment_code');
            $table->text('description')->nullable();
            $table->dateTime('transaction_date')->useCurrent();
            $table->dateTime('transaction_updated')->useCurrent();
            $table->softDeletes('transaction_deleted');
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
