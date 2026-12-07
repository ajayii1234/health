@extends('layouts.app')

@section('title', $post->title.' | '.config('company.short_name').' Insights')

@section('meta_description', $post->excerpt ?? config('company.description'))

@section('content')
<!--==================================
        BLOG POST HERO
===================================-->

<section class="page-hero blog-hero">

    <div class="hero-overlay"></div>

    <div class="container">

        <div class="page-hero-content reveal">

            <span class="page-subtitle">

                CLINICAL TECHNOLOGY INSIGHTS

            </span>

            <h1>

                {{ $post->title }}

            </h1>

            <p>

                {{ $post->excerpt }}

            </p>

            <div class="breadcrumb">

                <a href="{{ route('home') }}">

                    Home

                </a>

                <span>/</span>

                <a href="{{ route('blog') }}">

                    Insights

                </a>

                <span>/</span>

                <span>

                    {{ \Illuminate\Support\Str::limit($post->title, 40) }}

                </span>

            </div>

        </div>

    </div>

</section>

<!--==================================
        ARTICLE CONTENT
===================================-->

<section class="blog-post-section">

    <div class="container">

        <article class="blog-post-content">

            @if(\App\Support\Cms::imageUrl($post->image_url))

            <img src="{{ \App\Support\Cms::imageUrl($post->image_url) }}" alt="{{ $post->title }}" class="blog-post-cover">

            @endif

            <div class="blog-post-meta">

                <span>

                    <i class="fas fa-calendar-alt"></i>

                    {{ $post->created_at->format('F d, Y') }}

                </span>

                <span>

                    <i class="fas fa-building-columns"></i>

                    {{ config('company.name') }}

                </span>

            </div>

            <div class="blog-post-body">

                {!! nl2br(e($post->body)) !!}

            </div>

            <div class="blog-post-back">

                <a href="{{ route('blog') }}" class="btn-primary">

                    <i class="fas fa-arrow-left"></i>

                    Back to Insights

                </a>

            </div>

        </article>

    </div>

</section>

@if($related->isNotEmpty())

<!--==================================
        RELATED ARTICLES
===================================-->

<section class="latest-articles">

    <div class="container">

        <div class="section-heading">

            <span>RELATED READING</span>

            <h2>More Insights</h2>

        </div>

        <div class="articles-grid">

            @foreach($related as $item)

            <article class="article-card reveal">

                <div class="article-image">

                    <img src="{{ \App\Support\Cms::imageUrl($item->image_url) ?: asset('images/site/physician-desk.jpg') }}"
                        alt="{{ $item->title }}">

                    <span>Insight</span>

                </div>

                <div class="article-content">

                    <div class="article-meta">

                        <span>

                            <i class="fas fa-calendar-alt"></i>

                            {{ $item->created_at->format('M d, Y') }}

                        </span>

                    </div>

                    <h3>

                        {{ $item->title }}

                    </h3>

                    <p>

                        {{ $item->excerpt }}

                    </p>

                    <a href="{{ route('blog.show', $item->slug) }}">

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
@endsection
