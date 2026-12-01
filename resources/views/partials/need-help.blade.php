@php
  $area = trim($area ?? '');
  $tel = 'tel:'.preg_replace('/\s+/','',(string)config('nmf.phone'));
  $wa = 'https://wa.me/'.config('nmf.whatsapp');
  $coverage = $area !== ''
    ? 'Based in Chesterfield and covering '.$area.' and surrounding areas. Call or WhatsApp to confirm availability and pricing.'
    : 'Based in Chesterfield and covering Sheffield, Dronfield, Nottingham, Derby, Mansfield, South Yorkshire, Matlock, Buxton, Bolsover, Alfreton, Sutton in Ashfield and Worksop.';
@endphp
<section class="need-help"><div class="container need-help-box reveal">
  <div class="need-icon">☎</div>
  <div><span>Need Help Now?</span><h2>We’re Available 24/7</h2><p>{{ $coverage }}</p></div>
  <div class="need-buttons">
    <a class="btn btn-primary" href="{{ $tel }}">Call {{ config('nmf.phone') }}</a>
    <a class="btn btn-whatsapp" href="{{ $wa }}" target="_blank" rel="noopener">WhatsApp {{ config('nmf.phone') }}</a>
  </div>
</div></section>
