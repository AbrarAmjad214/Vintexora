@extends('layouts.service')

@section('title', $m['name'].' Digital Agency: Web, Software, POS & Marketing | Ventixora')
@section('description', $m['sub'].' Currency: '.$m['currency'].'. Cities: '.implode(', ', $m['cities']).'.')

@section('content')
<main class="pg-about" id="top">
  <section class="hero">
    <div class="hero-grid"></div>
    <div class="wrap hero-inner" style="grid-template-columns:1fr;">
      <div>
        @include('partials.crumbs', ['crumbs' => [['label' => 'Markets', 'url' => route('markets')], ['label' => $m['short'], 'url' => '']]])
        <div class="eyebrow">{{ $m['name'] }} · {{ $m['currency'] }}</div>
        <h1>{{ $m['h1'] }}</h1>
        <p class="hero-sub">{{ $m['sub'] }}</p>
        <div class="hero-ctas">
          <a href="#audit" class="btn btn-primary">Get a Free Growth Audit</a>
          <a href="{{ route('hire.index') }}" class="btn btn-ghost">Hire talent</a>
        </div>
        <div class="proof-strip">
          @foreach ($m['cities'] as $c)<span class="proof-chip">{{ $c }}</span>@endforeach
        </div>
      </div>
    </div>
  </section>

  <section class="section tight">
    <div class="wrap">
      <div class="section-head reveal">
        <div class="eyebrow">Local defaults</div>
        <h2>What we plan for in {{ $m['short'] }}</h2>
        <p>These are practical defaults, not legal advice. We confirm specifics with your accountant or counsel for each project.</p>
      </div>
      <div class="div-grid reveal">
        @foreach ($m['local'] as $l)
          <article class="div-card"><h3>{{ $l['title'] }}</h3><p>{{ $l['text'] }}</p></article>
        @endforeach
      </div>
    </div>
  </section>

  <section class="section tight">
    <div class="wrap">
      <div class="section-head reveal"><h2>Services for {{ $m['short'] }} businesses</h2></div>
      <div class="div-grid reveal">
        @foreach ($services as $s)
          <a class="div-card" href="{{ route('services.show', $s['slug']) }}">
            <h3>{{ $s['title'] }}</h3>
            <p>{{ $s['short'] }}</p>
          </a>
        @endforeach
      </div>
    </div>
  </section>

  <section class="section" id="faq">
    <div class="wrap" style="max-width:820px;">
      <div class="section-head reveal"><div class="eyebrow">FAQ</div><h2>{{ $m['short'] }} questions</h2></div>
      <div class="reveal">
        @foreach ($m['faq'] as $i => $f)
          <details class="faq-item" @if ($i === 0) open @endif><summary>{{ $f['q'] }}</summary><p>{{ $f['a'] }}</p></details>
        @endforeach
      </div>
      <p style="margin-top:24px;">Other markets:
        @foreach ($others as $k => $o)<a href="{{ route('markets.show', $k) }}">{{ $o['name'] }}</a>@if (! $loop->last) · @endif @endforeach
      </p>
    </div>
  </section>
</main>
@push('schema')
<script type="application/ld+json">{!! json_encode(['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => array_map(fn ($f) => ['@type' => 'Question', 'name' => $f['q'], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['a']]], $m['faq'])], JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE) !!}</script>
@endpush
@endsection
