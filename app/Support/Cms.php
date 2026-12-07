<?php

namespace App\Support;

use App\Models\Page;
use App\Models\PageBlock;
use Illuminate\Support\Collection;

/**
 * Read-side of the page CMS.
 *
 * Values live in the `page_blocks` table so the client can edit them from the
 * admin area. When a block is missing (fresh install, before seeding, or a
 * deleted built-in block) the original copy from CmsDefaults is used, which
 * keeps the public site working with no database content at all.
 */
class Cms
{
    /** @var array<string, Page|null> */
    protected static array $pages = [];

    /** @var array<string, array<string, PageBlock>> */
    protected static array $blocks = [];

    public static function page(string $slug): ?Page
    {
        if (! array_key_exists($slug, self::$pages)) {
            try {
                self::$pages[$slug] = Page::where('slug', $slug)->first();
            } catch (\Throwable) {
                // The CMS tables may not exist yet (e.g. before `migrate`).
                self::$pages[$slug] = null;
            }
        }

        return self::$pages[$slug];
    }

    /**
     * @return array<string, PageBlock>
     */
    public static function blocks(string $slug): array
    {
        if (! isset(self::$blocks[$slug])) {
            $page = self::page($slug);

            self::$blocks[$slug] = $page
                ? $page->blocks()->get()->keyBy('key')->all()
                : [];
        }

        return self::$blocks[$slug];
    }

    public static function value(string $slug, string $key, string $default = ''): string
    {
        $block = self::blocks($slug)[$key] ?? null;

        // An existing block wins even when its value is empty: clearing a
        // field in the admin area is how a built-in block is hidden.
        if ($block) {
            return (string) $block->value;
        }

        return CmsDefaults::value($slug, $key) ?? $default;
    }

    public static function image(string $slug, string $key, string $default = ''): string
    {
        $value = self::value($slug, $key, $default);

        // Images cannot be "blank" in a layout, so an empty image falls back
        // to the picture the page shipped with.
        if (trim($value) === '') {
            $value = CmsDefaults::value($slug, $key) ?? $default;
        }

        return self::imageUrl($value);
    }

    public static function imageUrl(?string $value): string
    {
        $value = trim((string) $value);

        if ($value === '') {
            return '';
        }

        if (preg_match('#^(https?:)?//#i', $value) || str_starts_with($value, 'data:')) {
            return $value;
        }

        return asset(ltrim($value, '/'));
    }

    /**
     * Blocks created by the client from the admin area. These are rendered in
     * an "Additional content" section at the bottom of the matching page.
     */
    public static function customBlocks(string $slug): Collection
    {
        return collect(self::blocks($slug))
            ->filter(fn ($block) => $block->is_custom)
            ->sortBy([['sort_order', 'asc'], ['id', 'asc']])
            ->values();
    }

    public static function flush(): void
    {
        self::$pages = [];
        self::$blocks = [];
    }
}
