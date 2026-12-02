@php
  $all = collect(config('vintexora.services'))->merge(config('catalog.more_services'))->keyBy('slug');
  $groups = [
    'Build & Design' => ['web-design-development', 'ecommerce-solutions', 'mobile-app-development', 'custom-software-development', 'ui-ux-design'],
    'Grow & Automate' => ['digital-marketing', 'branding-visual-identity', 'ai-business-automation', 'data-analytics', 'product-engineering-mvp'],
    'Run & Protect' => ['pos-solutions', 'hosting-maintenance-it', 'software-quality-assurance', 'cyber-security', 'devops-cloud'],
  ];
  $icons = [
    'web-design-development' => '<rect x="3" y="4" width="18" height="14" rx="2"/><path d="M3 9h18M8 21h8"/>',
    'ecommerce-solutions' => '<path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><path d="M3 6h18M16 10a4 4 0 0 1-8 0"/>',
    'hosting-maintenance-it' => '<rect x="3" y="3" width="18" height="7" rx="1.5"/><rect x="3" y="14" width="18" height="7" rx="1.5"/><path d="M7 6.5h.01M7 17.5h.01"/>',
    'branding-visual-identity' => '<circle cx="13.5" cy="6.5" r="2.5"/><circle cx="6.5" cy="12" r="2.5"/><circle cx="17.5" cy="15.5" r="2.5"/><path d="M12 22a10 10 0 1 1 10-10c0 2-1.5 3-3 3h-2.5"/>',
    'digital-marketing' => '<path d="M3 11l18-8-8 18-2-8z"/>',
    'mobile-app-development' => '<rect x="6" y="2" width="12" height="20" rx="2.5"/><path d="M11 18h2"/>',
    'ai-business-automation' => '<rect x="5" y="8" width="14" height="11" rx="3"/><path d="M12 8V4M9 13h.01M15 13h.01M2 13h3M19 13h3"/>',
    'software-quality-assurance' => '<path d="M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6z"/><path d="M8.5 12l2.5 2.5 4.5-5"/>',
    'pos-solutions' => '<rect x="4" y="3" width="16" height="12" rx="2"/><path d="M8 19h8M12 15v4M8 7h8M8 10h5"/>',
    'custom-software-development' => '<path d="M8 8l-5 4 5 4M16 8l5 4-5 4M14 5l-4 14"/>',
    'ui-ux-design' => '<path d="M12 20h9M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4z"/>',
    'cyber-security' => '<rect x="5" y="11" width="14" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/>',
    'devops-cloud' => '<path d="M18 10a6 6 0 0 0-11.6-1.5A4.5 4.5 0 0 0 7 18h11a4 4 0 0 0 0-8z"/>',
    'product-engineering-mvp' => '<path d="M5 15c-1.5 1.5-2 5-2 5s3.5-.5 5-2M12 15l-3-3a22 22 0 0 1 2-4 12 12 0 0 1 11-5c0 3-1 8-5 11a22 22 0 0 1-4 2z"/>',
    'data-analytics' => '<path d="M4 20V10M10 20V4M16 20v-8M22 20H2"/>',
  ];
@endphp
<div class="drop" id="servicesDrop">
  <div class="drop-panel mega">
    <div class="mega-cols">
      @foreach ($groups as $label => $slugs)
        <div class="mega-col">
          <h5>{{ $label }}</h5>
          @foreach ($slugs as $slug)
            @php $svc = $all[$slug]; @endphp
            <a class="mega-link {{ request()->is('services/'.$slug) ? 'is-on' : '' }}" href="{{ route('services.show', $slug) }}">
              <span class="mega-ico"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">{!! $icons[$slug] ?? '' !!}</svg></span>
              <span class="mega-txt"><b>{{ $svc['nav'] }}</b><small>{{ \Illuminate\Support\Str::limit($svc['short'], 46) }}</small></span>
            </a>
          @endforeach
        </div>
      @endforeach
    </div>
    <div class="mega-foot">
      <a href="{{ route('services.index') }}">All 15 services <span aria-hidden="true">→</span></a>
      <a href="{{ route('hire.index') }}">Hire talent <span aria-hidden="true">→</span></a>
      <a href="{{ route('pricing') }}">Pricing &amp; models <span aria-hidden="true">→</span></a>
    </div>
  </div>
</div>
