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
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('code', 30)->unique();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('guest_name')->nullable();
            $table->string('guest_phone', 20)->nullable();
            $table->string('source', 10)->default('online'); // online, walk_in
            $table->enum('payment_option', ['dp', 'full'])->default('dp');
            $table->foreignId('field_id')->constrained()->restrictOnDelete();
            $table->date('play_date');
            $table->time('start_time');
            $table->time('end_time');
            $table->unsignedInteger('price_per_hour');
            $table->unsignedInteger('total_price');
            $table->unsignedInteger('dp_amount');
            $table->string('status', 30)->default('pending_payment');
            $table->timestamp('expires_at')->nullable();
            $table->timestamp('checked_in_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->timestamps();
            $table->index(['status', 'expires_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
