@php
    $d = $data ?? [];
    // Only render genuine Q&A (both question and answer filled); an empty FAQ section stays invisible.
    $items = array_values(array_filter($d['items'] ?? [], fn ($i) => filled($i['question'] ?? null) && filled($i['answer'] ?? null)));
@endphp
@if (! empty($items))
<section class="section">
    <div class="container">
        <div class="faq-split">
            <div data-reveal>
                @if (!empty($d['eyebrow']))<span class="eyebrow">{{ $d['eyebrow'] }}</span>@endif
                <h2 class="section-title">{{ $d['heading'] ?? 'Frequently asked questions' }}</h2>
                <div class="faq-art">
                    <img src="{{ asset('img/illustrations/faq-help.svg') }}" width="480" height="360" loading="lazy" decoding="async" alt="Illustration of frequently asked questions shown as question-and-answer chat bubbles">
                </div>
            </div>
            <div class="faq-list" data-reveal data-delay="1">
                @foreach ($items as $item)
                    <div class="faq-item"><button class="faq-q" type="button">{{ $item['question'] }} <span class="pm" data-icon="plus" data-size="16"></span></button><div class="faq-a"><p>{{ $item['answer'] }}</p></div></div>
                @endforeach
            </div>
        </div>
    </div>
</section>
@push('schema')
<script type="application/ld+json">
{!! json_encode(['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => collect($items)->map(fn ($i) => ['@type' => 'Question', 'name' => $i['question'], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => strip_tags($i['answer'])]])->values()->all()], JSON_UNESCAPED_SLASHES) !!}
</script>
@endpush
@endif
