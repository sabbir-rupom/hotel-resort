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
        Schema::create('deposits', function (Blueprint $table) {
            $table->id();
            $table->string('type', 20)
                ->default('room')
                ->comment('Type of booking request; e.g Room Book, Package Book, Service Book');
            $table->foreignId('booking_id')
                ->constrained('bookings')
                ->cascadeOnDelete();
            $table->unsignedBigInteger('user_id')->default(0);
            $table->integer('method_code');
            $table->decimal('amount', 28, 8)->default(0);
            $table->string('method_currency', 20)->nullable();
            $table->decimal('charge', 28, 8)->default(0);
            $table->decimal('rate', 28, 8)->default(1);
            $table->decimal('final_amo', 28, 8)->default(0);
            $table->text('detail')->nullable();
            $table->string('trx')->unique();
            $table->integer('try')->default(0);
            $table->smallInteger('status')
                ->default(0)
                ->comment('1: success, 2: pending, 3: cancel');
            $table->text('admin_feedback')->nullable();
            $table->text('receptionist_feedback')->nullable();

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
        Schema::dropIfExists('deposits');
    }
};
