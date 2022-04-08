<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateScheduleVendorTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('schedule_vendor', function (Blueprint $table) {
            $table->foreignId('vendor_id')->constrained();
            $table->foreignId('schedule_id')->constrained();
            $table->boolean('is_finished')->default(0);
            $table->primary(['vendor_id' , 'schedule_id']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('schedule_vendor');
    }
}
