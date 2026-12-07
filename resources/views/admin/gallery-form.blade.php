@extends('admin.layouts.app')

@section('title', 'Edit — '.$item->title)

@section('content')

<div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:18px;">

    <a href="{{ route('admin.gallery') }}" class="btn btn-outline btn-sm">
        <i class="fas fa-arrow-left"></i> All gallery items
    </a>

    <form method="POST" action="{{ route('admin.gallery.toggle', $item) }}">

        @csrf

        <button type="submit" class="btn btn-outline btn-sm">
            <i class="fas fa-{{ $item->is_published ? 'eye-slash' : 'eye' }}"></i>
            {{ $item->is_published ? 'Hide from website' : 'Show on website' }}
        </button>

    </form>

</div>

@if($errors->any())

<div class="alert alert-error" style="margin-bottom:16px;">

    <i class="fas fa-circle-exclamation"></i> {{ $errors->first() }}

</div>

@endif

<div class="card">

    <h2><i class="fas fa-pen"></i> {{ $item->title }}</h2>

    <form method="POST" action="{{ route('admin.gallery.update', $item) }}" enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <div class="form-grid">

            <div class="form-group">

                <label>Equipment name</label>

                <input type="text" name="title" value="{{ old('title', $item->title) }}" required>

            </div>

            <div class="form-group">

                <label>Category</label>

                <input type="text" name="category" list="galleryCategories"
                    value="{{ old('category', $item->category) }}" placeholder="e.g. Diagnostic Imaging">

                <datalist id="galleryCategories">

                    @foreach($categories as $category)

                        <option value="{{ $category }}"></option>

                    @endforeach

                </datalist>

            </div>

            <div class="form-group full">

                <label>Short description</label>

                <textarea name="description" rows="4">{{ old('description', $item->description) }}</textarea>

            </div>

            <div class="form-group full">

                <label>Current photo</label>

                <div class="cms-image-preview">

                    <img src="{{ $item->image_url }}" alt="{{ $item->title }}">

                </div>

            </div>

            <div class="form-group full">

                <label>Upload a replacement photo</label>

                <input type="file" name="image_file" accept="image/*">

                <p class="muted cms-help">JPG, PNG, WEBP or GIF, up to 8 MB. Leave empty to keep the current photo.</p>

            </div>

            <div class="form-group full">

                <label>Or use a full image URL</label>

                <input type="text" name="image_url" value="{{ old('image_url', $item->image) }}"
                    placeholder="https://cdn.example.com/patient-monitor.jpg">

                <p class="muted cms-help">
                    Store the picture in cloud storage and paste its full URL here. Uploading a file takes
                    priority over this field.
                </p>

            </div>

            <div class="form-group">

                <label>Visibility</label>

                <label class="cms-check">

                    <input type="checkbox" name="is_published" value="1" {{ $item->is_published ? 'checked' : '' }}>

                    <span>Show on the website</span>

                </label>

            </div>

        </div>

        <div style="display:flex;gap:10px;flex-wrap:wrap;">

            <button type="submit" class="btn btn-primary">

                <i class="fas fa-save"></i> Save changes

            </button>

            <a href="{{ route('admin.gallery') }}" class="btn btn-outline">Cancel</a>

        </div>

    </form>

</div>

<div class="card" style="margin-top:18px;">

    <h2><i class="fas fa-triangle-exclamation"></i> Remove this item</h2>

    <p class="muted" style="line-height:1.7;">

        Deleting removes the equipment from the public gallery. Uploaded files stay in
        <code>public/uploads/gallery</code> if you need them again.

    </p>

    <form method="POST" action="{{ route('admin.gallery.destroy', $item) }}"
        onsubmit="return confirm('Remove “{{ $item->title }}” from the gallery?');">

        @csrf
        @method('DELETE')

        <button type="submit" class="btn btn-outline" style="color:#B42318;border-color:#F4C7C3;">

            <i class="fas fa-trash"></i> Delete “{{ $item->title }}”

        </button>

    </form>

</div>

@endsection
