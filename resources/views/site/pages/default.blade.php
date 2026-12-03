@extends('layouts.site')

@php
    // Per-page hero illustration (file, alt, width, height). Pages not listed keep a text-only hero.
    $heroArt = [
        'about' => ['about-team.svg', 'Illustration of our connected team of 50+ developers, designers and specialists', 480, 380],
        'services' => ['service-development.svg', 'Illustration of website development with code, a terminal and tools', 480, 360],
        'industries' => ['global-reach.svg', 'Illustration of worldwide reach across the UK, Europe, US, Australia and New Zealand', 480, 380],
        'how-it-works' => ['process-steps.svg', 'Illustration of our four-step website process from enquiry to launch', 480, 380],
        'portfolio' => ['service-web-design.svg', 'Illustration of the kinds of websites we design and build', 480, 360],
        'website-design' => ['service-web-design.svg', 'Website design illustration with an artboard, layout blocks and colour swatches', 480, 360],
        'ecommerce-website-development' => ['service-ecommerce.svg', 'E-commerce illustration with product cards, a shopping cart and secure checkout', 480, 360],
        'website-redesign' => ['service-redesign.svg', 'Website redesign illustration showing an outdated site modernised into a fast one', 480, 360],
        'website-maintenance' => ['service-maintenance.svg', 'Website maintenance illustration with a security shield, gear and uptime check', 480, 360],
        'seo-services' => ['service-seo.svg', 'SEO illustration with a magnifier over a rising search-ranking graph', 480, 360],
        'business-automation' => ['business-automation.svg', 'Business automation illustration with tasks flowing through gears into a completed result', 480, 360],
        'ai-agents-chatbots' => ['ai-agents.svg', 'AI agents and chatbots illustration of an assistant answering a customer instantly in chat', 480, 360],
        'crm-development' => ['crm.svg', 'CRM illustration of a sales pipeline with contact cards moving from lead to won deal', 480, 360],
        'whatsapp-omnichannel' => ['whatsapp-omnichannel.svg', 'Omnichannel messaging illustration with WhatsApp, email and chat flowing into one shared inbox', 480, 360],
        'custom-web-applications' => ['custom-web-apps.svg', 'Custom web application illustration of a dashboard with components, charts and panels', 480, 360],
        'api-integration' => ['api-integration.svg', 'API integration illustration of separate tools connected through a central hub with data flowing between them', 480, 360],
        'faq' => ['faq-help.svg', 'FAQ and help illustration with question-and-answer chat bubbles and an open help panel', 480, 360],
    ][$page->slug] ?? null;
@endphp
@section('content')
<section class="page-hero{{ $heroArt ? ' page-hero--media' : '' }}">
    <div class="hero-grid"></div>
    <div class="container">
        <div class="page-hero-copy">
            <span class="eyebrow" data-reveal>{{ $page->title }}</span>
            <h1 data-reveal data-delay="1">{{ $page->title }}</h1>
            @if ($page->excerpt)<p data-reveal data-delay="2">{{ $page->excerpt }}</p>@endif
            <div class="breadcrumb" data-reveal data-delay="3"><a href="{{ url('/') }}">Home</a><span class="sep">/</span><span>{{ $page->title }}</span></div>
        </div>
        @if ($heroArt)
            <div class="page-hero-art" data-reveal data-delay="2">
                <img src="{{ asset('img/illustrations/'.$heroArt[0]) }}" width="{{ $heroArt[2] }}" height="{{ $heroArt[3] }}" loading="lazy" decoding="async" alt="{{ $heroArt[1] }}">
            </div>
        @endif
    </div>
</section>
@include('partials.site.breadcrumb-schema', ['crumbs' => [
    ['name' => 'Home', 'url' => url('/')],
    ['name' => $page->title, 'url' => url('/'.$page->slug)],
]])

@if ($page->sections->where('is_visible', true)->isNotEmpty())
    {{-- Page-builder sections --}}
    @foreach ($page->sections->where('is_visible', true) as $section)
        @include('partials.site.sections.' . $section->type, [
            'data' => $section->data ?? [],
            'packages' => $packages ?? collect(),
            'posts' => $posts ?? collect(),
        ])
    @endforeach
@elseif (!empty($packages) && $packages->isNotEmpty())
    {{-- Services page fallback: pricing teaser --}}
    <section class="section section--tight">
        <div class="container">
            <div class="section-head center" data-reveal><span class="eyebrow eyebrow--violet">Packages</span><h2 class="section-title">Affordable website packages</h2></div>
            <div class="pricing-grid">
                @foreach ($packages as $package)
                    @include('partials.site.package-card')
                @endforeach
            </div>
        </div>
    </section>
@endif

<section class="section section--tight">
    <div class="container">
        <div class="cta-band" data-reveal>
            <span class="eyebrow">Get Started</span>
            <h2>Launch your professional website</h2>
            <p>Submit your requirements and get a free quote plus a 15-minute review meeting.</p>
            <div class="cta-actions"><a href="{{ url('/contact') }}" class="btn btn-primary btn-lg">Get Your Website <span class="ico" data-icon="arrow"></span></a></div>
        </div>
    </div>
</section>
@endsection
