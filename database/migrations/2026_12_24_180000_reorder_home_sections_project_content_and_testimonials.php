<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $pageId = DB::table('pages')->where('slug', 'home')->value('id');

        if (! $pageId) {
            return;
        }

        $sections = DB::table('page_sections')->where('page_id', $pageId);

        (clone $sections)
            ->whereIn('section_key', ['videos_obras', 'proyects_content'])
            ->update(['section_key' => 'project_content']);

        if (! (clone $sections)->where('section_key', 'testimonials')->exists()) {
            $after = (int) (clone $sections)->where('section_key', 'diferenciadores')->value('sort_order');

            (clone $sections)->where('sort_order', '>', $after)->increment('sort_order');

            DB::table('page_sections')->insert([
                'page_id' => $pageId,
                'section_key' => 'testimonials',
                'title' => 'Testimonios',
                'type' => 'custom',
                'sort_order' => $after + 1,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        Cache::forget('page_home');
    }

    public function down(): void
    {
        $pageId = DB::table('pages')->where('slug', 'home')->value('id');

        if ($pageId) {
            DB::table('page_sections')
                ->where('page_id', $pageId)
                ->where('section_key', 'testimonials')
                ->delete();

            Cache::forget('page_home');
        }
    }
};
