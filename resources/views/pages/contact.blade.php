@extends('layouts.app')

@section('title', 'Contact Us | '.config('company.name'))

@section('meta_description', 'Request a demonstration, discuss a deployment or partner with Ebukamgor MedTech Ltd in Abuja, Nigeria.')

@section('content')
<!--==================================
        CONTACT HERO
===================================-->

<section class="page-hero blog-hero" style="background-image:url('{{ cms_image('contact', 'hero_image') }}');background-size:cover;background-position:center;">

    <div class="hero-overlay"></div>

    <div class="container">

        <div class="page-hero-content reveal">

            <span class="page-subtitle">

                {!! cms('contact', 'hero_subtitle') !!}

            </span>

            <h1>

                {!! nl2br(e(cms('contact', 'hero_title'))) !!}

            </h1>

            <p>

                {!! nl2br(e(cms('contact', 'hero_text'))) !!}

            </p>

            <div class="breadcrumb">

                <a href="{{ route('home') }}">

                    Home

                </a>

                <span>/</span>

                <span>

                    Contact

                </span>

            </div>

        </div>

    </div>

</section>

<!--==================================
        CONTACT DETAILS
===================================-->

<section class="contact-highlights">

    <div class="container">

        <div class="contact-card-grid">

            <div class="contact-info-card reveal">

                <div class="contact-icon">

                    <i class="fas fa-location-dot"></i>

                </div>

                <h3>Head Office</h3>

                <p>

                    {{ config('company.address.line1') }},<br>

                    {{ config('company.address.line2') }},<br>

                    {{ config('company.address.city') }}, {{ config('company.address.state') }},<br>

                    {{ config('company.address.country') }}.

                </p>

                <a href="https://www.google.com/maps?q={{ urlencode(config('company.address.full')) }}"
                    target="_blank" rel="noopener noreferrer">

                    View on map

                    <i class="fas fa-arrow-up-right-from-square"></i>

                </a>

            </div>

            <div class="contact-info-card reveal">

                <div class="contact-icon">

                    <i class="fas fa-phone"></i>

                </div>

                <h3>Phone</h3>

                <p>

                    {{ config('company.phone') }}

                </p>

                <a href="tel:{{ preg_replace('/[^0-9+]/', '', config('company.phone')) }}">

                    Call us

                    <i class="fas fa-arrow-right"></i>

                </a>

            </div>

            <div class="contact-info-card reveal">

                <div class="contact-icon">

                    <i class="fas fa-envelope"></i>

                </div>

                <h3>Email</h3>

                <p>

                    {{ config('company.email') }}

                </p>

                <a href="mailto:{{ config('company.email') }}">

                    Send an email

                    <i class="fas fa-arrow-right"></i>

                </a>

            </div>

            <div class="contact-info-card reveal">

                <div class="contact-icon">

                    <i class="fas fa-clock"></i>

                </div>

                <h3>Office Hours</h3>

                <p>

                    {{ config('company.hours') }}<br>

                    Saturday &amp; Sunday: Closed

                </p>

                <span class="availability-note">

                    <i class="fas fa-circle-check"></i>

                    Response within 2 working days

                </span>

            </div>

        </div>

    </div>

</section>

<!--==================================
        ENQUIRY FORM
===================================-->

<section id="enquiry-form">

    <div class="container">

        <div class="contact-wrapper">

            <!-- LEFT SIDE -->

            <div class="contact-info-panel">

                <span class="section-subtitle">

                    {!! cms('contact', 'form_eyebrow') !!}

                </span>

                <h2>

                    {!! cms('contact', 'form_heading') !!}

                </h2>

                <p>

                    {!! nl2br(e(cms('contact', 'form_intro'))) !!}

                </p>

                <div class="quote-features">

                    <div>

                        <i class="fas fa-circle-check"></i>

                        <span>

                            Clinical Needs Assessment

                        </span>

                    </div>

                    <div>

                        <i class="fas fa-circle-check"></i>

                        <span>

                            Regulatory Guidance

                        </span>

                    </div>

                    <div>

                        <i class="fas fa-circle-check"></i>

                        <span>

                            Nationwide Deployment

                        </span>

                    </div>

                    <div>

                        <i class="fas fa-circle-check"></i>

                        <span>

                            Training &amp; After-Sales Support

                        </span>

                    </div>

                </div>

                <div class="enquiry-aside">

                    <div class="contact-info-card">

                        <div class="contact-icon">

                            <i class="fas fa-user-doctor"></i>

                        </div>

                        <h3>Speak To A Clinician</h3>

                        <p>

                            Our team is medical doctor-led. Technical and clinical
                            questions are answered by people who have worked in
                            the health system.

                        </p>

                    </div>

                </div>

            </div>

            <!-- RIGHT SIDE -->

            <form id="quoteForm" class="quote-form" method="POST" action="{{ route('contact.submit') }}">

                @csrf

                @if(session('success') || $sent)

                <div class="form-success">

                    <i class="fas fa-circle-check"></i>

                    <p>

                        Thank you! Your enquiry has been received.
                        Our team will respond within two working days.

                    </p>

                </div>

                @endif

                @if($errors->any())

                <div class="form-errors">

                    <p>

                        <i class="fas fa-circle-exclamation"></i>

                        Please check the highlighted fields and try again.

                    </p>

                    <ul>

                        @foreach($errors->all() as $error)

                        <li>{{ $error }}</li>

                        @endforeach

                    </ul>

                </div>

                @endif

                <!-- Spam Protection -->

                <input type="text" name="_gotcha" style="display:none">

                <h3 class="form-title">

                    <i class="fas fa-file-medical"></i>

                    Enquiry Form

                </h3>

                <p class="form-required-note">

                    Fields marked <span class="req">*</span> are required.

                </p>

                <!-- ============ SECTION 1: CONTACT INFORMATION ============ -->

                <div class="form-section">

                    <h4 class="form-section-title">

                        <span class="form-section-num">1</span>

                        Your Contact Information

                    </h4>

                    <div class="form-grid">

                        <div class="form-group">

                            <label>Full Name <span class="req">*</span></label>

                            <input type="text" name="full_name" value="{{ old('full_name') }}" required>

                        </div>

                        <div class="form-group">

                            <label>Organisation / Facility</label>

                            <input type="text" name="organisation" value="{{ old('organisation') }}">

                        </div>

                        <div class="form-group">

                            <label>Job Title</label>

                            <input type="text" name="job_title" value="{{ old('job_title') }}"
                                placeholder="e.g. Medical Director, Head of Nursing">

                        </div>

                        <div class="form-group">

                            <label>Email Address <span class="req">*</span></label>

                            <input type="email" name="email" value="{{ old('email') }}" required>

                        </div>

                        <div class="form-group">

                            <label>Phone Number <span class="req">*</span></label>

                            <input type="text" name="phone_number" value="{{ old('phone_number') }}" required>

                        </div>

                        <div class="form-group">

                            <label>Country</label>

                            <input type="text" name="country" value="{{ old('country', 'Nigeria') }}">

                        </div>

                    </div>

                </div>

                <!-- ============ SECTION 2: REQUIREMENT ============ -->

                <div class="form-section">

                    <h4 class="form-section-title">

                        <span class="form-section-num">2</span>

                        Your Organisation &amp; Requirement

                    </h4>

                    <div class="form-grid">

                        <div class="form-group">

                            <label>Organisation Type <span class="req">*</span></label>

                            <select name="organisation_type" required>

                                <option value="">Select Organisation Type</option>

                                @foreach (config('company.organisation_types') as $type)

                                <option value="{{ $type }}" @selected(old('organisation_type') === $type)>{{ $type }}</option>

                                @endforeach

                            </select>

                        </div>

                        <div class="form-group">

                            <label>What Is Your Enquiry About? <span class="req">*</span></label>

                            <select name="enquiry_topic" required>

                                <option value="">Select A Topic</option>

                                @foreach (config('company.enquiry_topics') as $topic)

                                <option value="{{ $topic }}" @selected(old('enquiry_topic') === $topic)>{{ $topic }}</option>

                                @endforeach

                            </select>

                        </div>

                        <div class="form-group">

                            <label>Facility Size / Capacity</label>

                            <input type="text" name="facility_size" value="{{ old('facility_size') }}"
                                placeholder="e.g. 120 beds, 4 delivery rooms">

                            <span class="form-hint">

                                Helps us size the deployment and supporting infrastructure.

                            </span>

                        </div>

                        <div class="form-group">

                            <label>Estimated Units Required</label>

                            <input type="text" name="estimated_units" value="{{ old('estimated_units') }}"
                                placeholder="e.g. 5 units, 12 monitors, 1 facility-wide licence">

                        </div>

                        <div class="form-group form-group-half">

                            <label>Procurement Timeline</label>

                            <select name="procurement_timeline">

                                <option value="">Select Timeline</option>

                                @foreach (config('company.timelines') as $timeline)

                                <option value="{{ $timeline }}" @selected(old('procurement_timeline') === $timeline)>{{ $timeline }}</option>

                                @endforeach

                            </select>

                        </div>

                        <div class="form-group form-group-half">

                            <label>Estimated Budget</label>

                            <select name="estimated_budget">

                                <option value="">Select Budget Range</option>

                                @foreach (config('company.budgets') as $budget)

                                <option value="{{ $budget }}" @selected(old('estimated_budget') === $budget)>{{ $budget }}</option>

                                @endforeach

                            </select>

                        </div>

                    </div>

                    <div class="form-group">

                        <label>Tell Us About Your Requirement <span class="req">*</span></label>

                        <textarea name="project_details" rows="6" required
                            placeholder="Describe the clinical problem, the patient group, your current equipment and anything else that will help us respond usefully.">{{ old('project_details') }}</textarea>

                    </div>

                </div>

                <!-- ============ SECTION 3: COMMUNICATION & PRIVACY ============ -->

                <div class="form-section">

                    <h4 class="form-section-title">

                        <span class="form-section-num">3</span>

                        Communication &amp; Privacy

                    </h4>

                    <div class="form-group form-group-half">

                        <label>Preferred Contact Method</label>

                        <select name="preferred_contact">

                            <option value="">Select Method</option>

                            @foreach (['Phone', 'Email', 'WhatsApp'] as $method)

                            <option value="{{ $method }}" @selected(old('preferred_contact') === $method)>{{ $method }}</option>

                            @endforeach

                        </select>

                    </div>

                    <div class="consent-block">

                        <label class="consent-option">

                            <input type="checkbox" id="privacyConsent" name="privacy_consent" value="1"
                                {{ old('privacy_consent') ? 'checked' : '' }} required>

                            <span class="consent-checkbox">

                                <i class="fas fa-check"></i>

                            </span>

                            <span class="consent-text">

                                I have read and understood the
                                <a href="{{ route('privacy') }}" target="_blank" rel="noopener">Privacy Notice</a>
                                and acknowledge that {{ config('company.legal_name') }} will process my personal
                                information as described in that notice, including clinical requirement details
                                shared in this form.
                                <span class="req">*</span>

                            </span>

                        </label>

                    </div>

                    <p class="consent-then">Then:</p>

                    <div class="consent-block">

                        <label class="consent-option">

                            <input type="checkbox" id="marketingConsent" name="marketing_consent" value="1"
                                {{ old('marketing_consent') ? 'checked' : '' }}>

                            <span class="consent-checkbox">

                                <i class="fas fa-check"></i>

                            </span>

                            <span class="consent-text">

                                I would like to receive updates, clinical technology insights and
                                company announcements from {{ config('company.legal_name') }} by email,
                                phone or WhatsApp. I understand that I can withdraw my consent at any time.

                            </span>

                        </label>

                    </div>

                </div>

                <button type="submit" class="btn-primary">

                    Submit Enquiry

                    <i class="fas fa-paper-plane"></i>

                </button>

                <p class="form-hint">

                    We respond to most enquiries within two working days. Urgent
                    clinical or technical support should be raised by phone.

                </p>

            </form>

        </div>

    </div>

</section>

<!--==================================
        LOCATION
===================================-->

<section id="map-section">

    <div class="container">

        <div class="section-heading">

            <span>

                FIND US

            </span>

            <h2>

                {!! cms('contact', 'map_heading') !!}

            </h2>

            <p>

                {!! nl2br(e(cms('contact', 'map_intro'))) !!}

            </p>

        </div>

        <div class="location-wrapper">

            <!-- Office Information -->

            <div class="location-card">

                <h3>

                    Office Information

                </h3>

                <ul>

                    <li>

                        <i class="fas fa-location-dot"></i>

                        <div>

                            <strong>Address</strong>

                            <p>

                                {{ config('company.address.line1') }},
                                {{ config('company.address.line2') }},
                                {{ config('company.address.city') }},
                                {{ config('company.address.state') }}
                                {{ config('company.address.country') }}.

                            </p>

                        </div>

                    </li>

                    <li>

                        <i class="fas fa-phone-alt"></i>

                        <div>

                            <strong>Phone</strong>

                            <p>

                                <a href="tel:{{ preg_replace('/[^0-9+]/', '', config('company.phone')) }}">

                                    {{ config('company.phone') }}

                                </a>

                            </p>

                        </div>

                    </li>

                    <li>

                        <i class="fas fa-envelope"></i>

                        <div>

                            <strong>Email</strong>

                            <p>

                                <a href="mailto:{{ config('company.email') }}">

                                    {{ config('company.email') }}

                                </a>

                            </p>

                        </div>

                    </li>

                    <li>

                        <i class="fas fa-clock"></i>

                        <div>

                            <strong>Working Hours</strong>

                            <p>

                                {{ config('company.hours') }}

                            </p>

                        </div>

                    </li>

                </ul>

                <a href="https://www.google.com/maps?q={{ urlencode(config('company.address.full')) }}"
                    target="_blank" rel="noopener noreferrer" class="btn-primary">

                    <i class="fas fa-location-arrow"></i>

                    Get Directions

                </a>

            </div>

            <!-- Google Map -->

            <div class="map-container">

                <iframe
                    src="https://www.google.com/maps?q={{ urlencode(config('company.address.full')) }}&output=embed"
                    width="100%" height="100%" style="border:0;" loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"
                    allowfullscreen
                    title="{{ config('company.name') }} office location"></iframe>

            </div>

        </div>

    </div>

</section>
@endsection
