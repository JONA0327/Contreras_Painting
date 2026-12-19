<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $metaTitle ?? config('site.name') }}</title>
    <meta name="description" content="{{ $metaDescription ?? config('site.footer_description') }}">
    <link rel="canonical" href="{{ url()->current() }}">

    {{-- Open Graph & Social Meta --}}
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ $site['name'] }}">
    <meta property="og:title" content="{{ $metaTitle ?? $site['name'] }}">
    <meta property="og:description" content="{{ $metaDescription ?? $site['footer_description'] }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ asset('images/hero-exterior-home.jpg') }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $metaTitle ?? $site['name'] }}">
    <meta name="twitter:description" content="{{ $metaDescription ?? $site['footer_description'] }}">

    {{-- Brand Favicon --}}
    <link rel="icon" type="image/png" href="{{ asset('images/logo-contreras-painting.png') }}">

    {{-- Brand Fonts matching contreraspaintingservices.com (Exo + Inter) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Exo:wght@600;700;800;900&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Global LocalBusiness / HousePainter Schema --}}
    <x-schema-local-business />

    {{-- Optional Page-Specific Breadcrumb & FAQ Schemas --}}
    @if(!empty($breadcrumbs))
        <x-schema-breadcrumbs :items="$breadcrumbs" />
    @endif

    @stack('head-schemas')
</head>
<body
    x-data="{ quoteModalOpen: false, quoteModalService: '' }"
    @open-quote-modal.window="quoteModalService = $event.detail?.service || ''; quoteModalOpen = true"
    @keydown.escape.window="quoteModalOpen = false"
    class="flex min-h-screen flex-col pb-[72px] md:pb-0"
>
    <x-header />

    <main class="flex-1">
        @yield('content')
    </main>

    <x-footer />

    <x-quote-modal />
    <x-mobile-sticky-bar />

    @stack('scripts')
</body>
</html>
