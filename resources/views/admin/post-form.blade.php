@extends('admin.layouts.app')

@section('title', $post ? 'Edit Insight' : 'New Insight')

@section('content')

<div class="card">

    <h2><i class="fas fa-{{ $post ? 'pen' : 'plus' }}"></i> {{ $post ? 'Edit Insight Post' : 'Create Insight Post' }}</h2>

    <form method="POST" enctype="multipart/form-data"
          action="{{ $post ? route('admin.posts.update', $post->id) : route('admin.posts.store') }}">

        @csrf

        @if($post)
        @method('PUT')
        @endif

        <div class="form-grid">

            <div class="form-group full">

                <label>Title</label>

                <input type="text" name="title" value="{{ old('title', $post->title ?? '') }}" placeholder="Post title" required>

            </div>

            <div class="form-group full">

                <label>Excerpt</label>

                <input type="text" name="excerpt" value="{{ old('excerpt', $post->excerpt ?? '') }}" placeholder="Short summary shown on the blog page (optional)">

            </div>

            <div class="form-group full">

                <label>Body</label>

                <textarea name="body" rows="12" placeholder="Write your update, news or article here..." required>{{ old('body', $post->body ?? '') }}</textarea>

            </div>

            <div class="form-group full">

                <label>Cover image</label>

                @if(!empty($post?->image_url))

                <div class="cms-image-preview" style="margin-bottom:12px;">
                    <img src="{{ \App\Support\Cms::imageUrl($post->image_url) }}" alt="Cover image">
                </div>

                @endif

                <input type="file" name="image_file" accept="image/*">

                <p class="muted cms-help">Upload a JPG, PNG, WEBP or GIF (up to 8 MB). Leave empty to keep the current image.</p>

            </div>

            <div class="form-group full">

                <label>Or paste the full image URL (optional)</label>

                <input type="text" name="image_url" value="{{ old('image_url', $post->image_url ?? '') }}" placeholder="https://cdn.example.com/image.jpg">

                <p class="muted cms-help">Use this for images stored in cloud storage or a CDN.</p>

            </div>

            <div class="form-group">

                <label class="form-check">

                    <input type="checkbox" name="published" value="1" {{ old('published', $post->published ?? true) ? 'checked' : '' }}>

                    Published (visible on the website)

                </label>

            </div>

        </div>

        <div style="display:flex;gap:12px;margin-top:6px;">

            <button type="submit" class="btn btn-primary">

                <i class="fas fa-save"></i> {{ $post ? 'Save Changes' : 'Create Post' }}

            </button>

            <a href="{{ route('admin.posts') }}" class="btn btn-outline">Cancel</a>

        </div>

    </form>

</div>

@endsection
