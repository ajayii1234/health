<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    @php
        $cmsMeta = ! empty($cmsPage) && ($cmsMetaEnabled ?? true)
            ? \App\Support\Cms::page($cmsPage)
            : null;
    @endphp

    <meta name="description" content="{{ $cmsMeta?->meta_description ?: $__env->yieldContent('meta_description') ?: config('company.description') }}">

    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}?v={{ @filemtime(public_path('images/favicon.png')) }}">

    <link rel="apple-touch-icon" href="{{ asset('images/favicon.png') }}?v={{ @filemtime(public_path('images/favicon.png')) }}">

    <title>{{ $cmsMeta?->meta_title ?: trim($__env->yieldContent('title')) ?: config('company.name').' | Medical Devices & Digital Health' }}</title>

    <!-- Google Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">

    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <!-- Swiper -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">

    <!-- Main CSS -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
    <link rel="stylesheet" href="{{ asset('css/brand.css') }}">

    @yield('styles')

</head>

<body>

    <!--==================================
        PAGE LOADER
===================================-->

    <div id="loader">

        <div class="loader-content">

            @include('partials.brand', ['variant' => 'dark'])

            <p>{{ config('company.tagline') }}</p>

            <div class="loader-spinner"></div>

        </div>

    </div>

    <!--==============================
            TOP BAR
    ===============================-->

    <section class="topbar">

        <div class="container">

            <div class="topbar-left">

                <a href="https://www.google.com/maps?q={{ urlencode(config('company.address.full')) }}"
                    target="_blank" rel="noopener noreferrer">

                    <i class="fas fa-location-dot"></i>

                    {{ config('company.address.line1') }},
                    {{ config('company.address.city') }},
                    {{ config('company.address.state') }}.

                </a>

                @if (config('company.phone'))

                    <a href="tel:{{ preg_replace('/[^0-9+]/', '', config('company.phone')) }}">

                        <i class="fas fa-phone"></i>

                        {{ config('company.phone') }}

                    </a>

                @endif

                @if (config('company.email'))

                    <a href="mailto:{{ config('company.email') }}">

                        <i class="fas fa-envelope"></i>

                        {{ config('company.email') }}

                    </a>

                @endif

            </div>

            <div class="topbar-right">

                @foreach (array_filter(config('company.social')) as $network => $url)

                    <a href="{{ $url }}" target="_blank" rel="noopener noreferrer"
                        aria-label="{{ ucfirst($network) }}">

                        <i class="fab fa-{{ $network === 'x' ? 'x-twitter' : ($network === 'linkedin' ? 'linkedin-in' : $network) }}"></i>

                    </a>

                @endforeach

                <span class="topbar-tagline">

                    <i class="fas fa-heart-pulse"></i>

                    {{ config('company.tagline') }}

                </span>

            </div>

        </div>

    </section>

    <!--==============================
            HEADER
    ===============================-->

    <header id="header">

        <div class="container">

            <nav>

                <a href="{{ route('home') }}" class="logo" aria-label="{{ config('company.name') }} home">

                    @include('partials.brand', ['variant' => 'dark'])

                </a>

                <ul class="menu">

                    <li><a class="{{ request()->routeIs('home') ? 'active' : '' }}"
                            href="{{ route('home') }}">Home</a></li>

                    <li><a class="{{ request()->routeIs('about') ? 'active' : '' }}"
                            href="{{ route('about') }}">About</a></li>

                    <li><a class="{{ request()->routeIs('solutions') ? 'active' : '' }}"
                            href="{{ route('solutions') }}">Solutions</a></li>

                    <li><a class="{{ request()->routeIs('products') ? 'active' : '' }}"
                            href="{{ route('products') }}">Products</a></li>

                    <li><a class="{{ request()->routeIs('gallery') ? 'active' : '' }}"
                            href="{{ route('gallery') }}">Gallery</a></li>

                    <li><a class="{{ request()->routeIs('impact') ? 'active' : '' }}"
                            href="{{ route('impact') }}">Impact</a></li>

                    <li><a class="{{ request()->routeIs('team') ? 'active' : '' }}"
                            href="{{ route('team') }}">Team</a></li>

                    <li><a class="{{ request()->routeIs('partners') ? 'active' : '' }}"
                            href="{{ route('partners') }}">Partners</a></li>

                    <li><a class="{{ request()->routeIs('blog*') ? 'active' : '' }}"
                            href="{{ route('blog') }}">Insights</a></li>

                    <li><a class="{{ request()->routeIs('contact') ? 'active' : '' }}"
                            href="{{ route('contact') }}">Contact</a></li>

                </ul>

                <div class="header-buttons">

                    <a href="{{ route('contact') }}#enquiry-form" class="quote">

                        Request a Demo

                        <i class="fas fa-arrow-right"></i>

                    </a>

                    <button class="mobile-toggle" aria-label="Open menu">

                        <i class="fas fa-bars"></i>

                    </button>

                </div>

            </nav>

        </div>

    </header>

    <!--==============================
        MOBILE MENU
===============================-->

    <div class="mobile-menu">

        <button class="close-menu" aria-label="Close menu">

            <i class="fas fa-times"></i>

        </button>

        <div class="mobile-menu-head">

            @include('partials.brand', ['variant' => 'dark'])

        </div>

        <ul>

            <li><a class="{{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}"><i
                        class="fas fa-house"></i><span>Home</span><i
                        class="fas fa-chevron-right menu-arrow"></i></a></li>
            <li><a class="{{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}"><i
                        class="fas fa-circle-info"></i><span>About</span><i
                        class="fas fa-chevron-right menu-arrow"></i></a></li>
            <li><a class="{{ request()->routeIs('solutions') ? 'active' : '' }}"
                    href="{{ route('solutions') }}"><i class="fas fa-stethoscope"></i><span>Solutions</span><i
                        class="fas fa-chevron-right menu-arrow"></i></a></li>
            <li><a class="{{ request()->routeIs('products') ? 'active' : '' }}"
                    href="{{ route('products') }}"><i class="fas fa-box-open"></i><span>Products</span><i
                        class="fas fa-chevron-right menu-arrow"></i></a></li>
            <li><a class="{{ request()->routeIs('gallery') ? 'active' : '' }}" href="{{ route('gallery') }}"><i
                        class="fas fa-images"></i><span>Gallery</span><i
                        class="fas fa-chevron-right menu-arrow"></i></a></li>
            <li><a class="{{ request()->routeIs('impact') ? 'active' : '' }}" href="{{ route('impact') }}"><i
                        class="fas fa-chart-simple"></i><span>Impact</span><i
                        class="fas fa-chevron-right menu-arrow"></i></a></li>
            <li><a class="{{ request()->routeIs('team') ? 'active' : '' }}" href="{{ route('team') }}"><i
                        class="fas fa-user-doctor"></i><span>Team</span><i
                        class="fas fa-chevron-right menu-arrow"></i></a></li>
            <li><a class="{{ request()->routeIs('partners') ? 'active' : '' }}"
                    href="{{ route('partners') }}"><i class="fas fa-handshake-angle"></i><span>Partners</span><i
                        class="fas fa-chevron-right menu-arrow"></i></a></li>
            <li><a class="{{ request()->routeIs('blog*') ? 'active' : '' }}" href="{{ route('blog') }}"><i
                        class="fas fa-newspaper"></i><span>Insights</span><i
                        class="fas fa-chevron-right menu-arrow"></i></a></li>
            <li><a class="{{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}"><i
                        class="fas fa-address-book"></i><span>Contact</span><i
                        class="fas fa-chevron-right menu-arrow"></i></a></li>

        </ul>

        <a href="{{ route('contact') }}#enquiry-form" class="quote mobile-quote">

            Request a Demo

        </a>

        <div class="mobile-menu-contact">

            @if (config('company.phone'))
                <a href="tel:{{ preg_replace('/[^0-9+]/', '', config('company.phone')) }}"><i
                        class="fas fa-phone"></i>{{ config('company.phone') }}</a>
            @endif

            @if (config('company.email'))
                <a href="mailto:{{ config('company.email') }}"><i
                        class="fas fa-envelope"></i>{{ config('company.email') }}</a>
            @endif

        </div>

    </div>

    <div class="mobile-overlay"></div>

    @yield('content')

    @include('partials.cms-extra-blocks')

    <!--==================================
            FOOTER
===================================-->

    <footer class="footer">

        <div class="container">

            <div class="footer-grid reveal">

                <!-- Company -->

                <div class="footer-column">

                    <div class="footer-logo">

                        @include('partials.brand', ['variant' => 'light'])

                    </div>

                    <p>

                        {{ config('company.description') }}

                    </p>

                    @if (array_filter(config('company.social')))

                        <div class="footer-social">

                            @foreach (array_filter(config('company.social')) as $network => $url)

                                <a href="{{ $url }}" target="_blank" rel="noopener noreferrer"
                                    aria-label="{{ ucfirst($network) }}"><i
                                        class="fab fa-{{ $network === 'x' ? 'x-twitter' : ($network === 'linkedin' ? 'linkedin-in' : $network) }}"></i></a>

                            @endforeach

                        </div>

                    @endif

                </div>

                <!-- Quick Links -->

                <div class="footer-column">

                    <h4>Company</h4>

                    <ul>

                        <li><a href="{{ route('about') }}">About Us</a></li>

                        <li><a href="{{ route('team') }}">Leadership</a></li>

                        <li><a href="{{ route('gallery') }}">Equipment Gallery</a></li>

                        <li><a href="{{ route('impact') }}">Impact</a></li>

                        <li><a href="{{ route('partners') }}">Partners</a></li>

                        <li><a href="{{ route('blog') }}">Insights</a></li>

                        <li><a href="{{ route('contact') }}">Contact</a></li>

                    </ul>

                </div>

                <!-- Solutions -->

                <div class="footer-column">

                    <h4>Solutions</h4>

                    <ul>

                        <li><a href="{{ route('solutions') }}#medical-device-distribution">Device Distribution</a>
                        </li>

                        <li><a href="{{ route('solutions') }}#digital-health">Digital Health</a></li>

                        <li><a href="{{ route('solutions') }}#maternal-neonatal-child-health">Maternal &amp; Newborn
                                Care</a></li>

                        <li><a href="{{ route('solutions') }}#healthcare-consulting">Consulting &amp; Market Entry</a>
                        </li>

                        <li><a href="{{ route('solutions') }}#capacity-development">Training &amp; Capacity</a></li>

                    </ul>

                </div>

                <!-- Products -->

                <div class="footer-column">

                    <h4>Products</h4>

                    <ul>

                        <li><a href="{{ route('products') }}#medthermo-box">MedThermo Box</a></li>

                        <li><a href="{{ route('products') }}#support-monitor">Support Monitor</a></li>

                        <li><a href="{{ route('products') }}#patient-monitoring-systems">Patient Monitoring</a></li>

                        <li><a href="{{ route('products') }}#digital-health-systems">Health Information Systems</a>
                        </li>

                        <li><a href="{{ route('products') }}#smart-healthcare-infrastructure">Smart Infrastructure</a>
                        </li>

                    </ul>

                </div>

                <!-- Contact -->

                <div class="footer-column">

                    <h4>Contact</h4>

                    <ul class="footer-contact">

                        <li>

                            <a href="https://www.google.com/maps?q={{ urlencode(config('company.address.full')) }}"
                                target="_blank" rel="noopener noreferrer">

                                <i class="fas fa-location-dot"></i>

                                <span>

                                    {{ config('company.address.line1') }},<br>

                                    {{ config('company.address.line2') }},<br>

                                    {{ config('company.address.city') }},
                                    {{ config('company.address.state') }},
                                    {{ config('company.address.country') }}.

                                </span>

                            </a>

                        </li>

                        @if (config('company.phone'))

                            <li>

                                <a href="tel:{{ preg_replace('/[^0-9+]/', '', config('company.phone')) }}">

                                    <i class="fas fa-phone"></i>

                                    <span>{{ config('company.phone') }}</span>

                                </a>

                            </li>

                        @endif

                        @if (config('company.email'))

                            <li>

                                <a href="mailto:{{ config('company.email') }}">

                                    <i class="fas fa-envelope"></i>

                                    <span>{{ config('company.email') }}</span>

                                </a>

                            </li>

                        @endif

                        <li>

                            <i class="fas fa-clock"></i>

                            <span>{{ config('company.hours') }}</span>

                        </li>

                    </ul>

                </div>

            </div>

        </div>

        <div class="footer-bottom">

            <div class="container">

                <p>

                    &copy; {{ date('Y') }} {{ strtoupper(config('company.legal_name')) }}. All Rights Reserved.

                </p>

                <div class="footer-legal">

                    <a href="{{ route('terms') }}" class="footer-privacy">

                        <i class="fas fa-file-contract"></i>

                        Terms &amp; Conditions

                    </a>

                    <a href="{{ route('privacy') }}" class="footer-privacy">

                        <i class="fas fa-shield-halved"></i>

                        Privacy

                    </a>

                    <a href="{{ route('cookies') }}" class="footer-privacy">

                        <i class="fas fa-cookie-bite"></i>

                        Cookies

                    </a>

                </div>

            </div>

        </div>

    </footer>

    @php
        // Digits only, in international format, for the wa.me deep link.
        $whatsappNumber = preg_replace('/\D+/', '', (string) config('company.whatsapp'));
    @endphp

    @if($whatsappNumber)

    <!--==================================
        WHATSAPP
===================================-->

    <a class="whatsapp-fab"
        href="https://wa.me/{{ $whatsappNumber }}?text={{ rawurlencode(config('company.whatsapp_message')) }}"
        target="_blank" rel="noopener noreferrer"
        aria-label="Chat with {{ config('company.name') }} on WhatsApp">

        <i class="fab fa-whatsapp" aria-hidden="true"></i>

    </a>

    @endif

    <!--==================================
        SCROLL TO TOP
===================================-->

    <button id="scrollTop" aria-label="Scroll to top">

        <svg class="progress-ring" width="60" height="60">

            <circle class="progress-ring-bg" cx="30" cy="30" r="26" />

            <circle class="progress-ring-circle" cx="30" cy="30" r="26" />

        </svg>

        <i class="fas fa-arrow-up"></i>

    </button>

    @include('partials.cookie-banner')

    <!-- Swiper -->

    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    <!-- Main JS -->

    <script src="{{ asset('js/app.js') }}"></script>

    <!-- Cookie Consent JS -->

    <script src="{{ asset('js/cookie-consent.js') }}"></script>

    @yield('scripts')

</body>

</html>
