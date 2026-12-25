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
        Schema::create('pages', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('slug');
            $table->string('image')
                ->nullable()
                ->comment('cover image path');
            $table->boolean('is_default')
                ->default(0)
                ->comment('0: custom page, 1: project default cannot be deleted, has built in setup');
            $table->boolean('status')
                ->default(1)
                ->comment('for custom page: 1: active, 0: not active');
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
        Schema::dropIfExists('pages');
    }
};
