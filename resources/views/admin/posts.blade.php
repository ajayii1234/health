@extends('admin.layouts.app')

@section('title', 'Insights')

@section('content')

<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:18px;flex-wrap:wrap;gap:10px;">

    <h2 style="font-size:16px;color:#0B2035;"><i class="fas fa-newspaper"></i> Insights ({{ $posts->total() }})</h2>

    <a href="{{ route('admin.posts.create') }}" class="btn btn-primary">

        <i class="fas fa-plus"></i> New Insight

    </a>

</div>

<div class="card">

    <div class="table-wrap">

        <table class="admin-table">

            <thead>

                <tr>
                    <th>Title</th>
                    <th>Excerpt</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>

            </thead>

            <tbody>

                @forelse($posts as $post)

                <tr>
                    <td><strong>{{ $post->title }}</strong></td>
                    <td class="muted">{{ \Illuminate\Support\Str::limit($post->excerpt ?? '', 60) }}</td>
                    <td>
                        @if($post->published)
                        <span class="badge badge-green">Published</span>
                        @else
                        <span class="badge badge-gray">Draft</span>
                        @endif
                    </td>
                    <td class="muted">{{ $post->created_at->format('M d, Y') }}</td>
                    <td>
                        <a href="{{ route('blog.show', $post->slug) }}" target="_blank" class="btn btn-outline btn-sm">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="{{ route('admin.posts.edit', $post->id) }}" class="btn btn-outline btn-sm" style="margin-left:6px;">
                            <i class="fas fa-pen"></i> Edit
                        </a>
                        <form method="POST" action="{{ route('admin.posts.destroy', $post->id) }}" style="display:inline;margin-left:6px;"
                              onsubmit="return confirm('Delete this post?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>

                @empty

                <tr><td colspan="5" class="muted" style="text-align:center;padding:30px;">No insight posts yet. Create your first post!</td></tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div class="pagination">{{ $posts->links() }}</div>

</div>

@endsection
