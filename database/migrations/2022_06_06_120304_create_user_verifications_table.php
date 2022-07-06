<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreateUserVerificationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('user_verifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained();
            $table->string('token')->unique()->nullable();
            $table->string('code')->unique()->nullable();
            $table->dateTime('verified_at')->nullable();
            $table->timestamp('expired_at');
            $table->timestamps();
        });

        Schema::table('users', function (Blueprint $table) {
          $table->boolean('is_verified')->default(0);
        });

    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('user_verifications');

        DB::statement('SET FOREIGN_KEY_CHECKS = 0');
        
        Schema::table('users', function (Blueprint $table) {
          $table->dropColumn('is_verified');
        });

        DB::statement('SET FOREIGN_KEY_CHECKS = 1');
    }
}
