@extends('layouts.service')

@section('title', $title)
@section('description', $h1.' for Ventixora, covering services in the UAE, USA, UK and Canada.')

@section('content')
<main class="pg-about" id="top">
  <section class="hero">
    <div class="hero-grid"></div>
    <div class="wrap hero-inner" style="grid-template-columns:1fr;">
      <div>
        @include('partials.crumbs', ['crumbs' => [['label' => $h1, 'url' => '']]])
        <h1>{{ $h1 }}</h1>
        <p class="hero-sub">Last updated {{ now()->format('F Y') }}. This is a general summary and should be reviewed by your legal adviser before reliance.</p>
      </div>
    </div>
  </section>
  <section class="section" style="padding-top:0;">
    <div class="wrap prose reveal" style="max-width:760px;">
      @foreach ($sections as [$head, $body])
        <h2 style="font-size:clamp(20px,2.4vw,26px);margin:28px 0 10px;">{{ $head }}</h2>
        <p>{{ $body }}</p>
      @endforeach
    </div>
  </section>
</main>
@endsection
