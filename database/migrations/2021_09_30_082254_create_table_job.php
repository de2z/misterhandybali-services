<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableJob extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('jobs', function (Blueprint $table) {
            $table->string('job_code')->primary();
            $table->unsignedBigInteger('client');
            $table->string('job');
            $table->string('job_location');
            $table->text('description');
            $table->text('analysis')->nullable();
            $table->enum('status' , ['wait' , 'process' , 'visit' , 'done' , 'cancel'])->default('wait');
            $table->text('denied_description')->nullable();
            $table->softDeletes();
            $table->timestamps();
            
            $table->foreign('client')->on('customers')->references('id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('jobs');
    }
}
