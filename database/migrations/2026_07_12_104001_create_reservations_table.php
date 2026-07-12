<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('reservations', function (Blueprint $table) {

        $table->id();

        $table->string('booking_code')->unique();

        $table->foreignId('user_id')->constrained()->cascadeOnDelete();

        $table->foreignId('room_id')->constrained()->cascadeOnDelete();

        $table->date('check_in');

        $table->date('check_out');

        $table->integer('guest');

        $table->decimal('total_price',12,2);

        $table->enum('status',[
            'Pending',
            'Confirmed',
            'Check In',
            'Check Out',
            'Cancelled'
        ]);

        $table->text('note')->nullable();

        $table->timestamps();

    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
