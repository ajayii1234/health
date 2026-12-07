@extends('layouts.app')

@section('title', 'Our Team | '.config('company.name'))

@section('meta_description', 'A medical doctor-led team combining clinical practice, public health, regulatory compliance, finance and administration.')

@php($founder = config('company.team')[0])

@section('content')
<!--==================================
        TEAM HERO
===================================-->

<section class="page-hero blog-hero" style="background-image:url('{{ cms_image('team', 'hero_image') }}');background-size:cover;background-position:center;">

    <div class="hero-overlay"></div>

    <div class="container">

        <div class="page-hero-content reveal">

            <span class="page-subtitle">

                {!! cms('team', 'hero_subtitle') !!}

            </span>

            <h1>

                {!! nl2br(e(cms('team', 'hero_title'))) !!}

            </h1>

            <p>

                {!! nl2br(e(cms('team', 'hero_text'))) !!}

            </p>

            <div class="breadcrumb">

                <a href="{{ route('home') }}">

                    Home

                </a>

                <span>/</span>

                <span>

                    Team

                </span>

            </div>

        </div>

    </div>

</section>

<!--==================================
        LEADERSHIP SPOTLIGHT
===================================-->

<section class="leadership">

    <div class="container">

        <div class="leadership-wrapper">

            <div class="leader-image reveal-left">

                @php($founderPhoto = cms_image('team', 'member_1_image'))

                @if($founderPhoto)

                <img src="{{ $founderPhoto }}" alt="{{ $founder['name'] }}">

                @else

                <div class="leader-monogram">

                    {{ \App\Support\Initials::of($founder['name']) }}

                </div>

                @endif

            </div>

            <div class="leader-content reveal-right">

                <span class="section-subtitle">

                    {!! cms('team', 'leader_eyebrow') !!}

                </span>

                <h2>

                    {{ $founder['name'] }}, {{ $founder['credentials'] }}

                </h2>

                <blockquote>

                    {!! nl2br(e(cms('team', 'leader_quote'))) !!}

                </blockquote>

                <div class="leader-info">

                    <h3>{{ $founder['role'] }}</h3>

                    <span>{{ $founder['responsibility'] }}</span>

                </div>

                <ul class="leader-credentials">

                    @foreach ($founder['highlights'] as $highlight)

                    <li>{{ $highlight }}</li>

                    @endforeach

                </ul>

            </div>

        </div>

    </div>

</section>

<!--==================================
        TEAM GRID
===================================-->

<section class="team">

    <div class="container">

        <div class="section-heading">

            <span>THE TEAM</span>

            <h2>{!! cms('team', 'team_heading') !!}</h2>

            <p>

                {!! nl2br(e(cms('team', 'team_intro'))) !!}

            </p>

        </div>

        <div class="team-grid">

            @foreach (config('company.team') as $member)

            <div class="team-card reveal">

                <div class="team-image">

                    @php($memberPhoto = cms_image('team', 'member_'.$loop->iteration.'_image'))

                    @if($memberPhoto)

                    <img src="{{ $memberPhoto }}" alt="{{ $member['name'] }}">

                    @else

                    <div class="team-monogram">

                        {{ \App\Support\Initials::of($member['name']) }}

                    </div>

                    @endif

                </div>

                <div class="team-content">

                    <h3>{{ $member['name'] }}</h3>

                    <span>{{ $member['role'] }}</span>

                    <p>

                        {{ $member['credentials'] }}

                    </p>

                    <p>

                        {{ $member['responsibility'] }}

                    </p>

                </div>

            </div>

            @endforeach

        </div>

    </div>

</section>

<!--==================================
        RESPONSIBILITIES
===================================-->

<section class="process">

    <div class="container">

        <div class="section-heading">

            <span>HOW THE TEAM IS ORGANISED</span>

            <h2>{!! cms('team', 'ownership_heading') !!}</h2>

            <p>

                {!! nl2br(e(cms('team', 'ownership_intro'))) !!}

            </p>

        </div>

        <div class="process-grid">

            @foreach (config('company.team') as $index => $member)

            <div class="process-card reveal">

                <span class="process-number">

                    {{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}

                </span>

                <div class="process-icon">

                    <i class="fas fa-user-doctor"></i>

                </div>

                <h3>{{ $member['role'] }}</h3>

                <p>{{ $member['responsibility'] }}</p>

            </div>

            @endforeach

        </div>

    </div>

</section>

<!--==================================
        CTA
===================================-->

<section class="cta" style="background-image:url('{{ cms_image('team', 'cta_image') }}');background-size:cover;background-position:center;">

    <div class="cta-overlay"></div>

    <div class="container">

        <div class="cta-content reveal">

            <span>

                {!! cms('team', 'cta_eyebrow') !!}

            </span>

            <h2>

                {!! cms('team', 'cta_title') !!}

            </h2>

            <p>

                {!! nl2br(e(cms('team', 'cta_text'))) !!}

            </p>

            <div class="cta-buttons">

                <a href="{{ route('contact') }}#enquiry-form" class="btn-primary">

                    Contact Our Team

                    <i class="fas fa-arrow-right"></i>

                </a>

                <a href="{{ route('partners') }}" class="btn-secondary">

                    Partnership Options

                </a>

            </div>

        </div>

    </div>

</section>
@endsection
