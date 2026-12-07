<?php

namespace Database\Seeders;

use App\Models\Page;
use App\Models\PageBlock;
use App\Support\Cms;
use App\Support\CmsDefaults;
use Illuminate\Database\Seeder;

class CmsSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedAll();
    }

    /**
     * Create the pages and blocks that do not exist yet. Existing values are
     * left untouched so re-running the seeder never wipes client edits.
     */
    public function seedAll(): void
    {
        foreach (CmsDefaults::pages() as $slug => $definition) {
            $page = Page::firstOrCreate(
                ['slug' => $slug],
                [
                    'title' => $definition['title'],
                    'meta_title' => $definition['meta_title'] ?? null,
                    'meta_description' => $definition['meta_description'] ?? null,
                    'sort_order' => $definition['sort'] ?? 0,
                ]
            );

            $this->seedBlocks($page, $definition, false);
        }

        Cms::flush();
    }

    /**
     * Restore a single page to the content it shipped with. Used by the admin
     * "Restore defaults" action.
     */
    public static function restore(Page $page): void
    {
        $definition = CmsDefaults::page($page->slug);

        if (! $definition) {
            return;
        }

        $page->update([
            'title' => $definition['title'],
            'meta_title' => $definition['meta_title'] ?? null,
            'meta_description' => $definition['meta_description'] ?? null,
        ]);

        (new self)->seedBlocks($page, $definition, true);

        Cms::flush();
    }

    protected function seedBlocks(Page $page, array $definition, bool $force): void
    {
        foreach ($definition['blocks'] as $index => $block) {
            $values = [
                'label' => $block['label'],
                'type' => $block['type'],
                'group' => $block['group'] ?? null,
                'sort_order' => $index + 1,
                'is_custom' => false,
            ];

            if ($force) {
                $values['value'] = $block['value'];
            }

            PageBlock::firstOrCreate(
                ['page_id' => $page->id, 'key' => $block['key']],
                $values + ['value' => $block['value']]
            );

            if ($force) {
                PageBlock::where('page_id', $page->id)
                    ->where('key', $block['key'])
                    ->update([
                        'label' => $block['label'],
                        'type' => $block['type'],
                        'group' => $block['group'] ?? null,
                        'value' => $block['value'],
                        'sort_order' => $index + 1,
                        'is_custom' => false,
                    ]);
            }
        }
    }
}
