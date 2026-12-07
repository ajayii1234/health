<?php

/*
|--------------------------------------------------------------------------
| Company Profile
|--------------------------------------------------------------------------
|
| Single source of truth for the brand identity, contact details and the
| structured content lists that appear on several pages. Values that the
| client still has to confirm are wrapped in env() with a sensible default
| so they can be changed from .env or here without touching the views.
|
*/

return [

    'name' => env('COMPANY_NAME', 'Ebukamgor MedTech Ltd'),

    'short_name' => env('COMPANY_SHORT_NAME', 'Ebukamgor'),
    'legal_name' => 'Ebukamgor MedTech Ltd',
    'suffix' => 'MedTech',

    'tagline' => 'Bridging Innovation. Improving Lives.',

    'description' => 'Ebukamgor MedTech Ltd is a healthcare and medical technology company '
        .'improving health outcomes through innovative medical devices, digital health '
        .'solutions, healthcare partnerships and strategic healthcare investment across '
        .'Nigeria and Africa.',

    // Contact details. Override them with COMPANY_PHONE / COMPANY_EMAIL in
    // .env if they ever change.
    'email' => env('COMPANY_EMAIL', 'info@ebukamgormedtech.com.ng'),
    'phone' => env('COMPANY_PHONE', '+234 703 566 3653'),
    'support_email' => env('COMPANY_SUPPORT_EMAIL', 'info@ebukamgormedtech.com.ng'),

    // Number used by the floating WhatsApp button and the contact page.
    // Stored without punctuation; falls back to the office phone number.
    'whatsapp' => env('COMPANY_WHATSAPP', '2347035663653'),

    'whatsapp_message' => 'Hello '.env('COMPANY_NAME', 'Ebukamgor MedTech Ltd')
        .', I would like to ask about your medical technology solutions.',

    'address' => [
        'line1' => 'Flat 1, Behi Court, AO Okoh',
        'line2' => 'Post Service Army Estate, Kurudu',
        'city' => 'Abuja',
        'state' => 'FCT',
        'country' => 'Nigeria',
        'full' => 'Flat 1, Behi Court, AO Okoh, Post Service Army Estate, Kurudu, Abuja, FCT, Nigeria.',
    ],

    'hours' => 'Mon – Fri : 8AM – 5PM',

    'social' => [
        'linkedin' => env('COMPANY_LINKEDIN', ''),
        'x' => env('COMPANY_X', ''),
        'facebook' => env('COMPANY_FACEBOOK', ''),
        'instagram' => env('COMPANY_INSTAGRAM', ''),
    ],

    // Headline numbers. Kept intentionally conservative — update as the
    // company completes more deployments.
    'stats' => [
        ['value' => '220M+', 'target' => 220, 'suffix' => 'M+', 'label' => 'Population In Focus Market'],
        ['value' => '37', 'target' => 37, 'suffix' => '', 'label' => 'States + FCT Target Market'],
        ['value' => '6', 'target' => 6, 'suffix' => '', 'label' => 'Core Areas of Focus'],
        ['value' => '5', 'target' => 5, 'suffix' => '', 'label' => 'End-to-End Service Lines'],
    ],

    // Select options used by the enquiry form (and validated against it).
    'organisation_types' => [
        'Government health institution',
        'Tertiary / secondary hospital',
        'Private healthcare facility',
        'NGO / donor-supported programme',
        'Public health agency',
        'Health insurance / financing programme',
        'Healthcare technology manufacturer',
        'Other',
    ],

    'enquiry_topics' => [
        'MedThermo Box (neonatal thermal care)',
        'Support Monitor',
        'Patient monitoring systems',
        'Maternal, neonatal & child health',
        'Digital health / health information systems',
        'AI-enabled healthcare systems',
        'Smart healthcare infrastructure',
        'Medical device distribution',
        'Regulatory support (NAFDAC, permits)',
        'Consulting & market entry',
        'Training & capacity development',
        'Partnership / investment',
        'Other',
    ],

    'timelines' => [
        'Immediately',
        'Within 3 months',
        '3 – 6 months',
        '6 – 12 months',
        'Next budget cycle',
        'Not yet determined',
    ],

    'budgets' => [
        'Under ₦5 million',
        '₦5 – ₦20 million',
        '₦20 – ₦50 million',
        '₦50 – ₦100 million',
        'Above ₦100 million',
        'Donor / grant funded',
        'Not yet determined',
    ],

    // Impact pillars from the company profile and contest deck.
    'impact_pillars' => [
        ['title' => 'Neonatal Survival', 'icon' => 'fas fa-baby', 'summary' => 'Thermal care, monitoring and referral support that protect newborns through the highest-risk hours of life.'],
        ['title' => 'Better Monitoring', 'icon' => 'fas fa-heart-pulse', 'summary' => 'Continuous, reliable patient data so clinical teams detect deterioration earlier and act sooner.'],
        ['title' => 'Health Systems Strengthening', 'icon' => 'fas fa-hospital', 'summary' => 'Digital records, equipment maintenance and trained staff that make facilities stronger, not just better equipped.'],
        ['title' => 'Technology Transfer', 'icon' => 'fas fa-right-left', 'summary' => 'Local capacity to install, operate, service and eventually assemble the technologies we introduce.'],
    ],

    'focus_areas' => [
        [
            'slug' => 'medical-device-distribution',
            'title' => 'Medical Device Distribution & Deployment',
            'icon' => 'fas fa-truck-medical',
            'summary' => 'Sourcing, importing, installing and commissioning certified medical devices for hospitals and health programmes.',
        ],
        [
            'slug' => 'digital-health',
            'title' => 'Digital Health & Health Informatics',
            'icon' => 'fas fa-laptop-medical',
            'summary' => 'Health information systems, electronic records and data platforms that make care visible and measurable.',
        ],
        [
            'slug' => 'healthcare-partnerships',
            'title' => 'Hospital & Healthcare Technology Partnerships',
            'icon' => 'fas fa-handshake-angle',
            'summary' => 'Bringing manufacturers, hospitals and development partners into long-term technology partnerships.',
        ],
        [
            'slug' => 'maternal-neonatal-child-health',
            'title' => 'Maternal, Neonatal & Child Health Innovations',
            'icon' => 'fas fa-baby',
            'summary' => 'Devices and protocols that protect mothers and newborns in the first hours and days of life.',
        ],
        [
            'slug' => 'healthcare-consulting',
            'title' => 'Healthcare Consulting & Market Entry Support',
            'icon' => 'fas fa-chart-line',
            'summary' => 'Regulatory navigation, feasibility studies and market entry support for healthcare technology companies.',
        ],
        [
            'slug' => 'capacity-development',
            'title' => 'Healthcare Workforce & Capacity Development',
            'icon' => 'fas fa-user-doctor',
            'summary' => 'Structured training so clinical teams can confidently operate, maintain and adopt new technology.',
        ],
    ],

    // Product and service offerings — used on the Solutions and Products pages.
    'solutions' => [
        [
            'slug' => 'medthermo-box',
            'name' => 'MedThermo Box',
            'tag' => 'Flagship',
            'icon' => 'fas fa-temperature-half',
            'summary' => 'A neonatal thermal-care and monitoring box that keeps newborns warm while continuously tracking vital signs.',
            'features' => [
                'Closed-loop temperature control for newborn care',
                'Continuous vital-sign monitoring with alerts',
                'Designed for low-resource delivery rooms and PHCs',
                'Battery-backed operation during power outages',
            ],
            'outcome' => 'Improves neonatal survival and reduces avoidable heat loss in the first critical hours.',
        ],
        [
            'slug' => 'support-monitor',
            'name' => 'Support Monitor',
            'tag' => 'Monitoring',
            'icon' => 'fas fa-heart-pulse',
            'summary' => 'Patient monitoring and remote support platform that keeps clinicians informed wherever the patient is.',
            'features' => [
                'Bedside and remote patient monitoring',
                'Escalation-ready alerts for deteriorating patients',
                'Remote support supervision for peripheral facilities',
                'Dashboard reporting for hospital management',
            ],
            'outcome' => 'Better monitoring across the continuum of care, from theatre to outreach.',
        ],
        [
            'slug' => 'patient-monitoring-systems',
            'name' => 'Patient Monitoring Systems',
            'tag' => 'Devices',
            'icon' => 'fas fa-monitor-waveform',
            'summary' => 'Multi-parameter monitors and accessories supplied, installed and serviced end to end.',
            'features' => [
                'Multi-parameter bedside and theatre monitors',
                'Central station and network integration',
                'Consumables and accessories supply',
                'Preventive maintenance and clinical support',
            ],
            'outcome' => 'Reliable monitoring data where clinical decisions are made.',
        ],
        [
            'slug' => 'digital-health-systems',
            'name' => 'Hospital Digitalisation & Health Information Systems',
            'tag' => 'Digital Health',
            'icon' => 'fas fa-database',
            'summary' => 'Electronic medical records, hospital workflows and reporting built for African health facilities.',
            'features' => [
                'Electronic medical records and patient registries',
                'Departmental workflows from records to pharmacy',
                'Data dashboards for management and donors',
                'Deployment, migration and staff training',
            ],
            'outcome' => 'Complete, timely data for clinical care, management and reporting.',
        ],
        [
            'slug' => 'ai-healthcare-systems',
            'name' => 'AI-Enabled Healthcare Systems',
            'tag' => 'Innovation',
            'icon' => 'fas fa-microchip',
            'summary' => 'Clinical decision-support and imaging tools that extend scarce specialist expertise.',
            'features' => [
                'Decision-support for triage and referral priority',
                'AI-assisted diagnostic imaging workflows',
                'Integration with existing hospital systems',
                'Governance, consent and data-protection safeguards',
            ],
            'outcome' => 'Specialist-grade insight available at more points of care.',
        ],
        [
            'slug' => 'smart-healthcare-infrastructure',
            'name' => 'Smart Healthcare Infrastructure',
            'tag' => 'Infrastructure',
            'icon' => 'fas fa-hospital',
            'summary' => 'Medical gas, power resilience, connectivity and smart facility fit-outs for modern care delivery.',
            'features' => [
                'Medical gas and theatre infrastructure',
                'Power resilience and solar backup for critical areas',
                'Connectivity and networking for connected devices',
                'Facility planning and turnkey installation',
            ],
            'outcome' => 'Facilities that can actually run the technology they invest in.',
        ],
    ],

    // Service lines from the business model.
    'services' => [
        ['slug' => 'device-distribution', 'title' => 'Device Distribution', 'icon' => 'fas fa-boxes-packing', 'summary' => 'Import, clearing, delivery, installation and commissioning of medical devices.'],
        ['slug' => 'regulatory-support', 'title' => 'Regulatory Support', 'icon' => 'fas fa-file-shield', 'summary' => 'NAFDAC registration, product listing, import permits and compliance documentation.'],
        ['slug' => 'consulting', 'title' => 'Consulting', 'icon' => 'fas fa-compass-drafting', 'summary' => 'Market entry, feasibility studies, procurement advisory and health systems planning.'],
        ['slug' => 'training', 'title' => 'Training', 'icon' => 'fas fa-chalkboard-user', 'summary' => 'Clinical and biomedical training, implementation support and knowledge transfer.'],
        ['slug' => 'subscription-services', 'title' => 'Subscription Services', 'icon' => 'fas fa-arrows-rotate', 'summary' => 'Maintenance, consumables, software subscription and managed support agreements.'],
    ],

    'advantages' => [
        ['title' => 'Medical Doctor-Led', 'icon' => 'fas fa-user-doctor', 'summary' => 'Clinical leadership means every device and system is chosen around patient outcomes, not catalogues.'],
        ['title' => 'Public Health Expertise', 'icon' => 'fas fa-people-group', 'summary' => 'Experience across policy, planning and programme delivery in Nigeria\'s health sector.'],
        ['title' => 'Nigeria–Japan Collaboration', 'icon' => 'fas fa-globe', 'summary' => 'A bridge between Japanese healthcare technology manufacturers and African markets.'],
        ['title' => 'End-to-End Implementation', 'icon' => 'fas fa-diagram-project', 'summary' => 'From regulatory approval and importation to installation, training and after-sales support.'],
    ],

    'target_markets' => [
        ['title' => 'Government Health Institutions', 'icon' => 'fas fa-landmark'],
        ['title' => 'Tertiary & Secondary Hospitals', 'icon' => 'fas fa-hospital'],
        ['title' => 'Private Healthcare Facilities', 'icon' => 'fas fa-clinic-medical'],
        ['title' => 'NGOs & Donor-Supported Programmes', 'icon' => 'fas fa-hand-holding-heart'],
        ['title' => 'Public Health Agencies', 'icon' => 'fas fa-shield-heart'],
        ['title' => 'Health Insurance & Financing Programmes', 'icon' => 'fas fa-file-invoice-dollar'],
    ],

    'values' => [
        ['title' => 'Innovation', 'icon' => 'fas fa-lightbulb', 'summary' => 'We pursue technologies that meaningfully change what is possible in care delivery.'],
        ['title' => 'Integrity', 'icon' => 'fas fa-scale-balanced', 'summary' => 'We are transparent about what a technology can and cannot do.'],
        ['title' => 'Excellence', 'icon' => 'fas fa-award', 'summary' => 'We hold our sourcing, installation and support to clinical standards.'],
        ['title' => 'Collaboration', 'icon' => 'fas fa-handshake', 'summary' => 'We work with manufacturers, hospitals and governments as long-term partners.'],
        ['title' => 'Sustainability', 'icon' => 'fas fa-seedling', 'summary' => 'We build maintenance, training and financing into every deployment.'],
        ['title' => 'Patient-Centred Impact', 'icon' => 'fas fa-heart', 'summary' => 'Every decision is measured against the patient at the end of it.'],
    ],

    'progress' => [
        ['title' => 'Company Incorporated', 'summary' => 'Ebukamgor MedTech Ltd is a duly incorporated Nigerian healthcare technology company.'],
        ['title' => 'Branding Complete', 'summary' => 'Corporate identity, positioning and go-to-market messaging are in place.'],
        ['title' => 'Japanese Partners', 'summary' => 'Manufacturing and technology partnerships established with Japanese healthcare companies.'],
        ['title' => 'Embassy Engagement', 'summary' => 'Ongoing engagement with diplomatic and trade channels supporting the partnership.'],
        ['title' => 'NAFDAC Preparation', 'summary' => 'Regulatory preparation underway for product registration and import permits.'],
    ],

    'collaboration' => [
        ['title' => 'Manufacturers', 'icon' => 'fas fa-industry', 'summary' => 'Medical device and health technology manufacturers seeking credible African market entry.'],
        ['title' => 'Hospitals', 'icon' => 'fas fa-hospital-user', 'summary' => 'Public and private facilities adopting monitoring, maternal and newborn care technology.'],
        ['title' => 'Universities', 'icon' => 'fas fa-graduation-cap', 'summary' => 'Research, clinical validation and health workforce development.'],
        ['title' => 'Investors', 'icon' => 'fas fa-chart-pie', 'summary' => 'Healthcare-focused investors supporting sustainable healthcare investment.'],
        ['title' => 'Development Partners', 'icon' => 'fas fa-people-arrows', 'summary' => 'Donors and agencies strengthening health systems and Universal Health Coverage.'],
    ],

    'team' => [
        [
            'name' => 'Dr. Kelechi Obi',
            'role' => 'Founder & Managing Director',
            'credentials' => 'MBBS, MPH',
            'highlights' => [
                'Medical doctor and paediatrics resident doctor',
                'Over 10 years of clinical and health sector experience',
                'Health policy, planning and research specialist',
                'Federal Ministry of Health & Social Welfare, Nigeria',
                'JICA ABE Initiative scholar',
            ],
            'responsibility' => 'Strategic direction, partnerships and business development.',
        ],
        [
            'name' => 'Dr. Reuben Okwunjo',
            'role' => 'Regulatory & Compliance Officer',
            'credentials' => 'MBBS, MWCP',
            'highlights' => [
                'Medical doctor with 15 years of experience',
                'Deep knowledge of Nigerian medical device regulation',
                'Product registration and import documentation',
            ],
            'responsibility' => 'NAFDAC registration, import permits and compliance documentation.',
        ],
        [
            'name' => 'Emmanuel Samuel Tunde',
            'role' => 'Finance Officer',
            'credentials' => 'ACCA (in-view)',
            'highlights' => [
                'Accountant with 12 years of experience',
                'Financial reporting and internal controls',
                'Project budgeting and procurement documentation',
            ],
            'responsibility' => 'Budgets, payments and financial documentation.',
        ],
        [
            'name' => 'Ms. Taslimah Adebimpe Adeogun',
            'role' => 'Administrative Officer',
            'credentials' => 'BSc Estate Management, MSc Environmental Planning & Protection',
            'highlights' => [
                'Over 5 years of office management and project administration',
                'Partner and stakeholder coordination',
                'Records and compliance documentation',
            ],
            'responsibility' => 'Company records, documentation and partner communication.',
        ],
    ],

    'international' => [
        'title' => 'Nigeria–Japan Healthcare Collaboration',
        'summary' => 'Ebukamgor MedTech Ltd facilitates collaboration between Japanese healthcare '
            .'technology companies and the Nigerian and wider African healthcare market, through '
            .'partnerships that support technology transfer, innovation, healthcare infrastructure '
            .'development and sustainable healthcare investment.',
    ],

];
