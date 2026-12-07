@extends('layouts.app')

@section('title', 'About Us | '.config('company.name'))

@section('meta_description', 'Ebukamgor MedTech Ltd is a healthcare and medical technology company bridging advanced healthcare technologies and underserved health systems in Nigeria and Africa.')

@section('content')
<!--==================================
        ABOUT HERO
===================================-->

<section class="page-hero blog-hero" style="background-image:url('{{ cms_image('about', 'hero_image') }}');background-size:cover;background-position:center;">

    <div class="hero-overlay"></div>

    <div class="container">

        <div class="page-hero-content reveal">

            <span class="page-subtitle">

                {!! cms('about', 'hero_subtitle') !!}

            </span>

            <h1>

                {!! nl2br(e(cms('about', 'hero_title'))) !!}

            </h1>

            <p>

                {!! nl2br(e(cms('about', 'hero_text'))) !!}

            </p>

            <div class="breadcrumb">

                <a href="{{ route('home') }}">

                    Home

                </a>

                <span>/</span>

                <span>

                    About

                </span>

            </div>

        </div>

    </div>

</section>

<!--==================================
        COMPANY STORY
===================================-->

<section class="about">

    <div class="container">

        <div class="about-grid">

            <div class="about-images reveal-left">

                <img class="about-main"
                    src="{{ cms_image('about', 'story_image_main') }}"
                    alt="Nigerian health workers at a community clinic">

                <img class="about-small"
                    src="{{ cms_image('about', 'story_image_small') }}"
                    alt="Nigerian nurse">

                <div class="experience-box">

                    <h2>UHC</h2>

                    <span>Supporting Universal Health Coverage</span>

                </div>

            </div>

            <div class="about-content">

                <span class="section-subtitle">

                    {!! cms('about', 'story_subtitle') !!}

                </span>

                <h2>

                    {!! nl2br(e(cms('about', 'story_title'))) !!}

                </h2>

                <p>

                    {!! nl2br(e(cms('about', 'story_text_1'))) !!}

                </p>

                <p>

                    {!! nl2br(e(cms('about', 'story_text_2'))) !!}

                </p>

                <div class="about-features">

                    <div>

                        <i class="fas fa-circle-check"></i>

                        Medical Doctor-Led

                    </div>

                    <div>

                        <i class="fas fa-circle-check"></i>

                        Public Health Expertise

                    </div>

                    <div>

                        <i class="fas fa-circle-check"></i>

                        Nigeria&ndash;Japan Collaboration

                    </div>

                    <div>

                        <i class="fas fa-circle-check"></i>

                        End-To-End Implementation

                    </div>

                </div>

                <div class="about-buttons">

                    <a href="{{ route('team') }}" class="btn-primary">

                        Meet The Team

                        <i class="fas fa-arrow-right"></i>

                    </a>

                </div>

            </div>

        </div>

    </div>

</section>

<!--==================================
        VISION & MISSION
===================================-->

<section id="mission">

    <div class="container">

        <div class="section-title reveal">

            <span class="section-subtitle">

                Vision &amp; Mission

            </span>

            <h2>

                {!! cms('about', 'mission_heading') !!}

            </h2>

        </div>

        <div class="mission-grid">

            <div class="mission-card reveal-left">

                <div class="mission-icon">

                    <i class="fas fa-eye"></i>

                </div>

                <h3>

                    Our Vision

                </h3>

                <p>

                    To become a leading healthcare technology and medical device
                    company driving innovation, accessibility and improved health
                    outcomes across Africa.

                </p>

            </div>

            <div class="mission-card reveal-right">

                <div class="mission-icon">

                    <i class="fas fa-bullseye"></i>

                </div>

                <h3>

                    Our Mission

                </h3>

                <p>

                    To leverage innovative medical technologies, digital health
                    solutions and strategic partnerships to strengthen healthcare
                    delivery, improve patient outcomes and support Universal Health
                    Coverage (UHC).

                </p>

            </div>

        </div>

    </div>

</section>

<!--==================================
        CORE VALUES
===================================-->

<section id="core-values">

    <div class="container">

        <div class="section-title reveal">

            <span class="section-subtitle">

                Our Core Values

            </span>

            <h2>

                {!! cms('about', 'values_heading') !!}

            </h2>

        </div>

        <div class="values-grid">

            @foreach (config('company.values') as $value)

            <div class="value-card reveal">

                <i class="{{ $value['icon'] }}"></i>

                <h3>{{ $value['title'] }}</h3>

                <p>{{ $value['summary'] }}</p>

            </div>

            @endforeach

        </div>

    </div>

</section>

<!--==================================
        STRATEGIC ADVANTAGE
===================================-->

<section class="why-us">

    <div class="container">

        <div class="why-wrapper">

            <div class="why-image reveal-left">

                <img src="{{ cms_image('about', 'advantage_image') }}"
                    alt="Nigerian clinician using a tablet">

                <div class="floating-badge">

                    <h2>{!! cms('about', 'advantage_badge_value') !!}</h2>

                    <span>{!! cms('about', 'advantage_badge_label') !!}</span>

                </div>

            </div>

            <div class="why-content reveal-right">

                <span class="section-subtitle">

                    {!! cms('about', 'advantage_eyebrow') !!}

                </span>

                <h2>

                    {!! cms('about', 'advantage_title') !!}

                </h2>

                <p>

                    {!! nl2br(e(cms('about', 'advantage_text'))) !!}

                </p>

                <div class="why-list">

                    @foreach (config('company.advantages') as $advantage)

                    <div class="why-item">

                        <i class="{{ $advantage['icon'] }}"></i>

                        <div>

                            <h3>{{ $advantage['title'] }}</h3>

                            <p>{{ $advantage['summary'] }}</p>

                        </div>

                    </div>

                    @endforeach

                </div>

            </div>

        </div>

    </div>

</section>

<!--==================================
        PROGRESS
===================================-->

<section id="progress">

    <div class="container">

        <div class="section-title reveal">

            <span class="section-subtitle">

                Progress To Date

            </span>

            <h2>

                {!! cms('about', 'progress_heading') !!}

            </h2>

            <p>

                {!! nl2br(e(cms('about', 'progress_intro'))) !!}

            </p>

        </div>

        <div class="timeline">

            @foreach (config('company.progress') as $index => $milestone)

            <div class="timeline-item {{ $index % 2 === 0 ? 'reveal-left' : 'reveal-right' }}">

                <div class="timeline-year">

                    {{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}

                </div>

                <div class="timeline-content">

                    <h3>

                        {{ $milestone['title'] }}

                    </h3>

                    <p>

                        {{ $milestone['summary'] }}

                    </p>

                </div>

            </div>

            @endforeach

        </div>

    </div>

</section>

<!--==================================
        INTERNATIONAL COLLABORATION
===================================-->

<section class="why-us">

    <div class="container">

        <div class="why-wrapper">

            <div class="why-content reveal-left">

                <span class="section-subtitle">

                    {!! cms('about', 'international_eyebrow') !!}

                </span>

                <h2>

                    {!! cms('about', 'international_title') !!}

                </h2>

                <p>

                    {!! nl2br(e(cms('about', 'international_text'))) !!}

                </p>

                <div class="about-features">

                    <div>

                        <i class="fas fa-circle-check"></i>

                        Technology Transfer

                    </div>

                    <div>

                        <i class="fas fa-circle-check"></i>

                        Healthcare Infrastructure

                    </div>

                    <div>

                        <i class="fas fa-circle-check"></i>

                        Sustainable Investment

                    </div>

                    <div>

                        <i class="fas fa-circle-check"></i>

                        Market Entry Support

                    </div>

                </div>

                <div class="about-buttons">

                    <a href="{{ route('partners') }}" class="btn-primary">

                        Partnership Options

                        <i class="fas fa-arrow-right"></i>

                    </a>

                </div>

            </div>

            <div class="why-image reveal-right">

                <img src="{{ cms_image('about', 'international_image') }}"
                    alt="Community health outreach in Nigeria">

                <div class="floating-badge">

                    <h2>{!! cms('about', 'international_badge_value') !!}</h2>

                    <span>{!! cms('about', 'international_badge_label') !!}</span>

                </div>

            </div>

        </div>

    </div>

</section>

<!--==================================
        CTA
===================================-->

<section class="cta" style="background-image:url('{{ cms_image('about', 'cta_image') }}');background-size:cover;background-position:center;">

    <div class="cta-overlay"></div>

    <div class="container">

        <div class="cta-content reveal">

            <span>

                {!! cms('about', 'cta_eyebrow') !!}

            </span>

            <h2>

                {!! nl2br(e(cms('about', 'cta_title'))) !!}

            </h2>

            <p>

                {!! nl2br(e(cms('about', 'cta_text'))) !!}

            </p>

            <div class="cta-buttons">

                <a href="{{ route('contact') }}#enquiry-form" class="btn-primary">

                    Start A Conversation

                    <i class="fas fa-arrow-right"></i>

                </a>

                <a href="{{ route('solutions') }}" class="btn-secondary">

                    Explore Solutions

                </a>

            </div>

        </div>

    </div>

</section>
@endsection
