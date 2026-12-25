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
        Schema::create('menus', function (Blueprint $table) {
            $table->id();
            $table->string('language', 10)->default('en');
            $table->string('name');
            $table->string('slug');
            $table->boolean('is_main')->default(0);
            $table->mediumText('links')->nullable();
            $table->timestamps();

            $table->unique(['slug', 'language'], 'menu_name');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('menus');
    }
};
