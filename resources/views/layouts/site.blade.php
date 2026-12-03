<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#05060f">
    @include('partials.site.analytics')
    @include('partials.site.meta')
    <link rel="icon" type="image/svg+xml" href="{{ asset('img/favicon.svg') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('img/favicon-32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('img/favicon-16.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('img/apple-touch-icon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    {{-- Load Google Fonts without blocking first paint; display=swap keeps text visible. --}}
    <link rel="preload" as="style" href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Manrope:wght@400..800&display=swap" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Manrope:wght@400..800&display=swap"></noscript>
    @vite(['resources/css/site.css', 'resources/js/site.js'])
    <link rel="stylesheet" href="{{ asset('css/cms.css') }}?v=1">
    @stack('schema')
    @stack('head')
</head>
<body>
    @php $gtmId = trim((string) ($settings['google_tag_manager_id'] ?? '')); @endphp
    @if ($gtmId !== '' && ! request()->is('admin*') && preg_match('/^GTM-[A-Z0-9]+$/i', $gtmId))
    <!-- Google Tag Manager (noscript) -->
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id={{ $gtmId }}" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
    <!-- End Google Tag Manager (noscript) -->
    @endif
    @include('partials.site.header')

    <main>
        @yield('content')
    </main>

    @include('partials.site.floating')
    @include('partials.site.footer')
    @stack('scripts')
</body>
</html>
