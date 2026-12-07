@extends('layouts.app')

@section('title', 'Insights | '.config('company.name'))

@section('meta_description', 'Articles, deployment notes and clinical technology insights from Ebukamgor MedTech Ltd.')

@section('content')
<!--==================================
        BLOG HERO
===================================-->

<section class="page-hero blog-hero" style="background-image:url('{{ cms_image('blog', 'hero_image') }}');background-size:cover;background-position:center;">

    <div class="hero-overlay"></div>

    <div class="container">

        <div class="page-hero-content reveal">

            <span class="page-subtitle">

                {!! cms('blog', 'hero_subtitle') !!}

            </span>

            <h1>

                {!! nl2br(e(cms('blog', 'hero_title'))) !!}

            </h1>

            <p>

                {!! nl2br(e(cms('blog', 'hero_text'))) !!}

            </p>

            <div class="breadcrumb">

                <a href="{{ route('home') }}">

                    Home

                </a>

                <span>/</span>

                <span>

                    Insights

                </span>

            </div>

        </div>

    </div>

</section>

@php($featured = $posts->first())
@php($rest = $posts->skip(1))

@if($featured)

<!--==================================
        FEATURED ARTICLE
===================================-->

<section class="featured-article">

    <div class="container">

        <div class="featured-grid">

            <!-- Image -->

            <div class="featured-image reveal-left">

                <img src="{{ \App\Support\Cms::imageUrl($featured->image_url) ?: asset('images/site/physician-desk.jpg') }}"
                    alt="{{ $featured->title }}">

                <span class="featured-category">

                    Featured Insight

                </span>

            </div>

            <!-- Content -->

            <div class="featured-content reveal-right">

                <span class="featured-tag">

                    Recommended Reading

                </span>

                <h2>

                    {{ $featured->title }}

                </h2>

                <div class="featured-meta">

                    <span>

                        <i class="far fa-calendar"></i>

                        {{ $featured->created_at->format('M d, Y') }}

                    </span>

                    <span>

                        <i class="far fa-building-columns"></i>

                        {{ config('company.name') }}

                    </span>

                </div>

                <p>

                    {{ $featured->excerpt }}

                </p>

                <a href="{{ route('blog.show', $featured->slug) }}" class="btn-primary">

                    Read Full Article

                    <i class="fas fa-arrow-right"></i>

                </a>

            </div>

        </div>

    </div>

</section>

@endif

<!--==================================
        LATEST ARTICLES
===================================-->

<section class="latest-articles">

    <div class="container">

        <div class="section-heading">

            <span>LATEST ARTICLES</span>

            <h2>{!! cms('blog', 'latest_heading') !!}</h2>

            <p>

                {!! nl2br(e(cms('blog', 'latest_intro'))) !!}

            </p>

        </div>

        <div class="articles-grid">

            @forelse($rest as $post)

            <article class="article-card reveal">

                <div class="article-image">

                    <img src="{{ \App\Support\Cms::imageUrl($post->image_url) ?: asset('images/site/physician-desk.jpg') }}"
                        alt="{{ $post->title }}">

                    <span>Insight</span>

                </div>

                <div class="article-content">

                    <div class="article-meta">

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

            @empty

            @if(! $featured)

            <p class="no-posts">New articles will be published here soon.</p>

            @endif

            @endforelse

        </div>

    </div>

</section>

<!--==================================
        INSIGHTS CTA
===================================-->

<section class="blog-cta">

    <div class="container">

        <div class="blog-service-cta">

            <div>

                <h2>

                    {!! cms('blog', 'cta_title') !!}

                </h2>

                <p>

                    {!! nl2br(e(cms('blog', 'cta_text'))) !!}

                </p>

            </div>

            <a href="{{ route('contact') }}#enquiry-form" class="btn-primary">

                Talk to Our Team

                <i class="fas fa-arrow-right"></i>

            </a>

        </div>

    </div>

</section>
@endsection
