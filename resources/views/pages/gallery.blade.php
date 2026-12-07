@extends('layouts.app')

@section('title', 'Equipment Gallery | '.config('company.name'))

@section('meta_description', 'Browse the medical equipment Ebukamgor MedTech Ltd supplies, installs and supports in Nigeria — patient monitors, ultrasound, neonatal incubators, diagnostic imaging, critical care and medical gas.')

@section('content')
<!--==================================
        GALLERY HERO
===================================-->

<section class="page-hero blog-hero" style="background-image:url('{{ cms_image('gallery', 'hero_image') }}');background-size:cover;background-position:center;">

    <div class="hero-overlay"></div>

    <div class="container">

        <div class="page-hero-content reveal">

            <span class="page-subtitle">

                {!! cms('gallery', 'hero_subtitle') !!}

            </span>

            <h1>

                {!! nl2br(e(cms('gallery', 'hero_title'))) !!}

            </h1>

            <p>

                {!! nl2br(e(cms('gallery', 'hero_text'))) !!}

            </p>

            <div class="breadcrumb">

                <a href="{{ route('home') }}">

                    Home

                </a>

                <span>/</span>

                <span>

                    Gallery

                </span>

            </div>

        </div>

    </div>

</section>

<!--==================================
        EQUIPMENT GALLERY
===================================-->

<section class="equipment-gallery">

    <div class="container">

        <div class="section-heading">

            <span>EQUIPMENT WE SUPPLY</span>

            <h2>{!! cms('gallery', 'gallery_heading') !!}</h2>

            <p>

                {!! nl2br(e(cms('gallery', 'gallery_intro'))) !!}

            </p>

        </div>

        @if($items->isEmpty())

            <div class="gallery-empty">

                <i class="fas fa-images"></i>

                <h3>Equipment photographs are being updated</h3>

                <p>

                    Please check back shortly, or

                    <a href="{{ route('contact') }}#enquiry-form">tell us what your facility needs</a>

                    and we will send the specification directly.

                </p>

            </div>

        @else

            <div class="gallery-filters" role="group" aria-label="Filter equipment by category">

                <button type="button" class="gallery-filter is-active" data-filter="all">

                    All Equipment

                </button>

                @foreach($categories as $category)

                    <button type="button" class="gallery-filter" data-filter="{{ $category }}">

                        {{ $category }}

                    </button>

                @endforeach

            </div>

            <div class="gallery-grid reveal" id="equipmentGallery">

                @foreach($items as $item)

                    <figure class="gallery-card" data-category="{{ $item->category }}">

                        <button type="button" class="gallery-card-media" data-full="{{ $item->image_url }}"
                            data-caption="{{ $item->title }}" data-category-label="{{ $item->category }}"
                            aria-label="View {{ $item->title }} larger">

                            <img src="{{ $item->image_url }}" alt="{{ $item->title }}" loading="lazy">

                            <span class="gallery-zoom"><i class="fas fa-expand"></i></span>

                        </button>

                        <figcaption>

                            @if($item->category)

                                <span class="gallery-category">{{ $item->category }}</span>

                            @endif

                            <h3>{{ $item->title }}</h3>

                            @if($item->description)

                                <p>{{ $item->description }}</p>

                            @endif

                        </figcaption>

                    </figure>

                @endforeach

            </div>

            <p class="gallery-note">

                <i class="fas fa-circle-info"></i>

                {{ cms('gallery', 'gallery_note') }}

            </p>

        @endif

    </div>

</section>

<!--==================================
        CTA
===================================-->

<section class="cta" style="background-image:url('{{ cms_image('gallery', 'cta_image') }}');background-size:cover;background-position:center;">

    <div class="cta-overlay"></div>

    <div class="container">

        <div class="cta-content reveal">

            <span>

                {!! cms('gallery', 'cta_eyebrow') !!}

            </span>

            <h2>

                {!! cms('gallery', 'cta_title') !!}

            </h2>

            <p>

                {!! nl2br(e(cms('gallery', 'cta_text'))) !!}

            </p>

            <div class="cta-buttons">

                <a href="{{ route('contact') }}#enquiry-form" class="btn-primary">

                    Request A Demonstration

                    <i class="fas fa-arrow-right"></i>

                </a>

                <a href="{{ route('products') }}" class="btn-secondary">

                    Explore Our Products

                </a>

            </div>

        </div>

    </div>

</section>

<!--==================================
        LIGHTBOX
===================================-->

<div class="gallery-lightbox" id="galleryLightbox" role="dialog" aria-modal="true" aria-label="Equipment image viewer" hidden>

    <button type="button" class="gallery-lightbox-close" data-close aria-label="Close image viewer">

        <i class="fas fa-times"></i>

    </button>

    <button type="button" class="gallery-lightbox-nav gallery-lightbox-prev" data-prev aria-label="Previous image">

        <i class="fas fa-chevron-left"></i>

    </button>

    <figure class="gallery-lightbox-figure">

        <img src="" alt="" id="galleryLightboxImage">

        <figcaption>

            <span id="galleryLightboxCategory"></span>

            <h3 id="galleryLightboxTitle"></h3>

        </figcaption>

    </figure>

    <button type="button" class="gallery-lightbox-nav gallery-lightbox-next" data-next aria-label="Next image">

        <i class="fas fa-chevron-right"></i>

    </button>

</div>
@endsection

@section('scripts')
<script>
    (function () {
        var grid = document.getElementById('equipmentGallery');
        var lightbox = document.getElementById('galleryLightbox');

        if (!grid || !lightbox) {
            return;
        }

        var cards = Array.prototype.slice.call(grid.querySelectorAll('.gallery-card'));
        var filters = Array.prototype.slice.call(document.querySelectorAll('.gallery-filter'));
        var image = document.getElementById('galleryLightboxImage');
        var title = document.getElementById('galleryLightboxTitle');
        var category = document.getElementById('galleryLightboxCategory');
        var visible = cards.slice();
        var current = 0;

        filters.forEach(function (filter) {
            filter.addEventListener('click', function () {
                var selected = filter.getAttribute('data-filter');

                filters.forEach(function (button) {
                    button.classList.toggle('is-active', button === filter);
                });

                cards.forEach(function (card) {
                    var match = selected === 'all' || card.getAttribute('data-category') === selected;
                    card.hidden = !match;
                });

                visible = cards.filter(function (card) {
                    return !card.hidden;
                });
            });
        });

        function show(index) {
            if (!visible.length) {
                return;
            }

            current = (index + visible.length) % visible.length;

            var media = visible[current].querySelector('.gallery-card-media');

            image.src = media.getAttribute('data-full');
            image.alt = media.getAttribute('data-caption');
            title.textContent = media.getAttribute('data-caption');
            category.textContent = media.getAttribute('data-category-label') || '';

            lightbox.hidden = false;
            document.body.classList.add('gallery-open');
        }

        function close() {
            lightbox.hidden = true;
            image.src = '';
            document.body.classList.remove('gallery-open');
        }

        cards.forEach(function (card) {
            card.querySelector('.gallery-card-media').addEventListener('click', function () {
                if (card.hidden) {
                    return;
                }

                visible = cards.filter(function (candidate) {
                    return !candidate.hidden;
                });

                show(visible.indexOf(card));
            });
        });

        lightbox.querySelector('[data-close]').addEventListener('click', close);
        lightbox.querySelector('[data-prev]').addEventListener('click', function () { show(current - 1); });
        lightbox.querySelector('[data-next]').addEventListener('click', function () { show(current + 1); });

        lightbox.addEventListener('click', function (event) {
            if (event.target === lightbox) {
                close();
            }
        });

        document.addEventListener('keydown', function (event) {
            if (lightbox.hidden) {
                return;
            }

            if (event.key === 'Escape') {
                close();
            } else if (event.key === 'ArrowLeft') {
                show(current - 1);
            } else if (event.key === 'ArrowRight') {
                show(current + 1);
            }
        });
    })();
</script>
@endsection
