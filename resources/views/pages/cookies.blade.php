@extends('layouts.app')

@section('title', 'Cookie Notice | '.config('company.short_name'))

@section('content')
<!--==================================
        COOKIE HERO
===================================-->

<section class="page-hero blog-hero" style="background-image:url('{{ cms_image('cookies', 'hero_image') }}');background-size:cover;background-position:center;">

    <div class="hero-overlay"></div>

    <div class="container">

        <div class="page-hero-content reveal">

            <span class="page-subtitle">

                {!! cms('cookies', 'hero_subtitle') !!}

            </span>

            <h1>

                {!! cms('cookies', 'hero_title') !!}

            </h1>

            <p>

                {!! nl2br(e(cms('cookies', 'hero_text'))) !!}

            </p>

            <div class="breadcrumb">

                <a href="{{ route('home') }}">

                    Home

                </a>

                <span>/</span>

                <span>

                    Cookie Notice

                </span>

            </div>

        </div>

    </div>

</section>

<!--==================================
        COOKIE NOTICE
===================================-->

<section class="privacy-section">

    <div class="container">

        <div class="legal-doc reveal">

            <h2 class="legal-title">{{ strtoupper(config('company.legal_name')) }}</h2>

            <h3 class="legal-subtitle">COOKIE NOTICE</h3>

            <p class="legal-date">{!! cms('cookies', 'legal_date') !!}</p>

            @if(trim(cms('cookies', 'legal_body_override')) !== '')

            <div class="legal-clause">{!! cms('cookies', 'legal_body_override') !!}</div>

            @else

            <div class="legal-clause">
                <h4>1. What Cookies Are</h4>
                <p>Cookies are small text files placed on your device when you visit a website. They help the website function, keep it secure, remember your preferences and &mdash; where you allow it &mdash; help us understand how the site is used so we can improve it.</p>
            </div>

            <div class="legal-clause">
                <h4>2. Cookies We Use</h4>
                <p><strong>Essential cookies</strong> are required for the website to operate, including security and session management (for example, protecting forms from cross-site request forgery). These cannot be switched off. <strong>Analytics cookies</strong> help us understand which pages are visited and how visitors move through the site. <strong>Preference cookies</strong> remember choices you make, such as your cookie selections. <strong>Marketing cookies</strong> would be used to measure campaign performance; we only use them where you have consented.</p>
            </div>

            <div class="legal-clause">
                <h4>3. Consent</h4>
                <p>Non-essential cookies are only set after you give consent. On your first visit you can Accept All, Reject Non-Essential Cookies or Manage Preferences. Your choice is stored on your device and can be changed at any time using the controls below.</p>
            </div>

            <div class="cookie-choice-box">

                <h4>Your Cookie Choices</h4>

                <p>
                    Choose how this website uses cookies. Your selection is
                    stored on this device and you can change it at any time.
                </p>

                <div class="cookie-choice-buttons">

                    <button type="button" class="cookie-btn cookie-btn-primary" onclick="EMCookieConsent.acceptAll()">
                        <i class="fas fa-check"></i>
                        Accept All
                    </button>

                    <button type="button" class="cookie-btn" onclick="EMCookieConsent.rejectAll()">
                        Reject Non-Essential Cookies
                    </button>

                    <button type="button" class="cookie-btn cookie-btn-link" onclick="EMCookieConsent.openManager()">
                        <i class="fas fa-sliders"></i>
                        Manage Preferences
                    </button>

                </div>

            </div>

            <div class="legal-clause">
                <h4>4. Browser Controls</h4>
                <p>You can also delete or block cookies through your browser settings. Blocking essential cookies may prevent parts of this website, such as forms, from working correctly.</p>
            </div>

            <div class="legal-clause">
                <h4>5. Related Notices</h4>
                <p>Our <a href="{{ route('privacy') }}">Privacy Notice</a> explains how personal information collected through the website is handled, and our <a href="{{ route('terms') }}">Terms &amp; Conditions</a> set out the basis on which you may use this website.</p>
            </div>

            <div class="legal-clause">
                <h4>6. Controller / Contact</h4>
                <p>{{ config('company.legal_name') }}</p>
                <p>Email: {{ config('company.email') }}</p>
                <p>Telephone: {{ config('company.phone') }}</p>
                <p>Business Address: {{ config('company.address.full') }}</p>
            </div>

            @endif

        </div>

    </div>

</section>
@endsection
