<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('booking_code', 20)->unique();
            $table->foreignId('package_id')->constrained()->restrictOnDelete();
            $table->string('customer_name', 100);
            $table->string('customer_phone', 20);
            $table->string('customer_email')->nullable();
            $table->date('event_date');
            $table->time('start_time');
            $table->time('end_time');
            $table->unsignedTinyInteger('duration_hours');
            $table->string('location')->nullable();
            $table->text('notes')->nullable();
            $table->decimal('total_price', 12, 2);
            $table->enum('status', ['pending_review', 'approved', 'rejected', 'cancelled', 'completed'])
                  ->default('pending_review');
            $table->text('admin_note')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->timestamps();

            $table->index(['event_date', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};