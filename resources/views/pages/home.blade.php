@extends('layouts.app')

@section('title', config('company.name').' | Medical Devices & Digital Health in Africa')

@section('meta_description', config('company.description'))

@section('content')
<!--==============================
            HERO
===============================-->

<section class="hero swiper">

    <div class="swiper-wrapper">

        <!-- Slide 1 -->

        <div class="swiper-slide">

            <img src="{{ cms_image('home', 'hero_1_image') }}"
                alt="Nigerian healthcare professional using digital health technology">

            <div class="overlay"></div>

            <div class="container">

                <div class="hero-text">

                    <span class="hero-tag">

                        {!! cms('home', 'hero_1_tag') !!}

                    </span>

                    <h4>

                        {!! nl2br(e(cms('home', 'hero_1_title'))) !!}

                    </h4>

                    <p>

                        {!! nl2br(e(cms('home', 'hero_1_text'))) !!}

                    </p>

                    <div class="hero-buttons">

                        <a href="{{ route('solutions') }}" class="btn-primary">

                            Explore Solutions

                        </a>

                        <a href="{{ route('contact') }}#enquiry-form" class="btn-secondary">

                            Request a Demo

                        </a>

                    </div>

                </div>

            </div>

        </div>

        <!-- Slide 2 -->

        <div class="swiper-slide">

            <img src="{{ cms_image('home', 'hero_2_image') }}"
                alt="African nurse caring for a newborn">

            <div class="overlay"></div>

            <div class="container">

                <div class="hero-text">

                    <span class="hero-tag">

                        {!! cms('home', 'hero_2_tag') !!}

                    </span>

                    <h4>

                        {!! nl2br(e(cms('home', 'hero_2_title'))) !!}

                    </h4>

                    <p>

                        {!! nl2br(e(cms('home', 'hero_2_text'))) !!}

                    </p>

                    <div class="hero-buttons">

                        <a href="{{ route('products') }}#medthermo-box" class="btn-primary">

                            Explore MedThermo Box

                        </a>

                        <a href="{{ route('contact') }}#enquiry-form" class="btn-secondary">

                            Talk To Our Team

                        </a>

                    </div>

                </div>

            </div>

        </div>

        <!-- Slide 3 -->

        <div class="swiper-slide">

            <img src="{{ cms_image('home', 'hero_3_image') }}"
                alt="Community health outreach in Nigeria">

            <div class="overlay"></div>

            <div class="container">

                <div class="hero-text">

                    <span class="hero-tag">

                        {!! cms('home', 'hero_3_tag') !!}

                    </span>

                    <h4>

                        {!! nl2br(e(cms('home', 'hero_3_title'))) !!}

                    </h4>

                    <p>

                        {!! nl2br(e(cms('home', 'hero_3_text'))) !!}

                    </p>

                    <div class="hero-buttons">

                        <a href="{{ route('partners') }}" class="btn-primary">

                            Partner With Us

                        </a>

                        <a href="{{ route('impact') }}" class="btn-secondary">

                            See Our Impact

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <div class="swiper-button-next"></div>

    <div class="swiper-button-prev"></div>

    <div class="swiper-pagination"></div>

</section>

<!--==================================
        KEY NUMBERS
===================================-->

<section class="stats reveal">

    <div class="container">

        @foreach (config('company.stats') as $stat)

        <div class="stat">

            <h2>{{ $stat['value'] }}</h2>

            <p>{{ $stat['label'] }}</p>

        </div>

        @endforeach

    </div>

</section>

<!--==================================
        ABOUT COMPANY
===================================-->

<section class="about">

    <div class="container">

        <div class="about-grid">

            <!-- Images -->

            <div class="about-images reveal-left">

                <img class="about-main"
                    src="{{ cms_image('home', 'about_image_main') }}"
                    alt="Nigerian health workers at a community clinic">

                <img class="about-small"
                    src="{{ cms_image('home', 'about_image_small') }}"
                    alt="Nigerian doctor">

                <div class="experience-box">

                    <h2>UHC</h2>

                    <span>Supporting Universal Health Coverage</span>

                </div>

            </div>

            <!-- Content -->

            <div class="about-content">

                <span class="section-subtitle">

                    {!! cms('home', 'about_subtitle') !!}

                </span>

                <h2>

                    {!! nl2br(e(cms('home', 'about_title'))) !!}

                </h2>

                <p>

                    {!! nl2br(e(cms('home', 'about_text'))) !!}

                </p>

                <div class="about-features">

                    <div>

                        <i class="fas fa-circle-check"></i>

                        {!! cms('home', 'about_feature_1') !!}

                    </div>

                    <div>

                        <i class="fas fa-circle-check"></i>

                        {!! cms('home', 'about_feature_2') !!}

                    </div>

                    <div>

                        <i class="fas fa-circle-check"></i>

                        {!! cms('home', 'about_feature_3') !!}

                    </div>

                    <div>

                        <i class="fas fa-circle-check"></i>

                        {!! cms('home', 'about_feature_4') !!}

                    </div>

                </div>

                <div class="about-buttons">

                    <a href="{{ route('about') }}" class="btn-primary">

                        Learn More

                        <i class="fas fa-arrow-right"></i>

                    </a>

                </div>

            </div>

        </div>

    </div>

</section>

<!--==================================
        CORE AREAS OF FOCUS
===================================-->

<section class="services">

    <div class="container">

        <div class="section-heading">

            <span>CORE AREAS OF FOCUS</span>

            <h2>{!! cms('home', 'focus_heading') !!}</h2>

            <p>

                {!! nl2br(e(cms('home', 'focus_intro'))) !!}

            </p>

        </div>

        <div class="services-grid">

            @foreach (config('company.focus_areas') as $area)

            <div class="service-card reveal">

                <div class="service-content">

                    <div class="service-icon">

                        <i class="{{ $area['icon'] }}"></i>

                    </div>

                    <h3>{{ $area['title'] }}</h3>

                    <p>

                        {{ $area['summary'] }}

                    </p>

                </div>

            </div>

            @endforeach

        </div>

        <div class="services-cta">

            <a href="{{ route('solutions') }}" class="btn-primary">

                See All Solutions

                <i class="fas fa-arrow-right"></i>

            </a>

        </div>

    </div>

</section>

<!--==================================
        FLAGSHIP SPOTLIGHT
===================================-->

<section id="why-choose-us">

    <div class="container">

        <div class="why-wrapper">

            <!-- Left -->

            <div class="why-image reveal-left">

                <img src="{{ cms_image('home', 'flagship_image') }}"
                    alt="Newborn thermal care">

                <div class="floating-badge">

                    <h2>{!! cms('home', 'flagship_badge_value') !!}</h2>

                    <span>{!! cms('home', 'flagship_badge_label') !!}</span>

                </div>

            </div>

            <!-- Right -->

            <div class="why-content reveal-right">

                <span class="section-subtitle">

                    {!! cms('home', 'flagship_eyebrow') !!}

                </span>

                <h2>

                    {!! cms('home', 'flagship_title') !!}

                </h2>

                <p>

                    {!! nl2br(e(cms('home', 'flagship_text'))) !!}

                </p>

                <div class="why-list">

                    @foreach (config('company.solutions')[0]['features'] as $feature)

                    <div class="why-item">

                        <i class="fas fa-circle-check"></i>

                        <div>

                            <h3>{{ $feature }}</h3>

                        </div>

                    </div>

                    @endforeach

                </div>

                <a href="{{ route('products') }}#medthermo-box" class="btn-primary">

                    Product Details

                    <i class="fas fa-arrow-right"></i>

                </a>

            </div>

        </div>

    </div>

</section>

<!--==================================
        PRODUCTS
===================================-->

<section class="projects">

    <div class="container">

        <div class="section-heading">

            <span>PRODUCTS &amp; SOLUTIONS</span>

            <h2>{!! cms('home', 'products_heading') !!}</h2>

            <p>

                {!! nl2br(e(cms('home', 'products_intro'))) !!}

            </p>

        </div>

        <div class="services-grid">

            @foreach (config('company.solutions') as $solution)

            <div class="service-card reveal">

                <div class="service-content">

                    <span class="product-tag">{{ $solution['tag'] }}</span>

                    <div class="service-icon">

                        <i class="{{ $solution['icon'] }}"></i>

                    </div>

                    <h3>{{ $solution['name'] }}</h3>

                    <p>

                        {{ $solution['summary'] }}

                    </p>

                    <div class="solution-outcome">

                        <i class="fas fa-bullseye"></i>

                        <span>{{ $solution['outcome'] }}</span>

                    </div>

                </div>

            </div>

            @endforeach

        </div>

        <div class="services-cta">

            <a href="{{ route('products') }}" class="btn-primary">

                View All Products

                <i class="fas fa-arrow-right"></i>

            </a>

        </div>

    </div>

</section>

<!--==================================
        OUR PROCESS
===================================-->

<section class="process">

    <div class="container">

        <div class="section-heading">

            <span>END-TO-END DELIVERY</span>

            <h2>{!! cms('home', 'process_heading') !!}</h2>

            <p>

                {!! nl2br(e(cms('home', 'process_intro'))) !!}

            </p>

        </div>

        <div class="process-grid">

            @foreach ([
                ['n' => '01', 'icon' => 'fas fa-comments', 'title' => 'Needs Assessment', 'text' => 'We start with the clinical problem: patient group, facility capacity, workflow and outcomes you want to change.'],
                ['n' => '02', 'icon' => 'fas fa-file-shield', 'title' => 'Regulatory & Procurement', 'text' => 'NAFDAC registration, product listing, import permits and documentation are handled before shipment.'],
                ['n' => '03', 'icon' => 'fas fa-truck-medical', 'title' => 'Supply & Installation', 'text' => 'Clearing, delivery, installation, commissioning and integration with existing hospital infrastructure.'],
                ['n' => '04', 'icon' => 'fas fa-chalkboard-user', 'title' => 'Training & Handover', 'text' => 'Clinical and biomedical training so staff can operate, troubleshoot and escalate with confidence.'],
                ['n' => '05', 'icon' => 'fas fa-arrows-rotate', 'title' => 'Support & Subscription', 'text' => 'Preventive maintenance, consumables, software updates and managed support agreements keep systems running.'],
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
        IMPACT
===================================-->

<section id="company-stats">

    <div class="stats-overlay">

        <div class="container">

            <div class="section-title reveal">

                <span class="hero-subtitle">

                    {!! cms('home', 'market_eyebrow') !!}

                </span>

                <h2>

                    {!! nl2br(e(cms('home', 'market_title'))) !!}

                </h2>

                <p>

                    {!! nl2br(e(cms('home', 'market_text'))) !!}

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

            <div class="cta-buttons">

                <a href="{{ route('impact') }}" class="btn-primary">

                    Our Impact Approach

                    <i class="fas fa-arrow-right"></i>

                </a>

            </div>

        </div>

    </div>

</section>

<!--==================================
        WHY CHOOSE US
===================================-->

<section class="why-us">

    <div class="container">

        <div class="why-wrapper">

            <div class="why-image reveal-left">

                <img src="{{ cms_image('home', 'advantages_image') }}"
                    alt="Nigerian nurse using a digital health tablet">

                <div class="floating-badge">

                    <h2>{!! cms('home', 'advantages_badge_value') !!}</h2>

                    <span>{!! cms('home', 'advantages_badge_label') !!}</span>

                </div>

            </div>

            <div class="why-content reveal-right">

                <span class="section-subtitle">

                    {!! cms('home', 'advantages_eyebrow') !!}

                </span>

                <h2>

                    {!! cms('home', 'advantages_title') !!}

                </h2>

                <p>

                    {!! nl2br(e(cms('home', 'advantages_text'))) !!}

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

                <a href="{{ route('about') }}" class="btn-primary">

                    More About Us

                    <i class="fas fa-arrow-right"></i>

                </a>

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

            <h2>{!! cms('home', 'target_heading') !!}</h2>

            <p>

                {!! nl2br(e(cms('home', 'target_intro'))) !!}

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
        LEADERSHIP PREVIEW
===================================-->

<section class="team">

    <div class="container">

        <div class="section-heading">

            <span>LEADERSHIP</span>

            <h2>{!! cms('home', 'team_heading') !!}</h2>

            <p>

                {!! nl2br(e(cms('home', 'team_intro'))) !!}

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

                    <p>{{ $member['responsibility'] }}</p>

                </div>

            </div>

            @endforeach

        </div>

        <div class="services-cta">

            <a href="{{ route('team') }}" class="btn-primary">

                Meet The Team

                <i class="fas fa-arrow-right"></i>

            </a>

        </div>

    </div>

</section>

<!--==================================
        LATEST INSIGHTS
===================================-->

@if($latestPosts->isNotEmpty())

<section class="blog-preview">

    <div class="container">

        <div class="section-heading">

            <span>INSIGHTS</span>

            <h2>{!! cms('home', 'insights_heading') !!}</h2>

            <p>

                {!! nl2br(e(cms('home', 'insights_intro'))) !!}

            </p>

        </div>

        <div class="blog-grid">

            @foreach ($latestPosts as $post)

            <article class="blog-card reveal">

                <div class="blog-image">

                    <img src="{{ \App\Support\Cms::imageUrl($post->image_url) ?: asset('images/site/physician-desk.jpg') }}"
                        alt="{{ $post->title }}">

                    <span>Insight</span>

                </div>

                <div class="blog-content">

                    <div class="blog-meta">

                        <span>

                            <i class="fas fa-calendar-alt"></i>

                            {{ $post->created_at->format('M d, Y') }}

                        </span>

                    </div>

                    <h3>

                        {{ $post->title }}

                    </h3>

                    <p>

                        {{ $post->excerpt }}

                    </p>

                    <a href="{{ route('blog.show', $post->slug) }}">

                        Read More

                        <i class="fas fa-arrow-right"></i>

                    </a>

                </div>

            </article>

            @endforeach

        </div>

    </div>

</section>

@endif

<!--==================================
        CTA
===================================-->

<section class="cta" style="background-image:url('{{ cms_image('home', 'cta_image') }}');background-size:cover;background-position:center;">

    <div class="cta-overlay"></div>

    <div class="container">

        <div class="cta-content reveal">

            <span>

                {!! cms('home', 'cta_eyebrow') !!}

            </span>

            <h2>

                {!! nl2br(e(cms('home', 'cta_title'))) !!}

            </h2>

            <p>

                {!! nl2br(e(cms('home', 'cta_text'))) !!}

            </p>

            <div class="cta-buttons">

                <a href="{{ route('contact') }}#enquiry-form" class="btn-primary">

                    Request A Demo

                    <i class="fas fa-arrow-right"></i>

                </a>

                <a href="tel:{{ preg_replace('/[^0-9+]/', '', config('company.phone')) }}" class="btn-call">

                    <i class="fas fa-phone"></i>

                    {{ config('company.phone') }}

                </a>

            </div>

        </div>

    </div>

</section>
@endsection
