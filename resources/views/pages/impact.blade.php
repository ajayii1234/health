@extends('layouts.app')

@section('title', 'Impact | '.config('company.name'))

@section('meta_description', 'Improving neonatal survival, patient monitoring, health systems strengthening and technology transfer across Nigeria and Africa.')

@section('content')
<!--==================================
        IMPACT HERO
===================================-->

<section class="page-hero blog-hero" style="background-image:url('{{ cms_image('impact', 'hero_image') }}');background-size:cover;background-position:center;">

    <div class="hero-overlay"></div>

    <div class="container">

        <div class="page-hero-content reveal">

            <span class="page-subtitle">

                {!! cms('impact', 'hero_subtitle') !!}

            </span>

            <h1>

                {!! nl2br(e(cms('impact', 'hero_title'))) !!}

            </h1>

            <p>

                {!! nl2br(e(cms('impact', 'hero_text'))) !!}

            </p>

            <div class="breadcrumb">

                <a href="{{ route('home') }}">

                    Home

                </a>

                <span>/</span>

                <span>

                    Impact

                </span>

            </div>

        </div>

    </div>

</section>

<!--==================================
        IMPACT PILLARS
===================================-->

<section class="metrics">

    <div class="container">

        <div class="section-heading">

            <span>IMPACT PILLARS</span>

            <h2>{!! cms('impact', 'pillars_heading') !!}</h2>

            <p>

                {!! nl2br(e(cms('impact', 'pillars_intro'))) !!}

            </p>

        </div>

        <div class="metrics-grid">

            @foreach (config('company.impact_pillars') as $pillar)

            <div class="metric-card reveal">

                <div class="metric-icon">

                    <i class="{{ $pillar['icon'] }}"></i>

                </div>

                <h3>{{ $pillar['title'] }}</h3>

                <p>{{ $pillar['summary'] }}</p>

            </div>

            @endforeach

        </div>

    </div>

</section>

<!--==================================
        MARKET OPPORTUNITY
===================================--><section id="company-stats" style="background-image:url('{{ cms_image('impact', 'market_image') }}');background-size:cover;background-position:center;">

    <div class="stats-overlay">

        <div class="container">

            <div class="section-title reveal">

                <span class="hero-subtitle">

                    {!! cms('impact', 'market_eyebrow') !!}

                </span>

                <h2>

                    {!! cms('impact', 'market_title') !!}

                </h2>

                <p>

                    {!! nl2br(e(cms('impact', 'market_text'))) !!}

                </p>

            </div>

            <div class="stats-grid">

                @foreach (config('company.stats') as $stat)

                <div class="stat-card reveal">

                    <h2>

                        <span class="counter" data-target="{{ $stat['target'] }}">0</span>{{ $stat['suffix'] }}

                    </h2>

                    <p>{{ $stat['label'] }}</p>

                </div>

                @endforeach

            </div>

        </div>

    </div>

</section>

<!--==================================
        UHC ALIGNMENT
===================================-->

<section class="why-us">

    <div class="container">

        <div class="why-wrapper">

            <div class="why-image reveal-left">

                <img src="{{ cms_image('impact', 'uhc_image') }}"
                    alt="Nigerian doctor using digital health technology">

                <div class="floating-badge">

                    <h2>{!! cms('impact', 'uhc_badge_value') !!}</h2>

                    <span>{!! cms('impact', 'uhc_badge_label') !!}</span>

                </div>

            </div>

            <div class="why-content reveal-right">

                <span class="section-subtitle">

                    {!! cms('impact', 'uhc_eyebrow') !!}

                </span>

                <h2>

                    {!! nl2br(e(cms('impact', 'uhc_title'))) !!}

                </h2>

                <p>

                    {!! nl2br(e(cms('impact', 'uhc_text'))) !!}

                </p>

                <div class="why-list">

                    <div class="why-item">

                        <i class="fas fa-hands-holding-child"></i>

                        <div>

                            <h3>Care That Reaches The Underserved</h3>

                            <p>Deployment models designed for primary and secondary level facilities, not only flagship hospitals.</p>

                        </div>

                    </div>

                    <div class="why-item">

                        <i class="fas fa-chart-line"></i>

                        <div>

                            <h3>Data For Decisions</h3>

                            <p>Monitoring and reporting that give managers and donors evidence of what is working.</p>

                        </div>

                    </div>

                    <div class="why-item">

                        <i class="fas fa-right-left"></i>

                        <div>

                            <h3>Capability That Stays</h3>

                            <p>Training local clinicians and biomedical staff so knowledge and maintenance remain in-country.</p>

                        </div>

                    </div>

                    <div class="why-item">

                        <i class="fas fa-seedling"></i>

                        <div>

                            <h3>Sustainable Investment</h3>

                            <p>Support and subscription models that keep technology funded beyond the first purchase.</p>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

<!--==================================
        TARGET MARKET
===================================-->

<section class="industries">

    <div class="container">

        <div class="section-heading">

            <span>WHO WE SERVE</span>

            <h2>{!! cms('impact', 'target_heading') !!}</h2>

            <p>

                {!! nl2br(e(cms('impact', 'target_intro'))) !!}

            </p>

        </div>

        <div class="industries-grid">

            @foreach (config('company.target_markets') as $index => $market)

            <div class="industry-card reveal">

                <span class="industry-count">

                    {{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}

                </span>

                <div class="industry-content">

                    <i class="{{ $market['icon'] }}"></i>

                    <h3>{{ $market['title'] }}</h3>

                </div>

            </div>

            @endforeach

        </div>

    </div>

</section>

<!--==================================
        CTA
===================================-->

<section class="cta" style="background-image:url('{{ cms_image('impact', 'cta_image') }}');background-size:cover;background-position:center;">

    <div class="cta-overlay"></div>

    <div class="container">

        <div class="cta-content reveal">

            <span>

                {!! cms('impact', 'cta_eyebrow') !!}

            </span>

            <h2>

                {!! nl2br(e(cms('impact', 'cta_title'))) !!}

            </h2>

            <p>

                {!! nl2br(e(cms('impact', 'cta_text'))) !!}

            </p>

            <div class="cta-buttons">

                <a href="{{ route('contact') }}#enquiry-form" class="btn-primary">

                    Discuss Your Priorities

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
