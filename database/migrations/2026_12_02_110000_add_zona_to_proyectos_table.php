<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('proyectos', function (Blueprint $table): void {
            $table->string('zona', 32)->nullable()->index()->after('region');
        });

        // Backfill inicial según región existente (editable manualmente desde Filament)
        DB::table('proyectos')
            ->select(['id', 'region'])
            ->whereNull('zona')
            ->orderBy('id')
            ->each(function ($proyecto): void {
                $region = mb_strtolower(trim((string) ($proyecto->region ?? '')));
                if ($region === '') {
                    return;
                }

                $zona = (str_contains($region, 'metropolitana') || str_contains($region, 'santiago') || $region === 'rm')
                    ? 'santiago'
                    : 'sur';

                DB::table('proyectos')
                    ->where('id', $proyecto->id)
                    ->update(['zona' => $zona]);
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('proyectos', function (Blueprint $table): void {
            $table->dropIndex(['zona']);
            $table->dropColumn('zona');
        });
    }
};
