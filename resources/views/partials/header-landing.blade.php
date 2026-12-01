<header class="site-header landing-header" id="siteHeader">
  <div class="container nav-wrap">
    <a class="logo" href="/" aria-label="No More Flats - Mobile Tyre Fitting">
      <img src="{{ asset('assets/logo-nomoreflat.png') }}" alt="No More Flats - Mobile Tyre Fitting" class="site-logo">
    </a>
    <div class="header-actions landing-header-actions">
      <a class="nav-call" href="tel:{{ preg_replace('/\s+/','',(string)config('nmf.phone')) }}"><strong>Call: {{ config('nmf.phone') }}</strong></a>
      <a class="nav-whatsapp" href="https://wa.me/{{ config('nmf.whatsapp') }}" target="_blank" rel="noopener" aria-label="WhatsApp No More Flats">☘</a>
    </div>
  </div>
</header>