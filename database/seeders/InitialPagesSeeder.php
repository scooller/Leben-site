<?php

namespace Database\Seeders;

use App\Models\Page;
use App\Models\PageSection;
use Illuminate\Database\Seeder;

class InitialPagesSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            HomePageSeeder::class,
            NosotrosPageSeeder::class,
            InformacionEmpresaPageSeeder::class,
            ProcesoReservaPageSeeder::class,
            BasesLegalesPageSeeder::class,
            TrabajaEnLebenPageSeeder::class,
            BrokersPageSeeder::class,
            InvestPageSeeder::class,
            CookiesPageSeeder::class,
        ]);
    }

    public static function seedPage(array $pData): Page
    {
        $sections = $pData['sections'] ?? [];
        $pruneObsolete = (bool) ($pData['prune_obsolete_sections'] ?? false);
        unset($pData['sections'], $pData['prune_obsolete_sections']);

        $page = Page::updateOrCreate(['slug' => $pData['slug']], $pData);

        if ($pruneObsolete) {
            $activeKeys = array_column($sections, 'section_key');
            PageSection::query()
                ->where('page_id', $page->id)
                ->whereNotIn('section_key', $activeKeys)
                ->delete();
        }

        foreach ($sections as $sData) {
            if (empty($sData['content']) && ! empty($sData['data'])) {
                $d = $sData['data'];
                if (! empty($d['content'])) {
                    $sData['content'] = (string) $d['content'];
                } elseif (! empty($d['description'])) {
                    $sData['content'] = '<p>'.nl2br(e($d['description'])).'</p>';
                } elseif (! empty($d['text'])) {
                    $sData['content'] = '<p>'.nl2br(e($d['text'])).'</p>';
                } elseif (! empty($d['disclaimer'])) {
                    $sData['content'] = '<p>'.nl2br(e($d['disclaimer'])).'</p>';
                } elseif (! empty($d['paragraphs']) && is_array($d['paragraphs'])) {
                    $sData['content'] = implode("\n", array_map(fn ($p) => '<p>'.$p.'</p>', $d['paragraphs']));
                }
            }

            PageSection::updateOrCreate(
                [
                    'page_id' => $page->id,
                    'section_key' => $sData['section_key'],
                ],
                $sData
            );
        }

        return $page;
    }
}
