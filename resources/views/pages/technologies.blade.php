@extends('layouts.service')

@section('title', 'Technologies & Tech Stack | Ventixora')
@section('description', 'Front-end, back-end, mobile, CMS, data, AI, cloud, DevOps and QA technologies Ventixora works with for clients in the UAE, USA, UK and Canada.')

@section('content')
<main class="pg-about" id="top">
  <section class="hero">
    <div class="hero-grid"></div>
    <div class="wrap hero-inner" style="grid-template-columns:1fr;">
      <div>
        @include('partials.crumbs', ['crumbs' => [['label' => 'Technologies', 'url' => '']]])
        <div class="eyebrow">Technologies</div>
        <h1>The right stack for the job, not the fashionable one.</h1>
        <p class="hero-sub">We pick technology for your team, budget and lifespan. If your stack is not listed, ask: we will say honestly whether we are a good fit.</p>
        <div class="hero-ctas">
          <a href="{{ route('hire.index') }}" class="btn btn-primary">Hire by stack</a>
          <a href="{{ route('contact') }}" class="btn btn-ghost">Ask about your stack</a>
        </div>
      </div>
    </div>
  </section>

  <section class="section" style="padding-top:0;">
    <div class="wrap">
      @foreach ($groups as $group => $items)
        <div class="section-head reveal" style="margin-top:28px;"><h2>{{ $group }}</h2></div>
        <div class="proof-strip reveal">
          @foreach ($items as $t)<span class="proof-chip">{{ $t }}</span>@endforeach
        </div>
      @endforeach
    </div>
  </section>
</main>
@endsection
