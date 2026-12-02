<section class="footer-trust-strip" aria-label="Why choose No More Flats">
  <div class="container footer-trust-grid">
    <span>✓ 24/7 Emergency Service</span>
    <span>✓ Fully Mobile Fitting</span>
    <span>✓ Budget &amp; Premium Tyres</span>
    <span>✓ Professional Equipment</span>
    <span>✓ Same Day Response</span>
    <span>✓ Fully Insured</span>
  </div>
</section>
<footer class="landing-footer" id="contact">
  <div class="container">
    <div class="landing-footer-grid">
      <div class="landing-footer-brand">
        <img src="{{ asset('assets/logo-nomoreflat.png') }}" alt="No More Flats" class="landing-footer-logo">
        <p>24/7 mobile tyre fitting, emergency tyre replacement and roadside assistance based in Chesterfield, Derbyshire.</p>
        <div class="landing-footer-cta">
          <a class="btn btn-primary" href="tel:{{ preg_replace('/\s+/','',(string)config('nmf.phone')) }}">Call Now</a>
          <a class="btn btn-whatsapp" href="https://wa.me/{{ config('nmf.whatsapp') }}" target="_blank" rel="noopener">WhatsApp</a>
        </div>
      </div>
      <div class="landing-footer-contact">
        <h3>Contact</h3>
        <a href="tel:{{ preg_replace('/\s+/','',(string)config('nmf.phone')) }}">{{ config('nmf.phone') }}</a>
        <a href="mailto:nomoreflats@hotmail.com">nomoreflats@hotmail.com</a>
        <a href="https://wa.me/{{ config('nmf.whatsapp') }}" target="_blank" rel="noopener">WhatsApp 24/7</a>
        <p><strong>Opening Hours:</strong> 24 hours a day, 7 days a week.</p>
      </div>
    </div>
    <div class="landing-footer-bottom">© {{ date('Y') }} No More Flats Ltd. All Rights Reserved.</div>
  </div>
</footer>