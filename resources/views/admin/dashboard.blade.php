@extends('admin.layouts.app')

@section('title', 'Dashboard')

@section('content')

<div class="stat-grid">

    <div class="stat-card">
        <div class="num">{{ $totalContacts }}</div>
        <div class="label">Total Enquiries</div>
        <div class="sub">All time</div>
    </div>

    <div class="stat-card">
        <div class="num">{{ $newContacts }}</div>
        <div class="label">Awaiting Response</div>
        <div class="sub">Status: new</div>
    </div>

    <div class="stat-card">
        <div class="num">{{ $activeSubscribers }}</div>
        <div class="label">Active Subscribers</div>
        <div class="sub">Of {{ $totalSubscribers }} total</div>
    </div>

    <div class="stat-card">
        <div class="num">{{ $totalPosts }}</div>
        <div class="label">Insights</div>
        <div class="sub">Published &amp; draft</div>
    </div>

</div>

<div class="card">

    <h2><i class="fas fa-inbox"></i> Recent Enquiries</h2>

    <div class="table-wrap">

        <table class="admin-table">

            <thead>

                <tr>
                    <th>Name</th>
                    <th>Organisation</th>
                    <th>Topic</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th></th>
                </tr>

            </thead>

            <tbody>

                @forelse($recentContacts as $contact)

                <tr>
                    <td><strong>{{ $contact->full_name }}</strong><br><span class="muted">{{ $contact->email }}</span></td>
                    <td>{{ $contact->organisation ?? '—' }}</td>
                    <td>{{ $contact->enquiry_topic }}</td>
                    <td>
                        <span class="badge status-{{ $contact->status }}">
                            {{ \App\Http\Controllers\Admin\DashboardController::STATUSES[$contact->status] ?? $contact->status }}
                        </span>
                    </td>
                    <td class="muted">{{ $contact->created_at->format('M d, Y') }}</td>
                    <td>
                        <a href="{{ route('admin.contacts.show', $contact->id) }}" class="btn btn-outline btn-sm">
                            <i class="fas fa-eye"></i> View
                        </a>
                    </td>
                </tr>

                @empty

                <tr><td colspan="6" class="muted" style="text-align:center;padding:30px;">No enquiries yet.</td></tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div style="margin-top:14px;">

        <a href="{{ route('admin.contacts') }}" class="detail-link">View all enquiries <i class="fas fa-arrow-right"></i></a>

    </div>

</div>

@if($topTopics->isNotEmpty())

<div class="card">

    <h2><i class="fas fa-chart-simple"></i> What Enquiries Are About</h2>

    <div class="table-wrap">

        <table class="admin-table">

            <thead>

                <tr>
                    <th>Enquiry Topic</th>
                    <th>Enquiries</th>
                </tr>

            </thead>

            <tbody>

                @foreach($topTopics as $topic)

                <tr>
                    <td>{{ $topic->enquiry_topic }}</td>
                    <td><strong>{{ $topic->total }}</strong></td>
                </tr>

                @endforeach

            </tbody>

        </table>

    </div>

</div>

@endif

@endsection
