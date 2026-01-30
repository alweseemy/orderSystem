<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Core\Enums\PaymentEnum;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')
                ->constrained('orders')
                ->restrictOnDelete();
            $table->string('gateway', 50);
            $table->string('status')->default(PaymentEnum::PENDING->value);
             $table->decimal('amount', 12, 2);
            $table->string('currency', 3)->default('USD');
            $table->string('idempotency_key', 80)->nullable();
            $table->string('provider_payment_id', 120)->nullable();
             $table->string('provider_reference', 120)->nullable();
             $table->string('failure_reason', 255)->nullable();
             $table->json('request_payload')->nullable();
            $table->json('response_payload')->nullable();
            $table->json('webhook_payload')->nullable();
            $table->timestamp('paid_at')->nullable();
             $table->index(['order_id', 'status']);
            $table->index(['gateway', 'status']);
            $table->unique(['gateway', 'provider_payment_id']);
            $table->unique(['order_id', 'idempotency_key']);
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
