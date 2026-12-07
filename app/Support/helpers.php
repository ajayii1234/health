<?php

use App\Support\Cms;

if (! function_exists('cms')) {
    /**
     * Read an editable content block for a page, falling back to the copy the
     * site shipped with when the block has not been seeded or was cleared.
     */
    function cms(string $page, string $key, string $default = ''): string
    {
        return Cms::value($page, $key, $default);
    }
}

if (! function_exists('cms_image')) {
    /**
     * Resolve an editable image block to a usable URL. Stored values may be a
     * relative upload path or a full URL (e.g. an object-storage URL).
     */
    function cms_image(string $page, string $key, string $default = ''): string
    {
        return Cms::image($page, $key, $default);
    }
}

if (! function_exists('cms_blocks')) {
    function cms_blocks(string $page)
    {
        return Cms::customBlocks($page);
    }
}
