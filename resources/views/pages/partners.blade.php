@extends('layouts.app')

@section('title', 'Partners & Collaboration | '.config('company.name'))

@section('meta_description', 'Partnership and market entry support for medical device manufacturers, hospitals, universities, investors and development partners entering Nigeria and Africa.')

@section('content')
<!--==================================
        PARTNERS HERO
===================================-->

<section class="page-hero blog-hero" style="background-image:url('{{ cms_image('partners', 'hero_image') }}');background-size:cover;background-position:center;">

    <div class="hero-overlay"></div>

    <div class="container">

        <div class="page-hero-content reveal">

            <span class="page-subtitle">

                {!! cms('partners', 'hero_subtitle') !!}

            </span>

            <h1>

                {!! nl2br(e(cms('partners', 'hero_title'))) !!}

            </h1>

            <p>

                {!! nl2br(e(cms('partners', 'hero_text'))) !!}

            </p>

            <div class="breadcrumb">

                <a href="{{ route('home') }}">

                    Home

                </a>

                <span>/</span>

                <span>

                    Partners

                </span>

            </div>

        </div>

    </div>

</section>

<!--==================================
        COLLABORATION TYPES
===================================-->

<section class="services">

    <div class="container">

        <div class="section-heading">

            <span>WHO WE COLLABORATE WITH</span>

            <h2>{!! cms('partners', 'partners_heading') !!}</h2>

            <p>

                {!! nl2br(e(cms('partners', 'partners_intro'))) !!}

            </p>

        </div>

        <div class="services-grid">

            @foreach (config('company.collaboration') as $partner)

            <div class="service-card reveal">

                <div class="service-content">

                    <div class="service-icon">

                        <i class="{{ $partner['icon'] }}"></i>

                    </div>

                    <h3>{{ $partner['title'] }}</h3>

                    <p>{{ $partner['summary'] }}</p>

                </div>

            </div>

            @endforeach

        </div>

    </div>

</section>

<!--==================================
        PARTNER VALUE PROPOSITION
===================================-->

<section class="why-us">

    <div class="container">

        <div class="why-wrapper">

            <div class="why-image reveal-left">

                <img src="{{ cms_image('partners', 'offer_image') }}"
                    alt="Nigerian health workers at a community clinic">

                <div class="floating-badge">

                    <h2>{!! cms('partners', 'offer_badge_value') !!}</h2>

                    <span>{!! cms('partners', 'offer_badge_label') !!}</span>

                </div>

            </div>

            <div class="why-content reveal-right">

                <span class="section-subtitle">

                    {!! cms('partners', 'offer_eyebrow') !!}

                </span>

                <h2>

                    {!! cms('partners', 'offer_title') !!}

                </h2>

                <p>

                    {!! nl2br(e(cms('partners', 'offer_text'))) !!}

                </p>

                <div class="why-list">

                    <div class="why-item">

                        <i class="fas fa-file-shield"></i>

                        <div>

                            <h3>Regulatory Capability</h3>

                            <p>NAFDAC registration, product listing, import permits and compliance documentation in-house.</p>

                        </div>

                    </div>

                    <div class="why-item">

                        <i class="fas fa-hospital-user"></i>

                        <div>

                            <h3>Clinical Credibility</h3>

                            <p>A medical doctor-led team that can sit with clinicians and demonstrate clinical value.</p>

                        </div>

                    </div>

                    <div class="why-item">

                        <i class="fas fa-sitemap"></i>

                        <div>

                            <h3>Market Access</h3>

                            <p>Relationships with government agencies, hospitals, healthcare professionals and donors.</p>

                        </div>

                    </div>

                    <div class="why-item">

                        <i class="fas fa-screwdriver-wrench"></i>

                        <div>

                            <h3>After-Sales Presence</h3>

                            <p>Installation, training, maintenance and consumables so installed devices stay in service.</p>

                        </div>

                    </div>

                </div>

                <a href="{{ route('contact') }}#enquiry-form" class="btn-primary">

                    Discuss A Partnership

                    <i class="fas fa-arrow-right"></i>

                </a>

            </div>

        </div>

    </div>

</section>

<!--==================================
        HOW PARTNERSHIP WORKS
===================================-->

<section class="process">

    <div class="container">

        <div class="section-heading">

            <span>HOW PARTNERSHIP WORKS</span>

            <h2>{!! cms('partners', 'process_heading') !!}</h2>

            <p>

                {!! nl2br(e(cms('partners', 'process_intro'))) !!}

            </p>

        </div>

        <div class="process-grid">

            @foreach ([
                ['n' => '01', 'icon' => 'fas fa-comments', 'title' => 'Introduction', 'text' => 'We discuss the product, the clinical need it addresses and the market you are targeting.'],
                ['n' => '02', 'icon' => 'fas fa-magnifying-glass-chart', 'title' => 'Assessment', 'text' => 'Regulatory pathway, pricing structure, clinical evidence requirements and competitive landscape.'],
                ['n' => '03', 'icon' => 'fas fa-file-signature', 'title' => 'Agreement', 'text' => 'Distribution, representation or collaboration terms with clear responsibilities for both parties.'],
                ['n' => '04', 'icon' => 'fas fa-rocket', 'title' => 'Pilot & Scale', 'text' => 'Anchor deployments to validate support and outcomes, then phased expansion across facilities.'],
            ] as $step)

            <div class="process-card reveal">

                <span class="process-number">{{ $step['n'] }}</span>

                <div class="process-icon">

                    <i class="{{ $step['icon'] }}"></i>

                </div>

                <h3>{{ $step['title'] }}</h3>

                <p>{{ $step['text'] }}</p>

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

                    {!! cms('partners', 'international_eyebrow') !!}

                </span>

                <h2>

                    {!! cms('partners', 'international_title') !!}

                </h2>

                <p>

                    {!! nl2br(e(cms('partners', 'international_text'))) !!}

                </p>

                <div class="about-features">

                    <div>

                        <i class="fas fa-circle-check"></i>

                        Technology Transfer

                    </div>

                    <div>

                        <i class="fas fa-circle-check"></i>

                        Infrastructure Development

                    </div>

                    <div>

                        <i class="fas fa-circle-check"></i>

                        Sustainable Investment

                    </div>

                    <div>

                        <i class="fas fa-circle-check"></i>

                        Local Capability Building

                    </div>

                </div>

            </div>

            <div class="why-image reveal-right">

                <img src="{{ cms_image('partners', 'international_image') }}"
                    alt="Nigerian doctor using digital health technology">

                <div class="floating-badge">

                    <h2>{!! cms('partners', 'international_badge_value') !!}</h2>

                    <span>{!! cms('partners', 'international_badge_label') !!}</span>

                </div>

            </div>

        </div>

    </div>

</section>

<!--==================================
        CTA
===================================-->

<section class="cta" style="background-image:url('{{ cms_image('partners', 'cta_image') }}');background-size:cover;background-position:center;">

    <div class="cta-overlay"></div>

    <div class="container">

        <div class="cta-content reveal">

            <span>

                {!! cms('partners', 'cta_eyebrow') !!}

            </span>

            <h2>

                {!! cms('partners', 'cta_title') !!}

            </h2>

            <p>

                {!! nl2br(e(cms('partners', 'cta_text'))) !!}

            </p>

            <div class="cta-buttons">

                <a href="{{ route('contact') }}#enquiry-form" class="btn-primary">

                    Start The Conversation

                    <i class="fas fa-arrow-right"></i>

                </a>

                <a href="{{ route('about') }}" class="btn-secondary">

                    About The Company

                </a>

            </div>

        </div>

    </div>

</section>
@endsection
