<footer>
  <div class="wrap">
    <div class="footer-top">
      <div>
        <div class="footer-brand">
          <img src="{{ asset(config('seo.mark')) }}" alt="Ventixora logo" width="58" height="34">
          <span>VENTIXORA</span>
        </div>
        <p class="footer-tagline">Full-stack digital growth for businesses in the UAE, USA, UK and Canada — web, e-commerce, POS, marketing and automation.</p>
        <a href="#audit" class="btn btn-primary" style="margin-top:18px;">Get a Free Growth Audit</a>
      </div>
      <div class="footer-col footer-services">
        <h4>Services</h4>
        <ul>
          @foreach (config('vintexora.services') as $item)
            <li><a href="{{ route('services.show', $item['slug']) }}">{{ $item['nav'] }}</a></li>
          @endforeach
          @foreach (config('catalog.more_services') as $item)
            <li><a href="{{ route('services.show', $item['slug']) }}">{{ $item['nav'] }}</a></li>
          @endforeach
        </ul>
      </div>
      <div class="footer-col">
        <h4>Hire &amp; Industries</h4>
        <ul>
          <li><a href="{{ route('hire.index') }}">Hire Developers</a></li>
          <li><a href="{{ route('engagement.show', 'staff-augmentation') }}">Staff Augmentation</a></li>
          <li><a href="{{ route('engagement.show', 'dedicated-team') }}">Dedicated Team</a></li>
          <li><a href="{{ route('engagement.show', 'fixed-price-projects') }}">Fixed-Price Projects</a></li>
          <li><a href="{{ route('industries.index') }}">All Industries</a></li>
          @foreach (collect(config('catalog.industries'))->take(4) as $ind)
            <li><a href="{{ route('industries.show', $ind['slug']) }}">{{ $ind['title'] }}</a></li>
          @endforeach
          <li><a href="{{ route('technologies') }}">Technologies</a></li>
        </ul>
      </div>
      <div class="footer-col">
        <h4>Company</h4>
        <ul>
          <li><a href="{{ url('/') }}">Home</a></li>
          <li><a href="{{ route('about') }}">About</a></li>
          <li><a href="{{ route('markets') }}">Markets</a></li>
          <li><a href="{{ route('markets.show', 'uae') }}">United Arab Emirates</a></li>
          <li><a href="{{ route('markets.show', 'usa') }}">United States</a></li>
          <li><a href="{{ route('markets.show', 'uk') }}">United Kingdom</a></li>
          <li><a href="{{ route('markets.show', 'canada') }}">Canada</a></li>
          <li><a href="{{ route('how') }}">How We Work</a></li>
          <li><a href="{{ route('pricing') }}">Pricing</a></li>
          <li><a href="{{ route('contact') }}">Contact</a></li>
          <li><a href="{{ route('privacy') }}">Privacy Policy</a></li>
          <li><a href="{{ route('terms') }}">Terms</a></li>
          <li><a href="{{ route('cookies') }}">Cookies</a></li>
        </ul>
      </div>
    </div>
    <div class="footer-bottom">
      <p>© {{ date('Y') }} VENTIXORA · ventixora.com</p>
      <p>UAE · USA · UK · CANADA · <a href="{{ route('privacy') }}">Privacy</a></p>
    </div>
  </div>
</footer>
