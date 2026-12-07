@extends('admin.layouts.app')

@section('title', 'Pages & Content')

@section('content')

<div style="display:flex;justify-content:space-between;align-items:flex-start;gap:16px;flex-wrap:wrap;margin-bottom:18px;">

    <div>

        <h2 style="font-size:16px;color:#0B2035;"><i class="fas fa-file-lines"></i> Website Pages</h2>

        <p class="muted" style="margin-top:6px;max-width:680px;">
            Edit the copy and images on every page of the website. Changes go live immediately.
            Images can be uploaded from your computer or linked from cloud storage with a full URL.
        </p>

    </div>

</div>

<div class="card">

    <div class="table-wrap">

        <table class="admin-table">

            <thead>

                <tr>
                    <th>Page</th>
                    <th>URL</th>
                    <th>Content blocks</th>
                    <th>Actions</th>
                </tr>

            </thead>

            <tbody>

                @forelse($pages as $page)

                <tr>
                    <td><strong>{{ $page->title }}</strong></td>
                    <td class="muted">{{ $page->slug === 'home' ? '/' : '/'.$page->slug }}</td>
                    <td class="muted">{{ $page->blocks_count }}</td>
                    <td>
                        <a href="{{ route('admin.pages.edit', $page) }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-pen"></i> Edit content
                        </a>
                        <a href="{{ $page->slug === 'home' ? route('home') : url($page->slug) }}" target="_blank"
                            class="btn btn-outline btn-sm" style="margin-left:6px;">
                            <i class="fas fa-eye"></i> View
                        </a>
                    </td>
                </tr>

                @empty

                <tr>
                    <td colspan="4" class="muted">
                        No pages yet. Run <code>php artisan db:seed --class=CmsSeeder</code> to create them.
                    </td>
                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

<div class="card" style="margin-top:18px;">

    <h2><i class="fas fa-circle-info"></i> How content editing works</h2>

    <p class="muted" style="line-height:1.7;">
        Each page is made up of content blocks: headings, paragraphs, images and optional rich text.
        Open a page to edit its blocks, reorder them with the arrow buttons, or add your own block to
        the bottom of the page. Deleting a built-in block clears that copy from the page; blocks you
        add yourself are removed completely. <strong>Restore defaults</strong> brings the original
        content back at any time.
    </p>

</div>

@endsection
