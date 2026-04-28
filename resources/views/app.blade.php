<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    {{-- ============================================================
         SEO meta tags — served from Inertia page props via HandleInertiaRequests
         These are overridden per-page by the SEO component in React.
         For SSR / crawl-time HTML these defaults render first so bots
         always see real content.
    ============================================================ --}}
    <title inertia>{{ $page['props']['seo']['title'] ?? config('app.name', 'My Weight Loss Centre') }}</title>
    <meta head-key="description" name="description" content="{{ $page['props']['seo']['description'] ?? 'Regulated UK online pharmacy offering medically-supervised weight loss, hormone therapy and blood testing.' }}">
    <meta head-key="keywords" name="keywords" content="{{ $page['props']['seo']['keywords'] ?? 'weight loss, mounjaro, wegovy, online pharmacy UK, GLP-1' }}">
    <link head-key="canonical" rel="canonical" href="{{ $page['props']['seo']['canonical'] ?? url()->current() }}">
    <meta head-key="robots" name="robots" content="{{ $page['props']['seo']['robots'] ?? 'index, follow' }}">

    {{-- Open Graph --}}
    <meta head-key="og:title" property="og:title" content="{{ $page['props']['seo']['title'] ?? config('app.name') }}">
    <meta head-key="og:description" property="og:description" content="{{ $page['props']['seo']['description'] ?? '' }}">
    <meta head-key="og:image" property="og:image" content="{{ $page['props']['seo']['og_image'] ?? asset('front-end/images/og-default.jpg') }}">
    <meta head-key="og:url" property="og:url" content="{{ url()->current() }}">
    <meta head-key="og:type" property="og:type" content="{{ $page['props']['seo']['og_type'] ?? 'website' }}">
    <meta head-key="og:site_name" property="og:site_name" content="{{ config('app.name') }}">

    {{-- Twitter Card --}}
    <meta head-key="twitter:card" name="twitter:card" content="summary_large_image">
    <meta head-key="twitter:title" name="twitter:title" content="{{ $page['props']['seo']['title'] ?? config('app.name') }}">
    <meta head-key="twitter:description" name="twitter:description" content="{{ $page['props']['seo']['description'] ?? '' }}">
    <meta head-key="twitter:image" name="twitter:image" content="{{ $page['props']['seo']['og_image'] ?? asset('front-end/images/og-default.jpg') }}">

    {{-- JSON-LD structured data — rendered from page props --}}
    @if(!empty($page['props']['seo']['json_ld']))
        <script head-key="json-ld" type="application/ld+json">{!! json_encode($page['props']['seo']['json_ld'], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @endif

    {{-- Preconnect for perf / Core Web Vitals --}}
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link rel="preconnect" href="https://fonts.googleapis.com" crossorigin>

    {{-- Fonts --}}
    <link rel="stylesheet" href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&family=playfair-display:700,800&display=swap">

    {{-- Favicon --}}
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <link rel="icon" type="image/x-icon" href="/favicon.ico">

    @routes
    @viteReactRefresh
    @vite(['resources/css/app.css', 'resources/js/app.tsx'])
    @inertiaHead
</head>
<body class="font-sans antialiased bg-white text-[#1B3A4B]">
    @inertia
</body>
</html>
