<div class="breadcrumb">
  <a href="{{ url('/') }}">Ventixora</a>
  @foreach ($crumbs as $c)
    <span class="sep">/</span>
    @if (! empty($c['url']))
      <a href="{{ $c['url'] }}">{{ $c['label'] }}</a>
    @else
      <span class="current">{{ $c['label'] }}</span>
    @endif
  @endforeach
</div>
