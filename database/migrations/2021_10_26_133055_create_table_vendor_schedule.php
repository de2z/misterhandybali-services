<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableVendorSchedule extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('vendor_schedules', function (Blueprint $table) {
            $table->string('schedule');
            $table->foreignId('vendor_id')->constrained();

            $table->primary(['schedule' , 'vendor_id']);
            $table->foreign('schedule')->references('schedule_code')->on('schedules');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('vendor_schedules');
    }
}
