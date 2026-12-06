<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('aether_themes', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('name', 120);
            $table->string('tier', 20)->default('free')->index();
            $table->string('price_label', 40)->default('Free');
            $table->string('category', 100);
            $table->string('version', 40)->default('v1.0.0');
            $table->string('aethercp_support', 80)->default('AetherCP 2.x+');
            $table->string('image_path', 255);
            $table->text('description');
            $table->json('highlights')->nullable();
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('aether_themes');
    }
};
