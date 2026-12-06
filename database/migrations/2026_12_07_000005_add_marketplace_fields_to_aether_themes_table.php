<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('aether_themes', function (Blueprint $table) {
            $table->unsignedInteger('price_cents')->default(0)->after('price_label');
            $table->string('currency', 3)->default('USD')->after('price_cents');
            $table->string('package_disk', 40)->default('local')->after('image_path');
            $table->string('package_path', 255)->nullable()->after('package_disk');
            $table->text('install_instructions')->nullable()->after('description');
            $table->text('update_notes')->nullable()->after('install_instructions');
            $table->unsignedSmallInteger('allowed_installations')->default(1)->after('update_notes');
        });
    }

    public function down(): void
    {
        Schema::table('aether_themes', function (Blueprint $table) {
            $table->dropColumn([
                'price_cents',
                'currency',
                'package_disk',
                'package_path',
                'install_instructions',
                'update_notes',
                'allowed_installations',
            ]);
        });
    }
};
