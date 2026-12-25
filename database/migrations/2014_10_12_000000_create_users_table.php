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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('firstname', 100)->nullable();
            $table->string('lastname', 100)->nullable();
            $table->string('username', 100)->unique();
            $table->string('email')->unique();
            $table->string('country_code', 20)->nullable();
            $table->string('mobile', 20)->nullable();
            $table->string('password');
            $table->string('image')->nullable();
            $table->text('address')->nullable();
            $table->boolean('status')->default(1)->comment('0: banned, 1: active');
            $table->boolean('ev')->default(0)->comment('0: email unverified, 1: email verified');
            $table->boolean('sv')->default(0)->comment('0: mobile unverified, 1: mobile verified');
            $table->boolean('reg_step')->default(0)->comment('0: registration not fully completed, 1: regstration complete');
            $table->string('ver_code', 20)->nullable()->comment('stores verification code');
            $table->timestamp('ver_code_send_at')->nullable();
            $table->string('tsc')->nullable();
            $table->text('ban_reason')->nullable();
            $table->rememberToken();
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
        Schema::dropIfExists('users');
    }
};
