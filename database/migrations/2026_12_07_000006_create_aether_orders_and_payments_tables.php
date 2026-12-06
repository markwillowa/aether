<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('aether_orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number', 40)->unique();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('status', 30)->default('pending')->index();
            $table->string('payment_gateway', 40)->default('paypal');
            $table->string('currency', 3)->default('USD');
            $table->unsignedInteger('subtotal_cents');
            $table->unsignedInteger('total_cents');
            $table->string('gateway_order_id', 120)->nullable()->index();
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
        });

        Schema::create('aether_order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('aether_orders')->cascadeOnDelete();
            $table->foreignId('theme_id')->constrained('aether_themes')->restrictOnDelete();
            $table->string('theme_name', 120);
            $table->string('theme_version', 40);
            $table->unsignedInteger('unit_price_cents');
            $table->unsignedSmallInteger('quantity')->default(1);
            $table->timestamps();
        });

        Schema::create('aether_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('aether_orders')->cascadeOnDelete();
            $table->string('gateway', 40)->default('paypal');
            $table->string('gateway_order_id', 120)->nullable()->index();
            $table->string('gateway_transaction_id', 120)->nullable()->unique();
            $table->string('idempotency_key', 100)->unique();
            $table->string('status', 40)->default('created')->index();
            $table->unsignedInteger('amount_cents');
            $table->string('currency', 3)->default('USD');
            $table->json('raw_payload')->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('aether_payments');
        Schema::dropIfExists('aether_order_items');
        Schema::dropIfExists('aether_orders');
    }
};
