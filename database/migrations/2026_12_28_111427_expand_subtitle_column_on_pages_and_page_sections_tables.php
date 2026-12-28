<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('pages', 'subtitle')) {
            Schema::table('pages', function (Blueprint $table): void {
                $table->text('subtitle')->nullable()->change();
            });
        }

        if (Schema::hasColumn('page_sections', 'subtitle')) {
            Schema::table('page_sections', function (Blueprint $table): void {
                $table->text('subtitle')->nullable()->change();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('pages', 'subtitle')) {
            Schema::table('pages', function (Blueprint $table): void {
                $table->string('subtitle')->nullable()->change();
            });
        }

        if (Schema::hasColumn('page_sections', 'subtitle')) {
            Schema::table('page_sections', function (Blueprint $table): void {
                $table->string('subtitle')->nullable()->change();
            });
        }
    }
};
