@extends('layouts.app')

@section('title', 'Solutions | '.config('company.name'))

@section('meta_description', 'Medical device distribution, digital health, healthcare partnerships, maternal and newborn care, consulting and capacity development across Nigeria and Africa.')

@php
    // Detailed content for each core area of focus, keyed by slug.
    $details = [
        'medical-device-distribution' => [
            'image' => cms_image('solutions', 'image_medical-device-distribution'),
            'headline' => 'Certified Devices, Delivered And Commissioned',
            'body' => [
                'We source, import, install and commission medical devices for hospitals, primary health centres and donor-funded programmes. Every device is selected against the clinical need it is meant to solve, not against a catalogue.',
                'Our team manages the full chain: manufacturer engagement, regulatory approval, clearing, delivery, installation, acceptance testing and handover, with documentation that satisfies both the facility and its funders.',
            ],
            'features' => [
                'Clinical needs assessment before sourcing',
                'Vendor and product evaluation',
                'Import, clearing and logistics coordination',
                'Installation, commissioning and acceptance testing',
                'Warranty administration and documentation',
            ],
            'tags' => ['Hospitals', 'Primary Health Centres', 'Donor Programmes'],
        ],
        'digital-health' => [
            'image' => cms_image('solutions', 'image_digital-health'),
            'headline' => 'Health Information Systems That Facilities Actually Use',
            'body' => [
                'Digital health only works when it fits the workflow of the people using it. We deploy electronic medical records, patient registries and reporting dashboards designed around how Nigerian facilities really operate.',
                'That includes migration from paper records, data quality routines, management reporting for decision making, and dashboards that satisfy donor and regulatory reporting requirements.',
            ],
            'features' => [
                'Electronic medical records and patient registries',
                'Departmental workflows from records to pharmacy',
                'Data dashboards for management and donors',
                'Interoperability with laboratory and imaging systems',
                'Staff training and data quality routines',
            ],
            'tags' => ['Health Informatics', 'Reporting', 'Data Quality'],
        ],
        'healthcare-partnerships' => [
            'image' => cms_image('solutions', 'image_healthcare-partnerships'),
            'headline' => 'Long-Term Technology Partnerships, Not One-Off Sales',
            'body' => [
                'We build relationships between manufacturers, hospitals, universities and development partners so that technology stays supported after the purchase order closes.',
                'For facilities, that means a single accountable partner for supply, installation, training and maintenance. For manufacturers, it means credible local presence, regulatory capability and after-sales service.',
            ],
            'features' => [
                'Manufacturer and distributor agreements',
                'Hospital and health system partnerships',
                'University and research collaboration',
                'Shared financing and leasing pathways',
                'After-sales service agreements',
            ],
            'tags' => ['Manufacturers', 'Hospitals', 'Development Partners'],
        ],
        'maternal-neonatal-child-health' => [
            'image' => cms_image('solutions', 'image_maternal-neonatal-child-health'),
            'headline' => 'Protecting Mothers And Newborns In The Critical Hours',
            'body' => [
                'Maternal and newborn outcomes are won or lost in the first hours of life. We focus on the technologies that make a measurable difference in that window &mdash; thermal care, monitoring, referral support and clean delivery practice.',
                'Our flagship MedThermo Box combines newborn thermal protection with continuous vital-sign monitoring, designed for facilities that cannot assume stable power or specialist cover.',
            ],
            'features' => [
                'Neonatal thermal care and monitoring',
                'Maternal monitoring in delivery and post-partum care',
                'Newborn resuscitation and referral support',
                'Primary health centre deployment models',
                'Clinical protocol and training support',
            ],
            'tags' => ['Neonatal Care', 'Maternal Health', 'Child Health'],
        ],
        'healthcare-consulting' => [
            'image' => cms_image('solutions', 'image_healthcare-consulting'),
            'headline' => 'Market Entry And Health Systems Advisory',
            'body' => [
                'Bringing a healthcare technology into Nigeria takes more than a distributor. It takes regulatory navigation, procurement knowledge, clinical validation and an understanding of how public and donor-funded purchasing actually works.',
                'We support healthcare technology companies, investors and institutions with feasibility studies, procurement advisory, health system planning and route-to-market strategy.',
            ],
            'features' => [
                'Feasibility studies and market assessment',
                'Regulatory and registration roadmaps',
                'Procurement and tender advisory',
                'Facility planning and technology roadmaps',
                'Health financing and UHC alignment',
            ],
            'tags' => ['Market Entry', 'Procurement', 'Health Policy'],
        ],
        'capacity-development' => [
            'image' => cms_image('solutions', 'image_capacity-development'),
            'headline' => 'Trained People Keep Technology Working',
            'body' => [
                'Equipment fails when nobody is trained to operate it and nobody knows how to maintain it. We treat clinical and biomedical training as part of the deployment, not an optional extra.',
                'Training covers clinicians who use the device, biomedical staff who maintain it, and managers who need the data it produces to run the facility.',
            ],
            'features' => [
                'Clinical user training and competency checks',
                'Biomedical maintenance and first-line repair',
                'Train-the-trainer programmes',
                'Standard operating procedures and manuals',
                'Refresher training and knowledge transfer',
            ],
            'tags' => ['Clinical Training', 'Biomedical', 'Workforce'],
        ],
    ];
@endphp

@section('content')
<!--==================================
        SOLUTIONS HERO
===================================-->

<section class="page-hero blog-hero" style="background-image:url('{{ cms_image('solutions', 'hero_image') }}');background-size:cover;background-position:center;">

    <div class="hero-overlay"></div>

    <div class="container">

        <div class="page-hero-content reveal">

            <span class="page-subtitle">

                {!! cms('solutions', 'hero_subtitle') !!}

            </span>

            <h1>

                {!! nl2br(e(cms('solutions', 'hero_title'))) !!}

            </h1>

            <p>

                {!! nl2br(e(cms('solutions', 'hero_text'))) !!}

            </p>

            <div class="breadcrumb">

                <a href="{{ route('home') }}">

                    Home

                </a>

                <span>/</span>

                <span>

                    Solutions

                </span>

            </div>

        </div>

    </div>

</section>

<!--==================================
        FOCUS AREA DETAILS
===================================-->

@foreach (config('company.focus_areas') as $index => $area)

@php($detail = $details[$area['slug']])

<section class="service-detail" id="{{ $area['slug'] }}">

    <div class="container">

        <div class="service-detail-wrapper {{ $index % 2 === 1 ? 'reverse' : '' }}">

            <div class="service-detail-image {{ $index % 2 === 1 ? 'reveal-right' : 'reveal-left' }}">

                <img src="{{ $detail['image'] }}" alt="{{ $area['title'] }}">

            </div>

            <div class="service-detail-content {{ $index % 2 === 1 ? 'reveal-left' : 'reveal-right' }}">

                <span class="section-subtitle">

                    {{ $area['title'] }}

                </span>

                <h2>

                    {{ $detail['headline'] }}

                </h2>

                @foreach ($detail['body'] as $paragraph)

                <p>

                    {{ $paragraph }}

                </p>

                @endforeach

                <ul class="service-features">

                    @foreach ($detail['features'] as $feature)

                    <li>

                        <i class="fas fa-check-circle"></i>

                        {{ $feature }}

                    </li>

                    @endforeach

                </ul>

                <div class="benefit-tags">

                    @foreach ($detail['tags'] as $tag)

                    <span>{{ $tag }}</span>

                    @endforeach

                </div>

                <a href="{{ route('contact') }}#enquiry-form" class="btn btn-primary">

                    Discuss This Solution

                </a>

            </div>

        </div>

    </div>

</section>

@endforeach

<!--==================================
        SERVICE LINES
===================================-->

<section class="services">

    <div class="container">

        <div class="section-heading">

            <span>HOW WE DELIVER</span>

            <h2>{!! cms('solutions', 'services_heading') !!}</h2>

            <p>

                {!! nl2br(e(cms('solutions', 'services_intro'))) !!}

            </p>

        </div>

        <div class="services-grid">

            @foreach (config('company.services') as $service)

            <div class="service-card reveal">

                <div class="service-content">

                    <div class="service-icon">

                        <i class="{{ $service['icon'] }}"></i>

                    </div>

                    <h3>{{ $service['title'] }}</h3>

                    <p>{{ $service['summary'] }}</p>

                </div>

            </div>

            @endforeach

        </div>

    </div>

</section>

<!--==================================
        FAQ
===================================-->

<section class="faq" id="services-faq">

    <div class="container">

        <div class="section-heading">

            <span>COMMON QUESTIONS</span>

            <h2>{!! cms('solutions', 'faq_heading') !!}</h2>

        </div>

        <div class="faq-wrapper">

            @foreach ([
                ['q' => 'Which facilities do you work with?', 'a' => 'Government health institutions, tertiary and secondary hospitals, private healthcare facilities, NGOs and donor-supported health programmes, public health agencies, and health insurance or financing programmes.'],
                ['q' => 'Do you handle regulatory approval?', 'a' => 'Yes. NAFDAC product registration, listing, import permits and the associated documentation are handled in-house by our regulatory and compliance office as part of the deployment.'],
                ['q' => 'Can you install in facilities with unstable power?', 'a' => 'Yes. We plan for it. Devices are specified with battery backup or power resilience in mind, and where required we design smart infrastructure such as solar backup for critical clinical areas.'],
                ['q' => 'What happens after installation?', 'a' => 'Every deployment includes clinical and biomedical training, standard operating procedures and a support pathway. Ongoing maintenance, consumables and software updates are available through subscription agreements.'],
                ['q' => 'Do you work outside Nigeria?', 'a' => 'Our focus market is Nigeria, with a stated ambition to expand across Africa. We also support manufacturers entering the wider African market through our consulting and market entry services.'],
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

<section class="cta" style="background-image:url('{{ cms_image('solutions', 'cta_image') }}');background-size:cover;background-position:center;">

    <div class="cta-overlay"></div>

    <div class="container">

        <div class="cta-content reveal">

            <span>

                {!! cms('solutions', 'cta_eyebrow') !!}

            </span>

            <h2>

                {!! cms('solutions', 'cta_title') !!}

            </h2>

            <p>

                {!! nl2br(e(cms('solutions', 'cta_text'))) !!}

            </p>

            <div class="cta-buttons">

                <a href="{{ route('contact') }}#enquiry-form" class="btn-primary">

                    Request A Demo

                    <i class="fas fa-arrow-right"></i>

                </a>

                <a href="{{ route('products') }}" class="btn-secondary">

                    View Products

                </a>

            </div>

        </div>

    </div>

</section>
@endsection
