@extends('admin.layouts.app')

@section('title', 'Enquiries')

@section('content')

<div class="card">

    <h2><i class="fas fa-inbox"></i> Enquiries ({{ $contacts->total() }})</h2>

    <form method="GET" action="{{ route('admin.contacts') }}" class="search-bar">

        <input type="text" name="q" value="{{ request('q') }}" placeholder="Search by name, email, organisation or topic...">

        <select name="status" style="padding:10px 14px;border:1.5px solid #e2e8f0;border-radius:9px;font-family:inherit;">
            <option value="">All statuses</option>
            @foreach($statuses as $value => $label)
            <option value="{{ $value }}" {{ request('status') === $value ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>

        <button type="submit" class="btn btn-primary btn-sm">Filter</button>

    </form>

    <div class="table-wrap">

        <table class="admin-table">

            <thead>

                <tr>
                    <th>Name</th>
                    <th>Organisation</th>
                    <th>Type</th>
                    <th>Topic</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th></th>
                </tr>

            </thead>

            <tbody>

                @forelse($contacts as $contact)

                <tr>
                    <td>
                        <strong>{{ $contact->full_name }}</strong><br>
                        <span class="muted">{{ $contact->email }}</span>
                    </td>
                    <td>
                        {{ $contact->organisation ?? '—' }}<br>
                        <span class="muted">{{ $contact->country ?? '' }}</span>
                    </td>
                    <td class="muted">{{ $contact->organisation_type }}</td>
                    <td>{{ $contact->enquiry_topic }}</td>
                    <td>
                        <span class="badge status-{{ $contact->status }}">
                            {{ $statuses[$contact->status] ?? $contact->status }}
                        </span>
                    </td>
                    <td class="muted">{{ $contact->created_at->format('M d, Y') }}</td>
                    <td>
                        <a href="{{ route('admin.contacts.show', $contact->id) }}" class="btn btn-outline btn-sm">
                            <i class="fas fa-eye"></i> View
                        </a>
                        <form method="POST" action="{{ route('admin.contacts.delete', $contact->id) }}" style="display:inline;margin-left:6px;"
                              onsubmit="return confirm('Delete this enquiry permanently?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>

                @empty

                <tr><td colspan="7" class="muted" style="text-align:center;padding:30px;">No enquiries found.</td></tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div class="pagination">{{ $contacts->links() }}</div>

</div>

@endsection
