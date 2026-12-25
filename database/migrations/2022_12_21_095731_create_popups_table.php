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
        Schema::create('popups', function (Blueprint $table) {
            $table->id();
            $table->unsignedSmallInteger('type')
                ->comment('0: default, Other values according to predefined template');
            $table->string('name');
            $table->string('image')->nullable();
            $table->string('background_color', 20)->nullable();
            $table->decimal('background_opacity', 5, 2)->default(1.00);
            $table->string('title')->nullable();
            $table->text('text_content')->nullable();
            $table->string('button_text')->nullable();
            $table->text('button_url')->nullable();
            $table->string('button_color', 20)->nullable();
            $table->date('end_date')->nullable();
            $table->string('end_time', 20)->nullable();
            $table->unsignedInteger('delay')
                ->default(1000)
                ->comment('How many miliseconds later the popup will show after page-load');
            $table->unsignedInteger('serial')->default(1);
            $table->boolean('status')->default(0);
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
        Schema::dropIfExists('popups');
    }
};
