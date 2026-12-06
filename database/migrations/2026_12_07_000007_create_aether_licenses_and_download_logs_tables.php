<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('aether_licenses', function (Blueprint $table) {
            $table->id();
            $table->string('license_key', 40)->unique();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('theme_id')->constrained('aether_themes')->cascadeOnDelete();
            $table->foreignId('order_item_id')->nullable()->constrained('aether_order_items')->nullOnDelete();
            $table->string('status', 30)->default('active')->index();
            $table->unsignedSmallInteger('allowed_installations')->default(1);
            $table->string('version_compatibility', 80);
            $table->timestamp('purchased_at');
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();

            $table->unique(['order_item_id']);
        });

        Schema::create('aether_download_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('theme_id')->constrained('aether_themes')->cascadeOnDelete();
            $table->foreignId('license_id')->nullable()->constrained('aether_licenses')->nullOnDelete();
            $table->string('theme_version', 40);
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent', 255)->nullable();
            $table->timestamp('downloaded_at');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('aether_download_logs');
        Schema::dropIfExists('aether_licenses');
    }
};
