@extends('layouts.service')

@section('title', $title)
@section('description', $description)

@section('content')
<main class="pg-about" id="top">

  <section class="hero">
    <div class="hero-grid"></div>
    <div class="wrap hero-inner" style="grid-template-columns:1fr;">
      <div>
        @include('partials.crumbs', ['crumbs' => $crumbs])
        <div class="eyebrow">{{ $eyebrow }}</div>
        <h1>{{ $h1 }}</h1>
        <p class="hero-sub">{{ $sub }}</p>
        <div class="hero-ctas">
          <a href="#audit" class="btn btn-primary">Get a Free Quote</a>
          <a href="{{ route('pricing') }}" class="btn btn-ghost">Pricing &amp; models</a>
        </div>
        <div class="proof-strip">
          <span class="proof-chip">Reply within 48 hours</span>
          <span class="proof-chip">UAE · USA · UK · Canada</span>
          <span class="proof-chip">Written scope first</span>
        </div>
      </div>
    </div>
  </section>

  @if (! empty($points))
  <section class="section">
    <div class="wrap">
      <div class="section-head reveal">
        <h2>{{ $pointsHeading ?? 'What you get' }}</h2>
      </div>
      <div class="div-grid reveal">
        @foreach ($points as $p)
          <article class="div-card">
            <h3>{{ $p['title'] }}</h3>
            @if (! empty($p['text']))<p>{{ $p['text'] }}</p>@endif
          </article>
        @endforeach
      </div>
    </div>
  </section>
  @endif

  @if (! empty($bestFor))
  <section class="section tight">
    <div class="wrap" style="max-width:820px;">
      <div class="section-head reveal"><h2>Best when</h2></div>
      <div class="why-list reveal" style="grid-template-columns:1fr;">
        @foreach ($bestFor as $i => $b)
          <div class="why-row"><span class="num mono">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span><div><h3>{{ $b }}</h3></div></div>
        @endforeach
      </div>
    </div>
  </section>
  @endif

  @if (! empty($steps))
  <section class="section tight">
    <div class="wrap">
      <div class="section-head reveal"><h2>{{ $stepsHeading ?? 'Process' }}</h2></div>
      <div class="why-list reveal">
        @foreach ($steps as $i => $s)
          <div class="why-row"><span class="num mono">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span><div><h3>{{ $s['title'] }}</h3><p>{{ $s['text'] }}</p></div></div>
        @endforeach
      </div>
    </div>
  </section>
  @endif

  @if (! empty($links))
  <section class="section tight">
    <div class="wrap">
      <div class="section-head reveal"><h2>{{ $linksHeading ?? 'Related' }}</h2></div>
      <div class="div-grid reveal">
        @foreach ($links as $l)
          <a class="div-card" href="{{ $l['url'] }}">
            <h3>{{ $l['title'] }}</h3>
            @if (! empty($l['text']))<p>{{ $l['text'] }}</p>@endif
          </a>
        @endforeach
      </div>
    </div>
  </section>
  @endif

  @if (! empty($faqs))
  <section class="section" id="faq">
    <div class="wrap" style="max-width:820px;">
      <div class="section-head reveal"><div class="eyebrow">FAQ</div><h2>Questions, answered</h2></div>
      <div class="reveal">
        @foreach ($faqs as $i => $f)
          <details class="faq-item" @if ($i === 0) open @endif>
            <summary>{{ $f['q'] }}</summary>
            <p>{{ $f['a'] }}</p>
          </details>
        @endforeach
      </div>
    </div>
  </section>
  @push('schema')
  <script type="application/ld+json">{!! json_encode(['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => array_map(fn ($f) => ['@type' => 'Question', 'name' => $f['q'], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['a']]], $faqs)], JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE) !!}</script>
  @endpush
  @endif

</main>
@endsection
