@extends('admin.layouts.app')

@section('title', 'Enquiry Detail')

@section('content')

<div style="margin-bottom:18px;">

    <a href="{{ route('admin.contacts') }}" class="detail-link">

        <i class="fas fa-arrow-left"></i> Back to enquiries

    </a>

</div>

<div class="card">

    <h2><i class="fas fa-file-medical"></i> {{ $contact->full_name }}</h2>

    <p class="muted" style="margin-bottom:18px;">

        Received {{ $contact->created_at->format('F j, Y \a\t g:i A') }}
        @if($contact->ip_address) &middot; IP {{ $contact->ip_address }} @endif

    </p>

    <div class="table-wrap">

        <table class="admin-table">

            <tbody>

                @foreach ([
                    'Organisation' => $contact->organisation,
                    'Job Title' => $contact->job_title,
                    'Email' => $contact->email,
                    'Phone' => $contact->phone_number,
                    'Country' => $contact->country,
                    'Organisation Type' => $contact->organisation_type,
                    'Enquiry Topic' => $contact->enquiry_topic,
                    'Facility Size / Capacity' => $contact->facility_size,
                    'Estimated Units' => $contact->estimated_units,
                    'Procurement Timeline' => $contact->procurement_timeline,
                    'Estimated Budget' => $contact->estimated_budget,
                    'Preferred Contact' => $contact->preferred_contact,
                ] as $label => $value)

                <tr>
                    <th style="width:240px;">{{ $label }}</th>
                    <td>{{ $value ?: '—' }}</td>
                </tr>

                @endforeach

                <tr>
                    <th>Marketing Consent</th>
                    <td>
                        @if($contact->marketing_consent)
                        <span class="badge badge-green">Subscribed</span>
                        @else
                        <span class="badge badge-gray">Not opted in</span>
                        @endif
                    </td>
                </tr>

                <tr>
                    <th>Privacy Consent</th>
                    <td>
                        @if($contact->privacy_consent)
                        <span class="badge badge-green">Accepted</span>
                        @else
                        <span class="badge badge-gray">Not accepted</span>
                        @endif
                    </td>
                </tr>

            </tbody>

        </table>

    </div>

</div>

<div class="card">

    <h2><i class="fas fa-comment-dots"></i> Enquiry Details</h2>

    <div style="background:#f8fafc;border-radius:10px;padding:18px;font-size:14px;line-height:1.9;color:#334155;white-space:pre-line;">{{ $contact->project_details }}</div>

</div>

<div class="card">

    <h2><i class="fas fa-list-check"></i> Pipeline Status</h2>

    <p class="muted" style="margin-bottom:14px;">

        Current status:
        <span class="badge status-{{ $contact->status }}">{{ $statuses[$contact->status] ?? $contact->status }}</span>

        @if($contact->handled_at)
        &middot; last updated {{ $contact->handled_at->format('M d, Y') }}
        @endif

    </p>

    <div style="display:flex;gap:12px;align-items:center;flex-wrap:wrap;">

        <form method="POST" action="{{ route('admin.contacts.status', $contact->id) }}" style="display:flex;gap:12px;align-items:center;flex-wrap:wrap;">

            @csrf

            <select name="status" style="padding:10px 14px;border:1.5px solid #e2e8f0;border-radius:9px;font-family:inherit;">

                @foreach($statuses as $value => $label)
                <option value="{{ $value }}" {{ $contact->status === $value ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach

            </select>

            <button type="submit" class="btn btn-primary">

                <i class="fas fa-save"></i> Update Status

            </button>

        </form>

        <a href="mailto:{{ $contact->email }}?subject={{ rawurlencode('Re: your enquiry to '.config('company.name')) }}" class="btn btn-outline">

            <i class="fas fa-reply"></i> Reply by Email

        </a>

    </div>

</div>

<div class="card">

    <h2><i class="fas fa-triangle-exclamation"></i> Danger Zone</h2>

    <form method="POST" action="{{ route('admin.contacts.delete', $contact->id) }}"
          onsubmit="return confirm('Delete this enquiry permanently? This cannot be undone.');">

        @csrf
        @method('DELETE')

        <button type="submit" class="btn btn-danger">

            <i class="fas fa-trash"></i> Delete Enquiry

        </button>

    </form>

</div>

@endsection
