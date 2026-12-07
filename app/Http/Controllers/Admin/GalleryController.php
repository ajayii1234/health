<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GalleryItem;
use App\Support\Media;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class GalleryController extends Controller
{
    public function index()
    {
        return view('admin.gallery', [
            'items' => GalleryItem::ordered()->get(),
            'categories' => GalleryItem::query()
                ->whereNotNull('category')
                ->distinct()
                ->orderBy('category')
                ->pluck('category'),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $this->validateItem($request);

        GalleryItem::create([
            'title' => $validated['title'],
            'category' => $validated['category'] ?? null,
            'description' => $validated['description'] ?? null,
            'image' => $this->resolveImage($request),
            'sort_order' => (int) GalleryItem::max('sort_order') + 1,
            'is_published' => $request->boolean('is_published'),
        ]);

        return back()->with('success', 'Equipment added to the gallery.');
    }

    public function edit(GalleryItem $item)
    {
        return view('admin.gallery-form', [
            'item' => $item,
            'categories' => GalleryItem::query()
                ->whereNotNull('category')
                ->distinct()
                ->orderBy('category')
                ->pluck('category'),
        ]);
    }

    public function update(Request $request, GalleryItem $item)
    {
        $validated = $this->validateItem($request);

        $item->update([
            'title' => $validated['title'],
            'category' => $validated['category'] ?? null,
            'description' => $validated['description'] ?? null,
            'image' => $this->resolveImage($request, $item),
            'is_published' => $request->boolean('is_published'),
        ]);

        return redirect()->route('admin.gallery')->with('success', $item->title.' updated.');
    }

    public function toggle(GalleryItem $item)
    {
        $item->update(['is_published' => ! $item->is_published]);

        return back()->with(
            'success',
            $item->title.($item->is_published ? ' is now visible on the website.' : ' is now hidden from the website.')
        );
    }

    public function move(Request $request, GalleryItem $item)
    {
        $direction = $request->validate(['direction' => ['required', 'in:up,down']])['direction'];
        $items = GalleryItem::ordered()->get()->values();
        $index = $items->search(fn ($candidate) => $candidate->id === $item->id);

        if ($index === false) {
            return back();
        }

        $swapWith = $direction === 'up' ? $index - 1 : $index + 1;

        if (! isset($items[$swapWith])) {
            return back();
        }

        // Normalise first so items added at the same position move predictably.
        foreach ($items as $position => $candidate) {
            $candidate->updateQuietly(['sort_order' => $position + 1]);
        }

        $current = $items[$index];
        $neighbour = $items[$swapWith];
        $currentOrder = $current->sort_order;

        $current->updateQuietly(['sort_order' => $neighbour->sort_order]);
        $neighbour->updateQuietly(['sort_order' => $currentOrder]);

        return back()->with('success', 'Gallery order updated.');
    }

    public function destroy(GalleryItem $item)
    {
        $title = $item->title;
        $item->delete();

        return back()->with('success', $title.' removed from the gallery.');
    }

    /**
     * @return array<string, mixed>
     */
    protected function validateItem(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:1000'],
            'image_url' => ['nullable', 'string', 'max:500'],
            'image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:8192'],
            'is_published' => ['nullable'],
        ]);
    }

    /**
     * Prefer a freshly uploaded file, then the full URL / relative path typed
     * into the form, then whatever the item already had.
     */
    protected function resolveImage(Request $request, ?GalleryItem $item = null): string
    {
        if ($request->hasFile('image_file')) {
            return Media::store($request->file('image_file'), 'gallery');
        }

        $url = trim((string) $request->input('image_url'));

        if ($url !== '') {
            if (! preg_match('#^(https?://|images/|uploads/)#i', $url)) {
                throw ValidationException::withMessages([
                    'image_url' => 'Paste a full URL beginning with http:// or https://, or upload a file.',
                ]);
            }

            return $url;
        }

        if ($item?->image) {
            return $item->image;
        }

        throw ValidationException::withMessages([
            'image_url' => 'Upload an image or paste the full image URL.',
        ]);
    }
}
