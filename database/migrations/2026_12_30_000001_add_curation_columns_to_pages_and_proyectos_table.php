<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pages', function (Blueprint $table): void {
            if (! Schema::hasColumn('pages', 'hero_image_curation')) {
                $table->string('hero_image_curation', 100)->nullable()->after('hero_image_id');
            }
            if (! Schema::hasColumn('pages', 'hero_mobile_image_curation')) {
                $table->string('hero_mobile_image_curation', 100)->nullable()->after('hero_mobile_image_id');
            }
        });

        Schema::table('proyectos', function (Blueprint $table): void {
            if (! Schema::hasColumn('proyectos', 'project_image_curation')) {
                $table->string('project_image_curation', 100)->nullable()->after('project_image_id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('pages', function (Blueprint $table): void {
            $cols = array_values(array_filter(
                ['hero_image_curation', 'hero_mobile_image_curation'],
                static fn (string $c): bool => Schema::hasColumn('pages', $c),
            ));
            if ($cols !== []) {
                $table->dropColumn($cols);
            }
        });

        Schema::table('proyectos', function (Blueprint $table): void {
            if (Schema::hasColumn('proyectos', 'project_image_curation')) {
                $table->dropColumn('project_image_curation');
            }
        });
    }
};
