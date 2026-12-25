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
        Schema::create('used_extra_services', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained()->cascadeOnDelete();
            $table->foreignId('extra_service_id')->constrained('services')->cascadeOnDelete();
            $table->unsignedBigInteger('room_id')->default(0);
            $table->unsignedBigInteger('booked_room_id');
            $table->smallInteger('qty')->default(0);
            $table->decimal('unit_price', 20, 8)->default(0.0);
            $table->decimal('total_amount', 20, 8)->default(0.0);
            $table->date('service_date')->nullable();
            $table->unsignedBigInteger('receptionist_id')->nullable();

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
        Schema::dropIfExists('used_extra_services');
    }
};
