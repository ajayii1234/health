@extends('admin.layouts.app')

@section('title', 'Newsletter')

@section('content')

<div class="newsletter-note">

    <i class="fas fa-circle-info"></i>

    You are about to send an email to

    <strong>{{ $activeSubscribers }} active subscriber(s)</strong>.

    Every email automatically includes an <strong>unsubscribe link</strong> so
    subscribers can opt out at any time, as required by law.

</div>

<div class="card">

    <h2><i class="fas fa-paper-plane"></i> Compose Newsletter</h2>

    <form method="POST" action="{{ route('admin.newsletter.send') }}">

        @csrf

        <div class="form-group">

            <label>Subject</label>

            <input type="text" name="subject" placeholder="e.g. New Monitoring Guidance - October 2026" required>

        </div>

        <div class="form-group">

            <label>Message</label>

            <textarea name="message" rows="10" placeholder="Write your promotional update or news here..." required></textarea>

        </div>

        <div class="form-group" style="display:flex;gap:12px;align-items:center;">

            <button type="submit" class="btn btn-primary">

                <i class="fas fa-paper-plane"></i> Send to {{ $activeSubscribers }} subscriber(s)

            </button>

            <span class="muted">Emails are sent one by one; this may take a moment.</span>

        </div>

    </form>

</div>

@if($posts->isNotEmpty())

<div class="card">

    <h2><i class="fas fa-newspaper"></i> Send a Insight Post as an Update</h2>

    <p class="muted" style="margin-bottom:14px;">Choose a published blog post to email to all active subscribers.</p>

    <div class="table-wrap">

        <table class="admin-table">

            <thead>

                <tr>
                    <th>Title</th>
                    <th>Published</th>
                    <th>Date</th>
                    <th></th>
                </tr>

            </thead>

            <tbody>

                @foreach($posts as $post)

                <tr>
                    <td><strong>{{ $post->title }}</strong></td>
                    <td>
                        @if($post->published)
                        <span class="badge badge-green">Published</span>
                        @else
                        <span class="badge badge-gray">Draft</span>
                        @endif
                    </td>
                    <td class="muted">{{ $post->created_at->format('M d, Y') }}</td>
                    <td>
                        <form method="POST" action="{{ route('admin.posts.send', $post->id) }}"
                              onsubmit="return confirm('Send this post as an email update to all active subscribers?');">
                            @csrf
                            <button type="submit" class="btn btn-outline btn-sm">
                                <i class="fas fa-paper-plane"></i> Send as Email
                            </button>
                        </form>
                    </td>
                </tr>

                @endforeach

            </tbody>

        </table>

    </div>

</div>

@endif

@endsection
