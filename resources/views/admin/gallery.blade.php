@extends('admin.layouts.app')

@section('title', 'Equipment Gallery')

@section('content')

<div style="display:flex;justify-content:space-between;align-items:flex-start;gap:16px;flex-wrap:wrap;margin-bottom:18px;">

    <div>

        <h2 style="font-size:16px;color:#0B2035;"><i class="fas fa-images"></i> Equipment Gallery</h2>

        <p class="muted" style="margin-top:6px;max-width:720px;">
            These photographs appear on the public <a href="{{ route('gallery') }}" target="_blank">Gallery page</a>.
            Add the equipment name, the category it belongs to and the picture — upload it from your computer
            or paste the full URL for an image kept in cloud storage. The gallery page copy itself is edited under
            <a href="{{ route('admin.pages') }}">Pages &amp; Content → Equipment Gallery</a>.
        </p>

    </div>

    <a href="{{ route('gallery') }}" target="_blank" class="btn btn-outline btn-sm">
        <i class="fas fa-eye"></i> View gallery
    </a>

</div>

@if($errors->any())

<div class="alert alert-error" style="margin-bottom:16px;">

    <i class="fas fa-circle-exclamation"></i> {{ $errors->first() }}

</div>

@endif

<div class="card">

    <h2><i class="fas fa-plus"></i> Add equipment</h2>

    <form method="POST" action="{{ route('admin.gallery.store') }}" enctype="multipart/form-data">

        @csrf

        <div class="form-grid">

            <div class="form-group">

                <label>Equipment name</label>

                <input type="text" name="title" value="{{ old('title') }}" placeholder="e.g. Multi-Parameter Patient Monitor" required>

            </div>

            <div class="form-group">

                <label>Category</label>

                <input type="text" name="category" list="galleryCategories" value="{{ old('category') }}"
                    placeholder="e.g. Patient Monitoring">

                <datalist id="galleryCategories">

                    @foreach($categories as $category)

                        <option value="{{ $category }}"></option>

                    @endforeach

                </datalist>

                <p class="muted cms-help">Categories become the filter buttons on the gallery page.</p>

            </div>

            <div class="form-group full">

                <label>Short description</label>

                <textarea name="description" rows="3"
                    placeholder="What the equipment does and where it is used.">{{ old('description') }}</textarea>

            </div>

            <div class="form-group full">

                <label>Upload a photo</label>

                <input type="file" name="image_file" accept="image/*">

                <p class="muted cms-help">JPG, PNG, WEBP or GIF, up to 8 MB.</p>

            </div>

            <div class="form-group full">

                <label>Or paste the full image URL</label>

                <input type="text" name="image_url" value="{{ old('image_url') }}"
                    placeholder="https://cdn.example.com/patient-monitor.jpg">

                <p class="muted cms-help">Use this for images stored in cloud storage or a CDN. Upload one or paste a URL — a photo is required.</p>

            </div>

            <div class="form-group">

                <label>Visibility</label>

                <label class="cms-check">

                    <input type="checkbox" name="is_published" value="1" checked>

                    <span>Show on the website</span>

                </label>

            </div>

        </div>

        <button type="submit" class="btn btn-primary">

            <i class="fas fa-plus"></i> Add to gallery

        </button>

    </form>

</div>

<div class="card" style="margin-top:18px;">

    <h2><i class="fas fa-list"></i> Gallery items <span class="muted">{{ $items->count() }}</span></h2>

    @if($items->isEmpty())

        <p class="muted" style="line-height:1.7;">
            No equipment photographs yet. Use the form above to add the first one, or run
            <code>php artisan db:seed --class=GallerySeeder</code> to load the starting set.
        </p>

    @else

    <div class="table-wrap">

        <table class="admin-table">

            <thead>

                <tr>
                    <th style="width:90px;">Photo</th>
                    <th style="min-width:230px;">Equipment</th>
                    <th style="min-width:130px;">Category</th>
                    <th style="width:90px;">Status</th>
                    <th style="width:90px;">Order</th>
                    <th style="width:180px;">Actions</th>
                </tr>

            </thead>

            <tbody>

                @foreach($items as $item)

                <tr>
                    <td>
                        <img src="{{ $item->image_url }}" alt="{{ $item->title }}"
                            style="width:76px;height:56px;object-fit:cover;border-radius:8px;display:block;">
                    </td>
                    <td style="min-width:230px;">
                        <strong>{{ $item->title }}</strong>
                        @if($item->description)
                            <div class="muted" style="font-size:12.5px;margin-top:4px;max-width:280px;">
                                {{ \Illuminate\Support\Str::limit($item->description, 90) }}
                            </div>
                        @endif
                    </td>
                    <td class="muted">{{ $item->category ?: '—' }}</td>
                    <td>
                        <span class="badge {{ $item->is_published ? 'badge-green' : 'badge-gray' }}">
                            {{ $item->is_published ? 'Visible' : 'Hidden' }}
                        </span>
                    </td>
                    <td>
                        <div style="display:flex;gap:6px;">
                            <form method="POST" action="{{ route('admin.gallery.move', $item) }}">
                                @csrf
                                <input type="hidden" name="direction" value="up">
                                <button type="submit" class="btn btn-outline btn-sm" title="Move up"
                                    {{ $loop->first ? 'disabled' : '' }}>
                                    <i class="fas fa-arrow-up"></i>
                                </button>
                            </form>
                            <form method="POST" action="{{ route('admin.gallery.move', $item) }}">
                                @csrf
                                <input type="hidden" name="direction" value="down">
                                <button type="submit" class="btn btn-outline btn-sm" title="Move down"
                                    {{ $loop->last ? 'disabled' : '' }}>
                                    <i class="fas fa-arrow-down"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                    <td style="white-space:nowrap;">
                        <a href="{{ route('admin.gallery.edit', $item) }}" class="btn btn-primary btn-sm" title="Edit {{ $item->title }}">
                            <i class="fas fa-pen"></i>
                        </a>

                        <form method="POST" action="{{ route('admin.gallery.toggle', $item) }}" style="display:inline-block;margin-left:4px;">
                            @csrf
                            <button type="submit" class="btn btn-outline btn-sm"
                                title="{{ $item->is_published ? 'Hide from website' : 'Show on website' }}">
                                <i class="fas fa-{{ $item->is_published ? 'eye-slash' : 'eye' }}"></i>
                            </button>
                        </form>

                        <form method="POST" action="{{ route('admin.gallery.destroy', $item) }}" style="display:inline-block;margin-left:4px;"
                            onsubmit="return confirm('Remove “{{ $item->title }}” from the gallery?');">

                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn btn-outline btn-sm" style="color:#B42318;" title="Delete {{ $item->title }}">
                                <i class="fas fa-trash"></i>
                            </button>

                        </form>
                    </td>
                </tr>

                @endforeach

            </tbody>

        </table>

    </div>

    @endif

</div>

@endsection
