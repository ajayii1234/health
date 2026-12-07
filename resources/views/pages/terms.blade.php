@extends('layouts.app')

@section('title', 'Terms & Conditions | '.config('company.short_name'))

@section('content')
<!--==================================
        TERMS HERO
===================================-->

<section class="page-hero blog-hero" style="background-image:url('{{ cms_image('terms', 'hero_image') }}');background-size:cover;background-position:center;">

    <div class="hero-overlay"></div>

    <div class="container">

        <div class="page-hero-content reveal">

            <span class="page-subtitle">

                {!! cms('terms', 'hero_subtitle') !!}

            </span>

            <h1>

                {!! cms('terms', 'hero_title') !!}

            </h1>

            <p>

                {!! nl2br(e(cms('terms', 'hero_text'))) !!}

            </p>

            <div class="breadcrumb">

                <a href="{{ route('home') }}">

                    Home

                </a>

                <span>/</span>

                <span>

                    Terms &amp; Conditions

                </span>

            </div>

        </div>

    </div>

</section>

<!--==================================
        TERMS
===================================-->

<section class="privacy-section">

    <div class="container">

        <div class="legal-doc reveal">

            <h2 class="legal-title">{{ strtoupper(config('company.legal_name')) }}</h2>

            <h3 class="legal-subtitle">TERMS &amp; CONDITIONS</h3>

            <p class="legal-date">{!! cms('terms', 'legal_date') !!}</p>

            @if(trim(cms('terms', 'legal_body_override')) !== '')

            <div class="legal-clause">{!! cms('terms', 'legal_body_override') !!}</div>

            @else

            <div class="legal-clause">
                <h4>1. About These Terms</h4>
                <p>These Terms &amp; Conditions govern your use of this website and set out general terms that apply to engagements with {{ config('company.legal_name') }} (&ldquo;we&rdquo;, &ldquo;us&rdquo;, &ldquo;our&rdquo;). By using this website or sending an enquiry, you accept these terms. Specific supply, installation, subscription or partnership engagements are governed by a separate written agreement, quotation or contract, which takes precedence over these general terms.</p>
            </div>

            <div class="legal-clause">
                <h4>2. Information On This Website</h4>
                <p>We aim to keep the information on this website accurate and current, but content is provided for general information only. Product descriptions, clinical summaries, images and specifications are indicative. They do not constitute medical advice, a clinical recommendation for a particular patient, or a binding offer to supply any product or service. Device specifications, availability and registration status are confirmed in writing before any supply.</p>
            </div>

            <div class="legal-clause">
                <h4>3. No Medical Advice</h4>
                <p>Nothing on this website constitutes medical advice, diagnosis or treatment guidance. Clinical decisions must be made by qualified healthcare professionals for the patients in their care. Our team includes medical doctors who provide clinical and technical information about our products, but responsibility for patient care always rests with the treating clinician and facility.</p>
            </div>

            <div class="legal-clause">
                <h4>4. Enquiries And Quotations</h4>
                <p>Submitting an enquiry form does not create a contract. We will review your enquiry and respond with information, a demonstration proposal or a quotation. Quotations are valid for the period stated, are subject to product availability, regulatory approval, applicable taxes, duties and exchange-rate movement, and may be withdrawn or revised before acceptance. Prices are not inclusive of any licence, installation or support agreement unless expressly stated.</p>
            </div>

            <div class="legal-clause">
                <h4>5. Regulatory Approval</h4>
                <p>Supply of medical devices and health technologies in Nigeria is subject to regulatory requirements, including registration and import permits issued by the National Agency for Food and Drug Administration and Control (NAFDAC) and other applicable approvals. Where an item requires regulatory approval that has not yet been obtained, we will tell you and no delivery obligation arises until that approval is in place. Timelines that depend on regulatory authorities are indicative only.</p>
            </div>

            <div class="legal-clause">
                <h4>6. Installation, Training And Support</h4>
                <p>Unless otherwise agreed in writing, installation, commissioning, clinical training, biomedical training, preventive maintenance and consumables supply are supplied as separately quoted service lines. Where a support or subscription agreement is in place, response times, spare-part availability and service scope are those set out in that agreement. Facility responsibilities, including site readiness, power and access, will be specified in the deployment plan.</p>
            </div>

            <div class="legal-clause">
                <h4>7. Acceptable Use</h4>
                <p>You must not misuse this website, attempt to gain unauthorised access to any part of it, submit false or misleading information, transmit malicious code, or use automated means to extract content without our written permission. You must not send us patient-identifiable clinical information through website forms, email or messaging; where such information is required for a deployment, it will be handled under a separate written data arrangement as described in our <a href="{{ route('privacy') }}">Privacy Notice</a>.</p>
            </div>

            <div class="legal-clause">
                <h4>8. Intellectual Property</h4>
                <p>All content on this website, including text, layout, graphics, brand elements and code, is owned by or licensed to us and protected by applicable intellectual property laws. Manufacturer product names, specifications and marks referenced on this website remain the property of their respective owners. You may not reproduce, distribute or create derivative works from our content without written permission.</p>
            </div>

            <div class="legal-clause">
                <h4>9. Third-Party Content And Links</h4>
                <p>This website may reference or link to third-party products, manufacturers, research or resources. Such references are provided for information and do not constitute endorsement. We are not responsible for the content, accuracy or availability of third-party websites.</p>
            </div>

            <div class="legal-clause">
                <h4>10. Limitation Of Liability</h4>
                <p>To the fullest extent permitted by law, we are not liable for indirect, incidental or consequential loss arising from use of this website, including loss of profit, loss of data or business interruption. Nothing in these terms excludes liability that cannot lawfully be excluded, including liability for death or personal injury caused by negligence, or for fraud. Liability relating to a supplied product or service is governed by the applicable written agreement and by any non-excludable statutory or regulatory rights.</p>
            </div>

            <div class="legal-clause">
                <h4>11. Force Majeure</h4>
                <p>We are not in breach of these terms or any engagement where performance is delayed or prevented by events beyond our reasonable control, including regulatory delay, customs or port disruption, supply-chain failure, civil unrest, epidemic or outbreak, or failure of public utilities.</p>
            </div>

            <div class="legal-clause">
                <h4>12. Confidentiality</h4>
                <p>Each party will keep confidential any non-public information received from the other in the course of an enquiry or engagement, and will use it only for the purposes of that engagement. This obligation does not apply to information that is public, independently developed, or required to be disclosed by law or a regulator.</p>
            </div>

            <div class="legal-clause">
                <h4>13. Anti-Bribery And Ethics</h4>
                <p>We are committed to ethical conduct in public and private sector engagements. We do not offer or accept improper payments, gifts or inducements in connection with procurement, regulatory approval or supply, and we expect the same standard from our partners and suppliers.</p>
            </div>

            <div class="legal-clause">
                <h4>14. Governing Law</h4>
                <p>These terms are governed by the laws of the Federal Republic of Nigeria. Disputes arising in connection with this website or these terms are subject to the jurisdiction of the Nigerian courts, without prejudice to any dispute-resolution procedure agreed in a specific engagement contract.</p>
            </div>

            <div class="legal-clause">
                <h4>15. Changes To These Terms</h4>
                <p>We may update these terms from time to time. The version published on this website, with the effective date shown above, is the version that applies to your use of the website.</p>
            </div>

            <div class="legal-clause">
                <h4>16. Contact</h4>
                <p>{{ config('company.legal_name') }}</p>
                <p>Email: {{ config('company.email') }}</p>
                <p>Telephone: {{ config('company.phone') }}</p>
                <p>Address: {{ config('company.address.full') }}</p>
            </div>

            @endif

        </div>

        <div class="privacy-note reveal">

            <h3>

                Need Clarity On A Term?

            </h3>

            <p>

                Commercial, regulatory or contractual questions are welcome.
                Contact our team and we will respond in writing.

            </p>

            <a href="{{ route('contact') }}#enquiry-form" class="btn-primary">

                Contact Us

                <i class="fas fa-arrow-right"></i>

            </a>

        </div>

    </div>

</section>
@endsection
