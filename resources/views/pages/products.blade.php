@extends('layouts.app')

@section('title', 'Products & Solutions | '.config('company.name'))

@section('meta_description', 'MedThermo Box, Support Monitor, patient monitoring systems, hospital digitalisation, AI-enabled healthcare systems and smart healthcare infrastructure.')

@php
    $images = [
        'medthermo-box' => cms_image('products', 'image_medthermo-box'),
        'support-monitor' => cms_image('products', 'image_support-monitor'),
        'patient-monitoring-systems' => cms_image('products', 'image_patient-monitoring-systems'),
        'digital-health-systems' => cms_image('products', 'image_digital-health-systems'),
        'ai-healthcare-systems' => cms_image('products', 'image_ai-healthcare-systems'),
        'smart-healthcare-infrastructure' => cms_image('products', 'image_smart-healthcare-infrastructure'),
    ];

    $context = [
        'medthermo-box' => 'Heat loss is one of the most preventable causes of newborn death. The MedThermo Box keeps newborns warm while continuously tracking vital signs, so clinical teams know the moment a baby needs intervention. It is designed for delivery rooms, newborn units and primary health centres where stable power and specialist cover cannot be assumed.',
        'support-monitor' => 'Monitoring should not stop at the bedside. The Support Monitor platform keeps a continuous view of patient status and gives peripheral facilities a way to escalate to specialist support without transferring every patient.',
        'patient-monitoring-systems' => 'We supply, install and service multi-parameter monitoring across theatre, ICU, recovery and general wards, including central station integration, consumables and preventive maintenance.',
        'digital-health-systems' => 'We deploy hospital digitalisation and health information systems built around how African facilities actually work &mdash; from patient registration and records through to management and donor reporting.',
        'ai-healthcare-systems' => 'AI-enabled healthcare systems extend scarce specialist expertise to more points of care: triage support, referral prioritisation and assisted diagnostic imaging, deployed with clear governance and data-protection safeguards.',
        'smart-healthcare-infrastructure' => 'The best device is useless without power, gases and connectivity. We plan and deliver medical gas, power resilience, networking and smart facility fit-outs so facilities can actually run the technology they invest in.',
    ];
@endphp

@section('content')
<!--==================================
        PRODUCTS HERO
===================================-->

<section class="page-hero blog-hero" style="background-image:url('{{ cms_image('products', 'hero_image') }}');background-size:cover;background-position:center;">

    <div class="hero-overlay"></div>

    <div class="container">

        <div class="page-hero-content reveal">

            <span class="page-subtitle">

                {!! cms('products', 'hero_subtitle') !!}

            </span>

            <h1>

                {!! nl2br(e(cms('products', 'hero_title'))) !!}

            </h1>

            <p>

                {!! nl2br(e(cms('products', 'hero_text'))) !!}

            </p>

            <div class="breadcrumb">

                <a href="{{ route('home') }}">

                    Home

                </a>

                <span>/</span>

                <span>

                    Products

                </span>

            </div>

        </div>

    </div>

</section>

<!--==================================
        PRODUCT DETAILS
===================================-->

@foreach (config('company.solutions') as $index => $solution)

<section class="service-detail" id="{{ $solution['slug'] }}">

    <div class="container">

        <div class="service-detail-wrapper {{ $index % 2 === 1 ? 'reverse' : '' }}">

            <div class="service-detail-image {{ $index % 2 === 1 ? 'reveal-right' : 'reveal-left' }}">

                <img src="{{ $images[$solution['slug']] }}" alt="{{ $solution['name'] }}">

            </div>

            <div class="service-detail-content {{ $index % 2 === 1 ? 'reveal-left' : 'reveal-right' }}">

                <span class="product-tag">{{ $solution['tag'] }}</span>

                <h2>

                    {{ $solution['name'] }}

                </h2>

                <p>

                    {{ $solution['summary'] }}

                </p>

                <p>

                    {{ $context[$solution['slug']] }}

                </p>

                <ul class="service-features">

                    @foreach ($solution['features'] as $feature)

                    <li>

                        <i class="fas fa-check-circle"></i>

                        {{ $feature }}

                    </li>

                    @endforeach

                </ul>

                <div class="tag-callout">

                    <i class="fas fa-bullseye"></i>

                    <span>{{ $solution['outcome'] }}</span>

                </div>

                <a href="{{ route('contact') }}#enquiry-form" class="btn btn-primary">

                    Request A Demo

                </a>

            </div>

        </div>

    </div>

</section>

@endforeach

<!--==================================
        SUPPORT & SUBSCRIPTION
===================================-->

<section class="why-us">

    <div class="container">

        <div class="why-wrapper">

            <div class="why-image reveal-left">

                <img src="{{ cms_image('products', 'support_image') }}"
                    alt="Nigerian clinician in protective equipment">

                <div class="floating-badge">

                    <h2>{!! cms('products', 'support_badge_value') !!}</h2>

                    <span>{!! cms('products', 'support_badge_label') !!}</span>

                </div>

            </div>

            <div class="why-content reveal-right">

                <span class="section-subtitle">

                    {!! cms('products', 'support_eyebrow') !!}

                </span>

                <h2>

                    {!! cms('products', 'support_heading') !!}

                </h2>

                <p>

                    {!! nl2br(e(cms('products', 'support_intro'))) !!}

                </p>

                <div class="why-list">

                    <div class="why-item">

                        <i class="fas fa-screwdriver-wrench"></i>

                        <div>

                            <h3>Preventive Maintenance</h3>

                            <p>Scheduled servicing, calibration and safety checks.</p>

                        </div>

                    </div>

                    <div class="why-item">

                        <i class="fas fa-boxes-packing"></i>

                        <div>

                            <h3>Consumables Supply</h3>

                            <p>Reliable access to accessories and spare parts.</p>

                        </div>

                    </div>

                    <div class="why-item">

                        <i class="fas fa-cloud-arrow-down"></i>

                        <div>

                            <h3>Software Updates</h3>

                            <p>Platform upgrades, security patches and data backups.</p>

                        </div>

                    </div>

                    <div class="why-item">

                        <i class="fas fa-headset"></i>

                        <div>

                            <h3>Managed Support</h3>

                            <p>A named contact, response windows and escalation paths.</p>

                        </div>

                    </div>

                </div>

                <a href="{{ route('contact') }}#enquiry-form" class="btn-primary">

                    Ask About Support Plans

                    <i class="fas fa-arrow-right"></i>

                </a>

            </div>

        </div>

    </div>

</section>

<!--==================================
        FAQ
===================================-->

<section class="faq" id="services-faq">

    <div class="container">

        <div class="section-heading">

            <span>PRODUCT QUESTIONS</span>

            <h2>{!! cms('products', 'faq_heading') !!}</h2>

        </div>

        <div class="faq-wrapper">

            @foreach ([
                ['q' => 'Are the devices registered for use in Nigeria?', 'a' => 'We do not deploy unregistered products. Regulatory preparation with NAFDAC &mdash; registration, listing and import permits &mdash; is handled by our regulatory and compliance office before any device ships.'],
                ['q' => 'Can you supply in small quantities?', 'a' => 'Yes. We support single-facility deployments as well as multi-site programmes, and can structure phased rollouts when budget is released in tranches.'],
                ['q' => 'Do you provide training with the product?', 'a' => 'Clinical and biomedical training, standard operating procedures and handover documentation are included in every deployment, with refresher training available.'],
                ['q' => 'How is pricing and financing handled?', 'a' => 'We quote per deployment based on volumes, installation scope and support level. For larger programmes we can work with financing, leasing and donor-funded procurement structures.'],
            ] as $faq)

            <div class="faq-item">

                <button class="faq-question" type="button">

                    <span>{{ $faq['q'] }}</span>

                    <i class="fas fa-plus"></i>

                </button>

                <div class="faq-answer">

                    <p>{{ $faq['a'] }}</p>

                </div>

            </div>

            @endforeach

        </div>

    </div>

</section>

<!--==================================
        CTA
===================================-->

<section class="cta" style="background-image:url('{{ cms_image('products', 'cta_image') }}');background-size:cover;background-position:center;">

    <div class="cta-overlay"></div>

    <div class="container">

        <div class="cta-content reveal">

            <span>

                {!! cms('products', 'cta_eyebrow') !!}

            </span>

            <h2>

                {!! cms('products', 'cta_title') !!}

            </h2>

            <p>

                {!! nl2br(e(cms('products', 'cta_text'))) !!}

            </p>

            <div class="cta-buttons">

                <a href="{{ route('contact') }}#enquiry-form" class="btn-primary">

                    Request A Demo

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
