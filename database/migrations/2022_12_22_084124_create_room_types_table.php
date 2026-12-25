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
        Schema::create('room_types', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->integer('total_adult')->default(0);
            $table->integer('total_child')->default(0);
            $table->integer('total_bath')->default(0);
            $table->integer('total_bed')->default(0);
            $table->string('beds')->nullable();
            $table->decimal('fare', 28, 16)->nullable();
            $table->text('keywords')->nullable();
            $table->text('description')->nullable();
            $table->integer('total_room')->default(0);
            $table->boolean('status')->default(1);
            $table->boolean('feature_status')->default(0);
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
        Schema::dropIfExists('room_types');
    }
};
