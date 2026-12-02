@extends('layouts.service')

@section('title', 'How We Work | Process & Delivery | Ventixora')
@section('description', 'Ventixora’s delivery method: diagnose, scope, design, build in sprints, prove and launch, with written scope and sign-off at every stage.')

@section('content')
<main class="pg-about" id="top">
  <section class="hero">
    <div class="hero-grid"></div>
    <div class="wrap hero-inner" style="grid-template-columns:1fr;">
      <div>
        @include('partials.crumbs', ['crumbs' => [['label' => 'How we work', 'url' => '']]])
        <div class="eyebrow">Method</div>
        <h1>Written scope, visible progress, agreed sign-off.</h1>
        <p class="hero-sub">Every engagement follows the same six stages. You always know what is done, what is next and what you need to decide.</p>
        <div class="hero-ctas">
          <a href="#audit" class="btn btn-primary">Start with a free audit</a>
          <a href="{{ route('pricing') }}" class="btn btn-ghost">Pricing &amp; models</a>
        </div>
      </div>
    </div>
  </section>

  <section class="section" style="padding-top:0;">
    <div class="wrap">
      <div class="why-list reveal">
        @foreach ($steps as $i => $s)
          <div class="why-row"><span class="num mono">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span><div><h3>{{ $s['title'] }}</h3><p>{{ $s['text'] }}</p></div></div>
        @endforeach
      </div>
    </div>
  </section>

  <section class="section tight">
    <div class="wrap">
      <div class="section-head reveal">
        <div class="eyebrow">Fit check</div>
        <h2>Is this the right fit?</h2>
      </div>
      <div class="div-grid cols-2 reveal">
        <article class="div-card"><h3>Good fit</h3><p>You have a real business problem, a decision-maker we can reach, and you want a written scope and honest estimates.</p></article>
        <article class="div-card"><h3>Probably not a fit</h3><p>You need a guaranteed outcome we cannot control, the cheapest possible quote with no scope, or work we are not able to do well. We will say so and point you elsewhere.</p></article>
      </div>
    </div>
  </section>
</main>
@endsection
