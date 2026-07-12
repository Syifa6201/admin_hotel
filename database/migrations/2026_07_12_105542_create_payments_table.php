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
    Schema::create('payments', function (Blueprint $table) {

        $table->id();

        $table->foreignId('reservation_id')
              ->constrained()
              ->cascadeOnDelete();

        $table->string('payment_code')->unique();

        $table->decimal('amount',12,2);

        $table->enum('payment_method',[
            'Transfer Bank',
            'QRIS',
            'Cash',
            'Credit Card'
        ]);

        $table->string('proof')->nullable();

        $table->enum('status',[
            'Pending',
            'Paid',
            'Rejected'
        ])->default('Pending');

        $table->timestamp('paid_at')->nullable();

        $table->text('note')->nullable();

        $table->timestamps();

    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
