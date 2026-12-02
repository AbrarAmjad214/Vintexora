@extends('layouts.service')

@section('title', 'Pricing & Engagement Models | Ventixora')
@section('description', 'How Ventixora prices work: fixed-price projects, dedicated teams, staff augmentation and monthly retainers for clients in the UAE, USA, UK and Canada.')

@section('content')
<main class="pg-about" id="top">
  <section class="hero">
    <div class="hero-grid"></div>
    <div class="wrap hero-inner" style="grid-template-columns:1fr;">
      <div>
        @include('partials.crumbs', ['crumbs' => [['label' => 'Pricing', 'url' => '']]])
        <div class="eyebrow">Pricing &amp; models</div>
        <h1>Four ways to pay. One written scope before any of them.</h1>
        <p class="hero-sub">We quote after a short scoping conversation so the price reflects your real roles, duration and time zone. Quotes can be issued in AED, USD, GBP or CAD.</p>
        <div class="hero-ctas">
          <a href="#audit" class="btn btn-primary">Get a Free Quote</a>
          <a href="{{ route('how') }}" class="btn btn-ghost">How we work</a>
        </div>
      </div>
    </div>
  </section>

  <section class="section" style="padding-top:0;">
    <div class="wrap">
      <div class="div-grid cols-2 reveal">
        @foreach ($models as $m)
          <article class="div-card">
            <small>{{ $m['for'] }}</small>
            <h3>{{ $m['title'] }}</h3>
            <p>{{ $m['text'] }}</p>
          </article>
        @endforeach
      </div>
    </div>
  </section>

  <section class="section tight">
    <div class="wrap">
      <div class="section-head reveal"><h2>Engagement models in detail</h2></div>
      <div class="div-grid reveal">
        @foreach ($engagement as $e)
          <a class="div-card" href="{{ route('engagement.show', $e['slug']) }}">
            <h3>{{ $e['title'] }}</h3>
            <p>{{ $e['short'] }}</p>
          </a>
        @endforeach
      </div>
    </div>
  </section>

  <section class="section tight">
    <div class="wrap" style="max-width:820px;">
      <div class="section-head reveal"><h2>What affects the price</h2></div>
      <div class="why-list reveal" style="grid-template-columns:1fr;">
        <div class="why-row"><span class="num mono">01</span><div><h3>Scope and complexity</h3><p>Integrations, user roles, languages and compliance needs move the estimate most.</p></div></div>
        <div class="why-row"><span class="num mono">02</span><div><h3>Team and seniority</h3><p>The mix of roles and experience levels you need.</p></div></div>
        <div class="why-row"><span class="num mono">03</span><div><h3>Timeline and overlap</h3><p>Urgent deadlines and strict time-zone overlap can change staffing.</p></div></div>
        <div class="why-row"><span class="num mono">04</span><div><h3>Third-party costs</h3><p>Hosting, licences, ad spend and app-store fees are billed at cost and listed separately.</p></div></div>
      </div>
    </div>
  </section>
</main>
@endsection
