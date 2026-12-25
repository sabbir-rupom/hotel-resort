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
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('booking_number', 50)->unique();
            $table->foreignId('user_id')->nullable();
            $table->text('guest_details')->nullable()->comment('Guest information in JSON');
            $table->decimal('total_amount', 28, 8)->default(0);
            $table->decimal('paid_amount', 28, 8)->default(0);
            $table->smallInteger('status')->default(0)->comment('1: success; 3: cancelled; 9: checked-out');
            $table->timestamp('checked_out_at')->nullable();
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
        Schema::dropIfExists('bookings');
    }
};
