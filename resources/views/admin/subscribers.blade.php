@extends('admin.layouts.app')

@section('title', 'Subscribers')

@section('content')

<div class="card">

    <h2><i class="fas fa-users"></i> Newsletter Subscribers ({{ $subscribers->total() }})</h2>

    <form method="GET" action="{{ route('admin.subscribers') }}" class="search-bar">

        <input type="text" name="q" value="{{ request('q') }}" placeholder="Search by email or name...">

        <select name="status" style="padding:10px 14px;border:1.5px solid #e2e8f0;border-radius:9px;font-family:inherit;">
            <option value="">All statuses</option>
            <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
            <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Unsubscribed</option>
        </select>

        <button type="submit" class="btn btn-primary btn-sm">Filter</button>

    </form>

    <div class="table-wrap">

        <table class="admin-table">

            <thead>

                <tr>
                    <th>Email</th>
                    <th>Name</th>
                    <th>Status</th>
                    <th>Subscribed</th>
                    <th>Unsubscribed</th>
                    <th>Actions</th>
                </tr>

            </thead>

            <tbody>

                @forelse($subscribers as $subscriber)

                <tr>
                    <td><strong>{{ $subscriber->email }}</strong></td>
                    <td>{{ $subscriber->name ?? '—' }}</td>
                    <td>
                        @if($subscriber->is_active)
                        <span class="badge badge-green">Active</span>
                        @else
                        <span class="badge badge-gray">Unsubscribed</span>
                        @endif
                    </td>
                    <td class="muted">{{ $subscriber->created_at->format('M d, Y') }}</td>
                    <td class="muted">{{ $subscriber->unsubscribed_at?->format('M d, Y') ?? '—' }}</td>
                    <td>
                        <form method="POST" action="{{ route('admin.subscribers.toggle', $subscriber->id) }}" style="display:inline;">
                            @csrf
                            <button type="submit" class="btn btn-outline btn-sm">
                                {{ $subscriber->is_active ? 'Unsubscribe' : 'Resubscribe' }}
                            </button>
                        </form>
                        <form method="POST" action="{{ route('admin.subscribers.delete', $subscriber->id) }}" style="display:inline;margin-left:6px;"
                              onsubmit="return confirm('Delete this subscriber permanently?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>

                @empty

                <tr><td colspan="6" class="muted" style="text-align:center;padding:30px;">No subscribers found.</td></tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div class="pagination">{{ $subscribers->links() }}</div>

</div>

@endsection
