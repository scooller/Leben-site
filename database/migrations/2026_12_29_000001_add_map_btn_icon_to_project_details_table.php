<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('project_details', function (Blueprint $table) {
            if (! Schema::hasColumn('project_details', 'map_btn_icon')) {
                $table->string('map_btn_icon', 64)->nullable()->after('map_btn_text');
            }
        });
    }

    public function down(): void
    {
        Schema::table('project_details', function (Blueprint $table) {
            if (Schema::hasColumn('project_details', 'map_btn_icon')) {
                $table->dropColumn('map_btn_icon');
            }
        });
    }
};
