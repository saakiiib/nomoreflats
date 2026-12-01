<header class="site-header" id="siteHeader">
  <div class="container nav-wrap">
    <a class="logo" href="/" aria-label="No More Flats - Mobile Tyre Fitting">
      <img src="{{ asset('assets/logo-nomoreflat.png') }}" alt="No More Flats - Mobile Tyre Fitting" class="site-logo">
    </a>

    <nav class="main-nav" id="mainNav">
      <a href="/#services">Services</a>
      <a href="/#tyre-size-help">Tyre Size Guide</a>
      <a href="/#how-it-works">How It Works</a>
      <a href="/areas-covered.html">Areas Covered</a>
      <a href="/about-us.html">About Us</a>
      <a href="/#reviews">Reviews</a>
      <a href="/faq.html">FAQ</a>
      <a href="/contact.html">Contact</a>
    </nav>

    <div class="header-actions">
      <a class="nav-call" href="tel:{{ preg_replace('/\s+/','',(string)config('nmf.phone')) }}"><strong>Call: {{ config('nmf.phone') }}</strong></a>
      <a class="nav-whatsapp" href="https://wa.me/{{ config('nmf.whatsapp') }}" target="_blank" rel="noopener" aria-label="WhatsApp No More Flats">☘</a>
    </div>

    <button class="menu-btn" id="menuBtn" aria-label="Open menu">☰</button>
  </div>
</header>
<script>
(function(){
  var btn=document.getElementById('menuBtn'), nav=document.getElementById('mainNav');
  if(btn&&nav)btn.addEventListener('click',function(){nav.classList.toggle('open');});
})();
</script>
