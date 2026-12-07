@extends('admin.layouts.app')

@section('title', 'Edit — '.$page->title)

@section('content')

<div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:18px;">

    <div>

        <a href="{{ route('admin.pages') }}" class="btn btn-outline btn-sm">
            <i class="fas fa-arrow-left"></i> All pages
        </a>

    </div>

    <div style="display:flex;gap:8px;flex-wrap:wrap;">

        <a href="{{ $page->slug === 'home' ? route('home') : url($page->slug) }}" target="_blank" class="btn btn-outline btn-sm">
            <i class="fas fa-eye"></i> View page
        </a>

        <form method="POST" action="{{ route('admin.pages.restore', $page) }}"
            onsubmit="return confirm('Restore the original content for this page? Your saved changes to built-in blocks will be replaced. Content blocks you added yourself stay on the page.');">

            @csrf

            <button type="submit" class="btn btn-outline btn-sm">
                <i class="fas fa-rotate-left"></i> Restore defaults
            </button>

        </form>

    </div>

</div>

<div class="card">

    <h2><i class="fas fa-circle-info"></i> Page details</h2>

    <form method="POST" action="{{ route('admin.pages.update', $page) }}">

        @csrf
        @method('PUT')

        <div class="form-grid">

            <div class="form-group">

                <label>Page name</label>

                <input type="text" name="title" value="{{ old('title', $page->title) }}" required>

            </div>

            <div class="form-group">

                <label>Browser tab title (SEO)</label>

                <input type="text" name="meta_title" value="{{ old('meta_title', $page->meta_title) }}">

            </div>

            <div class="form-group full">

                <label>Meta description (SEO)</label>

                <input type="text" name="meta_description" value="{{ old('meta_description', $page->meta_description) }}">

            </div>

        </div>

        <button type="submit" class="btn btn-primary">
            <i class="fas fa-save"></i> Save page details
        </button>

    </form>

</div>

@if($errors->any())

<div class="alert alert-error" style="margin-top:16px;">

    <i class="fas fa-circle-exclamation"></i>
    {{ $errors->first() }}

</div>

@endif

@foreach($groups as $group => $groupBlocks)

<div class="cms-group">

    <h2 class="cms-group-title">

        <i class="fas fa-layer-group"></i> {{ $group }}

        <span class="muted">{{ $groupBlocks->count() }}</span>

    </h2>

    @foreach($groupBlocks as $block)

    <div class="card cms-block">

        <div class="cms-block-head">

            <div>

                <strong>{{ $block->label }}</strong>

                <span class="badge {{ $block->is_custom ? 'badge-green' : 'badge-gray' }}">
                    {{ $block->is_custom ? 'Custom' : 'Built-in' }}
                </span>

                <div class="muted cms-key">Key: {{ $block->key }} · {{ \App\Models\PageBlock::TYPES[$block->type] ?? $block->type }}</div>

            </div>

            <div class="cms-block-tools">

                <form method="POST" action="{{ route('admin.pages.blocks.move', [$page, $block]) }}">

                    @csrf

                    <input type="hidden" name="direction" value="up">

                    <button type="submit" class="btn btn-outline btn-sm" title="Move up">
                        <i class="fas fa-arrow-up"></i>
                    </button>

                </form>

                <form method="POST" action="{{ route('admin.pages.blocks.move', [$page, $block]) }}">

                    @csrf

                    <input type="hidden" name="direction" value="down">

                    <button type="submit" class="btn btn-outline btn-sm" title="Move down">
                        <i class="fas fa-arrow-down"></i>
                    </button>

                </form>

                <form method="POST" action="{{ route('admin.pages.blocks.destroy', [$page, $block]) }}"
                    onsubmit="return confirm('Delete this content block?');">

                    @csrf
                    @method('DELETE')

                    <button type="submit" class="btn btn-danger btn-sm" title="{{ $block->is_custom ? 'Delete block' : 'Clear content' }}">
                        <i class="fas fa-trash"></i>
                    </button>

                </form>

            </div>

        </div>

        <form method="POST" action="{{ route('admin.pages.blocks.update', [$page, $block]) }}"
            enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <input type="hidden" name="group" value="{{ $block->group }}">

            <div class="form-grid">

                <div class="form-group">

                    <label>Label (shown in the admin area only)</label>

                    <input type="text" name="label" value="{{ old('label', $block->label) }}" required>

                </div>

                <div class="form-group">

                    <label>Type</label>

                    <input type="text" value="{{ \App\Models\PageBlock::TYPES[$block->type] ?? $block->type }}" disabled>

                    <input type="hidden" name="type" value="{{ $block->type }}">

                </div>

                @if($block->type === 'image')

                <div class="form-group full">

                    <label>Current image</label>

                    @php($preview = \App\Support\Cms::imageUrl($block->value))

                    @if($preview)

                    <div class="cms-image-preview">

                        <img src="{{ $preview }}" alt="{{ $block->label }}">

                    </div>

                    @else

                    <p class="muted">No image set.</p>

                    @endif

                </div>

                <div class="form-group">

                    <label>Upload an image</label>

                    <input type="file" name="image_file" accept="image/*">

                    <p class="muted cms-help">JPG, PNG, WEBP or GIF, up to 8 MB.</p>

                </div>

                <div class="form-group">

                    <label>Or paste the full image URL</label>

                    <input type="text" name="value" value="{{ old('value', $block->value) }}"
                        placeholder="https://cdn.example.com/image.jpg">

                    <p class="muted cms-help">Use this for images stored in cloud storage or a CDN.</p>

                </div>

                @if($preview)

                <div class="form-group full">

                    <label class="form-check">

                        <input type="checkbox" name="remove_image" value="1">

                        Remove this image (the built-in picture will show again)

                    </label>

                </div>

                @endif

                @else

                <div class="form-group full">

                    <label>Content</label>

                    @if($block->type === 'text')

                    <input type="text" name="value" value="{{ old('value', $block->value) }}" maxlength="500">

                    @else

                    <textarea name="value" rows="{{ $block->type === 'html' ? 10 : 5 }}">{{ old('value', $block->value) }}</textarea>

                    @endif

                    @if($block->type === 'textarea')

                    <p class="muted cms-help">Line breaks are kept exactly as you type them.</p>

                    @elseif($block->type === 'html')

                    <p class="muted cms-help">HTML is allowed here, for example &lt;strong&gt;bold&lt;/strong&gt; or a link.</p>

                    @endif

                </div>

                @endif

            </div>

            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Save block
            </button>

        </form>

    </div>

    @endforeach

</div>

@endforeach

<div class="card" style="margin-top:24px;">

    <h2><i class="fas fa-plus"></i> Add new content to “{{ $page->title }}”</h2>

    <p class="muted" style="margin-bottom:16px;">
        New blocks are added to an additional-content section at the bottom of the page.
        Use them for announcements, new sections, photos or extra copy.
    </p>

    <form method="POST" action="{{ route('admin.pages.blocks.store', $page) }}" enctype="multipart/form-data">

        @csrf

        <div class="form-grid">

            <div class="form-group">

                <label>Label</label>

                <input type="text" name="label" value="{{ old('label') }}" placeholder="e.g. New clinic opening" required>

            </div>

            <div class="form-group">

                <label>Type</label>

                <select name="type" id="new-block-type">

                    @foreach(\App\Models\PageBlock::TYPES as $type => $typeLabel)

                    <option value="{{ $type }}" {{ old('type') === $type ? 'selected' : '' }}>{{ $typeLabel }}</option>

                    @endforeach

                </select>

            </div>

            <div class="form-group full">

                <label>Image (for image blocks)</label>

                <input type="file" name="image_file" accept="image/*">

                <p class="muted cms-help">Or leave this empty and use the full URL field below. For text blocks, ignore this field.</p>

            </div>

            <div class="form-group full">

                <label>Text / full image URL</label>

                <textarea name="value" rows="4" placeholder="Write your content, or paste https://... for an image">{{ old('value') }}</textarea>

            </div>

        </div>

        <button type="submit" class="btn btn-primary">
            <i class="fas fa-plus"></i> Add content block
        </button>

    </form>

</div>

@endsection
