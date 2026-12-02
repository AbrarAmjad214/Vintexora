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
        @isset($cta)
        <div class="hero-ctas">
          <a href="{{ $cta['url'] }}" class="btn btn-primary">{{ $cta['label'] }}</a>
          <a href="{{ route('pricing') }}" class="btn btn-ghost">Pricing &amp; models</a>
        </div>
        @endisset
      </div>
    </div>
  </section>

  <section class="section" style="padding-top:0;">
    <div class="wrap">
      @isset($groups)
        @foreach ($groups as $group => $items)
          <div class="section-head reveal" style="margin-top:28px;"><h2>{{ $group }}</h2></div>
          <div class="div-grid reveal">
            @foreach ($items as $it)
              <a class="div-card" href="{{ $it['url'] }}">
                @if (! empty($it['small']))<small>{{ $it['small'] }}</small>@endif
                <h3>{{ $it['title'] }}</h3>
                @if (! empty($it['text']))<p>{{ $it['text'] }}</p>@endif
              </a>
            @endforeach
          </div>
        @endforeach
      @else
        <div class="div-grid reveal">
          @foreach ($items as $it)
            <a class="div-card" href="{{ $it['url'] }}">
              @if (! empty($it['small']))<small>{{ $it['small'] }}</small>@endif
              <h3>{{ $it['title'] }}</h3>
              @if (! empty($it['text']))<p>{{ $it['text'] }}</p>@endif
            </a>
          @endforeach
        </div>
      @endisset
    </div>
  </section>

</main>
@endsection
