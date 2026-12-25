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
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->decimal('cost', 20, 8)->default(0.0);
            $table->boolean('status')->default(1);
            $table->string('image')->nullable();
            $table->boolean('is_featured')->default(0);
            $table->boolean('is_extra')->default(0)->comment('Extra service for room');
            $table->smallInteger('serial')->default(1);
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
        Schema::dropIfExists('services');
    }
};
