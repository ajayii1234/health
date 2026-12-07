@php
    // Brand lockup. The default variant shows the official logo mark next to the
    // wordmark rendered in the page font, so the name stays crisp at any size and
    // can invert on dark panels. The "full" variant uses the complete official
    // artwork (mark, wordmark and tagline) for roomy places like the login card.
    $variant = $variant ?? 'dark';
@endphp

@if ($variant === 'full')

    <span class="brand-lockup brand-lockup--full">

        <img src="{{ asset('images/logo-full.png') }}?v={{ @filemtime(public_path('images/logo-full.png')) }}"
            alt="{{ config('company.name') }} logo">

    </span>

@else

    <span class="brand-lockup brand-lockup--{{ $variant }}">

        <span class="brand-lockup-mark">

            <img src="{{ asset('images/logo-mark.png') }}?v={{ @filemtime(public_path('images/logo-mark.png')) }}"
                alt="{{ config('company.name') }} logo">

        </span>

        <span class="brand-lockup-text">

            <strong>{{ config('company.short_name') }}</strong>

            <em>{{ config('company.suffix') }} Ltd</em>

        </span>

    </span>

@endif
