@extends('layouts.app')

@section('title', 'Unsubscribe | '.config('company.name'))

@section('content')
<!--==================================
        UNSUBSCRIBE HERO
===================================-->

<section class="page-hero blog-hero">

    <div class="hero-overlay"></div>

    <div class="container">

        <div class="page-hero-content reveal">

            <span class="page-subtitle">

                EMAIL PREFERENCES

            </span>

            <h1>

                Unsubscribe

            </h1>

            <div class="breadcrumb">

                <a href="{{ route('home') }}">

                    Home

                </a>

                <span>/</span>

                <span>

                    Unsubscribe

                </span>

            </div>

        </div>

    </div>

</section>

<!--==================================
        UNSUBSCRIBE
===================================-->

<section class="privacy-section">

    <div class="container">

        <div class="legal-doc reveal unsubscribe-card">

            @if($unsubscribed ?? false)

            <div class="unsubscribe-icon success">

                <i class="fas fa-circle-check"></i>

            </div>

            <h2 class="legal-title">

                You have been unsubscribed

            </h2>

            <p class="unsubscribe-text">

                <strong>{{ $subscriber->email }}</strong> has been removed from our
                marketing mailing list. You will no longer receive promotional emails,
                newsletters or update digests from us.

            </p>

            <p class="unsubscribe-text">

                We are sorry to see you go. If you change your mind, you can resubscribe
                at any time through our

                <a href="{{ route('contact') }}#enquiry-form">enquiry form</a>

                by ticking the marketing communications box.

            </p>

            <div class="unsubscribe-actions">

                <a href="{{ route('home') }}" class="btn-primary">

                    Back to Home

                    <i class="fas fa-arrow-right"></i>

                </a>

            </div>

            @else

            <div class="unsubscribe-icon">

                <i class="fas fa-envelope-open-text"></i>

            </div>

            <h2 class="legal-title">

                Confirm your unsubscription

            </h2>

            <p class="unsubscribe-text">

                You are about to unsubscribe

                <strong>{{ $subscriber->email }}</strong>

                from marketing communications, updates and announcements
                from {{ config('company.legal_name') }}.

            </p>

            <form method="POST" action="{{ route('unsubscribe.confirm', $subscriber->token) }}" class="unsubscribe-form">

                @csrf

                <button type="submit" class="btn-primary unsubscribe-confirm-btn">

                    <i class="fas fa-envelope-circle-check"></i>

                    Yes, unsubscribe me

                </button>

                <a href="{{ route('home') }}" class="btn-download">

                    No, keep me subscribed

                </a>

            </form>

            @endif

        </div>

    </div>

</section>
@endsection
