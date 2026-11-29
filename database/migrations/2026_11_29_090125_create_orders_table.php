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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_code')->unique();
            $table->foreignId('customer_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('customer_name');
            $table->string('customer_whatsapp');
            $table->foreignId('worker_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('service_id')->constrained('services')->restrictOnDelete();
            $table->enum('pillar', ['agency', 'arena'])->index();
            $table->integer('quantity')->default(1);
            $table->enum('urgency_level', ['reguler', 'express', 'kilat'])->nullable();
            $table->decimal('total_price', 15, 2);
            $table->decimal('worker_payout', 15, 2)->default(0);
            $table->decimal('platform_fee', 15, 2)->default(0);
            $table->decimal('community_fee', 15, 2)->default(0);
            $table->dateTime('deadline')->nullable();
            $table->enum('status', [
                'waiting_quote',
                'pending_payment',
                'open_board',
                'in_progress',
                'qc_review',
                'revision',
                'completed',
                'cancelled',
            ])->default('pending_payment')->index();
            $table->enum('payment_status', [
                'unpaid',
                'paid_escrow',
                'released',
                'refunded',
            ])->default('unpaid')->index();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
