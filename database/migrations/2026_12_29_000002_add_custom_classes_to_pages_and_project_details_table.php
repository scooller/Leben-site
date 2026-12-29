<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pages', function (Blueprint $table) {
            if (! Schema::hasColumn('pages', 'hero_section_class')) {
                $table->string('hero_section_class', 255)->nullable()->after('hero_video_url');
            }
            if (! Schema::hasColumn('pages', 'hero_image_class')) {
                $table->string('hero_image_class', 255)->nullable()->after('hero_section_class');
            }
        });

        Schema::table('project_details', function (Blueprint $table) {
            if (! Schema::hasColumn('project_details', 'custom_classes')) {
                $table->json('custom_classes')->nullable()->after('carousel_spacing');
            }
        });
    }

    public function down(): void
    {
        Schema::table('pages', function (Blueprint $table) {
            $drop = array_values(array_filter(
                ['hero_section_class', 'hero_image_class'],
                fn (string $col): bool => Schema::hasColumn('pages', $col)
            ));
            if ($drop !== []) {
                $table->dropColumn($drop);
            }
        });

        Schema::table('project_details', function (Blueprint $table) {
            if (Schema::hasColumn('project_details', 'custom_classes')) {
                $table->dropColumn('custom_classes');
            }
        });
    }
};
