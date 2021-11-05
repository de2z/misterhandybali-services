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
            $table->unsignedBigInteger('job');
            $table->string('job_location');
            $table->text('description');
            $table->text('analysis')->nullable();
            $table->text('denied_description')->nullable();
            $table->softDeletes();
            $table->timestamps();
            
            $table->foreign('job')->on('job_services')->references('id');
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
