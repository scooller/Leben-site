<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pages', function (Blueprint $table): void {
            $table->foreignId('hero_mobile_image_id')
                ->nullable()
                ->after('hero_image_url')
                ->constrained('curator')
                ->nullOnDelete();
            $table->string('hero_mobile_image_url', 500)
                ->nullable()
                ->after('hero_mobile_image_id');
        });
    }

    public function down(): void
    {
        Schema::table('pages', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('hero_mobile_image_id');
            $table->dropColumn('hero_mobile_image_url');
        });
    }
};
