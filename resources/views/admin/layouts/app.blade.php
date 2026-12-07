<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}?v={{ @filemtime(public_path('images/favicon.png')) }}">
    <title>@yield('title', 'Admin') | {{ config('company.short_name') }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/brand.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>
<div class="admin-shell">

    <aside class="admin-sidebar">

        <div class="admin-brand">

            @include('partials.brand', ['variant' => 'light'])

            <div>

                <h3>ADMIN PANEL</h3>

                <p>{{ strtoupper(config('company.suffix')) }}</p>

            </div>

        </div>

        <nav class="admin-nav">

            <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="fas fa-gauge-high"></i> Dashboard
            </a>

            <a href="{{ route('admin.contacts') }}" class="{{ request()->routeIs('admin.contacts*') ? 'active' : '' }}">
                <i class="fas fa-inbox"></i> Enquiries
            </a>

            <a href="{{ route('admin.subscribers') }}" class="{{ request()->routeIs('admin.subscribers') ? 'active' : '' }}">
                <i class="fas fa-users"></i> Subscribers
            </a>

            <a href="{{ route('admin.newsletter') }}" class="{{ request()->routeIs('admin.newsletter') ? 'active' : '' }}">
                <i class="fas fa-paper-plane"></i> Newsletter
            </a>

            <a href="{{ route('admin.pages') }}" class="{{ request()->routeIs('admin.pages*') ? 'active' : '' }}">
                <i class="fas fa-file-lines"></i> Pages &amp; Content
            </a>

            <a href="{{ route('admin.gallery') }}" class="{{ request()->routeIs('admin.gallery*') ? 'active' : '' }}">
                <i class="fas fa-images"></i> Gallery
            </a>

            <a href="{{ route('admin.posts') }}" class="{{ request()->routeIs('admin.posts*') ? 'active' : '' }}">
                <i class="fas fa-newspaper"></i> Insights
            </a>

            <a href="{{ route('home') }}" target="_blank">
                <i class="fas fa-globe"></i> View Website
            </a>

        </nav>

        <div class="admin-sidebar-foot">

            {{ config('company.name') }}<br>
            Admin Area v1.0

        </div>

    </aside>

    <main class="admin-main">

        <header class="admin-topbar">

            <h1>@yield('title', 'Dashboard')</h1>

            <div class="admin-user">

                <span><i class="fas fa-user-shield"></i> {{ session('admin_name') }}</span>

                <form method="POST" action="{{ route('admin.logout') }}">

                    @csrf

                    <button type="submit" class="admin-logout">

                        <i class="fas fa-right-from-bracket"></i> Logout

                    </button>

                </form>

            </div>

        </header>

        <div class="admin-content">

            @if(session('success'))

            <div class="alert alert-success">

                <i class="fas fa-circle-check"></i> {{ session('success') }}

            </div>

            @endif

            @if(session('error'))

            <div class="alert alert-error">

                <i class="fas fa-circle-exclamation"></i> {{ session('error') }}

            </div>

            @endif

            @yield('content')

        </div>

    </main>

</div>
</body>
</html>
