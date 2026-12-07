<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\PageBlock;
use App\Support\Cms;
use App\Support\Media;
use Database\Seeders\CmsSeeder;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PageController extends Controller
{
    public function index()
    {
        $pages = Page::withCount('blocks')->orderBy('sort_order')->orderBy('id')->get();

        return view('admin.pages', [
            'pages' => $pages,
            'blockCount' => PageBlock::count(),
        ]);
    }

    public function edit(Page $page)
    {
        $blocks = $page->blocks()->get();

        return view('admin.page-edit', [
            'page' => $page,
            'blocks' => $blocks,
            'groups' => $blocks->groupBy(fn ($block) => $block->group ?: 'Content')
                ->sortBy(fn ($group) => $group->first()->sort_order),
        ]);
    }

    public function updatePage(Request $request, Page $page)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:500'],
        ]);

        $page->update($validated);

        return back()->with('success', 'Page details updated.');
    }

    public function storeBlock(Request $request, Page $page)
    {
        $validated = $request->validate([
            'label' => ['required', 'string', 'max:255'],
            'type' => ['required', 'string', 'in:'.implode(',', array_keys(PageBlock::TYPES))],
            'value' => ['nullable', 'string'],
            'image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:8192'],
        ]);

        $type = $validated['type'];
        $value = $validated['value'] ?? null;

        if ($type === 'image') {
            if ($request->hasFile('image_file')) {
                $value = Media::store($request->file('image_file'), 'cms');
            } else {
                $this->validateImageValue($value);
            }
        }

        if ($type !== 'image' && $value === null) {
            throw ValidationException::withMessages(['value' => 'Enter the content for this block.']);
        }

        $key = $this->uniqueKey($page, $validated['label']);
        $sort = (int) $page->blocks()->max('sort_order') + 1;

        $page->blocks()->create([
            'key' => $key,
            'label' => $validated['label'],
            'type' => $type,
            'group' => 'Additional content',
            'value' => $value,
            'sort_order' => $sort,
            'is_custom' => true,
        ]);

        Cms::flush();

        return back()->with('success', 'Content block added to the page.');
    }

    public function updateBlock(Request $request, Page $page, PageBlock $block)
    {
        $this->ensureBlockBelongsToPage($page, $block);

        $validated = $request->validate([
            'label' => ['required', 'string', 'max:255'],
            'type' => ['required', 'string', 'in:'.implode(',', array_keys(PageBlock::TYPES))],
            'value' => ['nullable', 'string'],
            'image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:8192'],
            'group' => ['nullable', 'string', 'max:255'],
        ]);

        $data = [
            'label' => $validated['label'],
            'type' => $validated['type'],
            'group' => $validated['group'] ?? $block->group,
        ];

        if ($validated['type'] === 'image') {
            if ($request->hasFile('image_file')) {
                $data['value'] = Media::store($request->file('image_file'), 'cms');
            } elseif ($request->boolean('remove_image')) {
                $data['value'] = '';
            } elseif ($request->filled('value') && $request->input('value') !== $block->value) {
                $this->validateImageValue($request->input('value'));
                $data['value'] = trim($request->input('value'));
            }
        } else {
            $data['value'] = $request->input('value');
        }

        $block->update($data);

        return back()->with('success', $block->label.' updated.');
    }

    public function destroyBlock(Page $page, PageBlock $block)
    {
        $this->ensureBlockBelongsToPage($page, $block);

        $label = $block->label;

        // Built-in blocks stay in the editor (so they can be filled in again),
        // but their copy is cleared from the page. Blocks the client added can
        // be removed completely.
        if (! $block->is_custom) {
            $block->update(['value' => '']);

            return back()->with('success', $label.' cleared from the page.');
        }

        $block->delete();

        return back()->with('success', $label.' deleted.');
    }

    public function moveBlock(Request $request, Page $page, PageBlock $block)
    {
        $this->ensureBlockBelongsToPage($page, $block);

        $direction = $request->validate(['direction' => ['required', 'in:up,down']])['direction'];
        $blocks = $page->blocks()->get()->values();
        $index = $blocks->search(fn ($item) => $item->id === $block->id);

        if ($index === false) {
            return back();
        }

        $swapWith = $direction === 'up' ? $index - 1 : $index + 1;

        if (! isset($blocks[$swapWith])) {
            return back();
        }

        // Normalise the order first so blocks added at the same position move
        // predictably, then swap the two positions.
        foreach ($blocks as $position => $item) {
            $item->updateQuietly(['sort_order' => $position + 1]);
        }

        $current = $blocks[$index];
        $neighbour = $blocks[$swapWith];
        $currentOrder = $current->sort_order;

        $current->updateQuietly(['sort_order' => $neighbour->sort_order]);
        $neighbour->updateQuietly(['sort_order' => $currentOrder]);

        Cms::flush();

        return back()->with('success', 'Block order updated.');
    }

    public function restore(Page $page)
    {
        CmsSeeder::restore($page);

        return back()->with('success', 'Default content restored for this page. Content you added yourself is untouched.');
    }

    protected function ensureBlockBelongsToPage(Page $page, PageBlock $block): void
    {
        abort_unless($block->page_id === $page->id, 404);
    }

    protected function uniqueKey(Page $page, string $label): string
    {
        $base = Str::slug($label) ?: 'content-block';
        $base = Str::limit($base, 80, '');
        $key = $base;
        $suffix = 2;

        while ($page->blocks()->where('key', $key)->exists()) {
            $key = $base.'-'.$suffix++;
        }

        return $key;
    }

    protected function validateImageValue(?string $value): void
    {
        if ($value === null || trim($value) === '') {
            throw ValidationException::withMessages([
                'value' => 'Upload an image or paste the full image URL.',
            ]);
        }

        $value = trim($value);

        if (! preg_match('#^(https?://|images/|uploads/)#i', $value)) {
            throw ValidationException::withMessages([
                'value' => 'Paste a full URL beginning with http:// or https://, or upload a file.',
            ]);
        }
    }
}
