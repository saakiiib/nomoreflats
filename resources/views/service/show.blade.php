<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="business-profile-verification" content="iEQRJOtVtHyVRHajBOJFvwa_gFxkFQ-LNL2jvhAQ4v4">
<title>{{ $page->meta_title ?: $page->title }}</title>
<meta name="description" content="{{ $page->meta_description ?: $page->short_description }}">
<meta name="robots" content="{{ $page->indexable ? 'index,follow' : 'noindex,follow' }}">
<link rel="canonical" href="{{ url('/service/'.$page->slug) }}">
<meta property="og:title" content="{{ $page->meta_title ?: $page->title }}">
<meta property="og:description" content="{{ $page->meta_description ?: $page->short_description }}">
<meta property="og:type" content="website">
<meta property="og:url" content="{{ url('/service/'.$page->slug) }}">
<meta property="og:image" content="{{ $page->image && str_starts_with($page->image,'http') ? $page->image : asset($page->image ?: 'assets/placeholders/'.$page->slug.'.svg') }}">
<link rel="icon" href="{{ asset('assets/favicon.png') }}">
<link rel="stylesheet" href="{{ asset('style.css') }}">
<link rel="stylesheet" href="{{ asset('service.css') }}">
<script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments)}gtag('consent','default',{'analytics_storage':'denied','ad_storage':'denied','ad_user_data':'denied','ad_personalization':'denied','wait_for_update':500});</script>
<script type="application/ld+json">{!! json_encode(['@context'=>'https://schema.org','@type'=>'Service','name'=>$page->title,'description'=>$page->short_description,'provider'=>['@type'=>'AutoRepair','name'=>'No More Flats Ltd','telephone'=>config('nmf.phone')],'areaServed'=>App\Support\AreaData::names()],JSON_UNESCAPED_SLASHES|JSON_HEX_TAG) !!}</script>
</head>
<body>
@php
  $img = $page->image ?: 'assets/placeholders/'.$page->slug.'.svg';
  $imgUrl = str_starts_with($img,'http') || str_starts_with($img,'/') ? $img : asset($img);
  $tel = 'tel:'.preg_replace('/\s+/','',(string)config('nmf.phone'));
  $wa = 'https://wa.me/'.config('nmf.whatsapp');
@endphp
@include('partials.header')

<main>
<section class="svc-hero"><div class="svc-wrap svc-hero-grid">
  <div class="svc-hero-copy reveal">
    <span class="svc-pill">Service · Available 24/7</span>
    <h1>{{ $page->title }}</h1>
    <p>{{ $page->short_description }}</p>
    <div class="svc-actions">
      <a class="btn btn-primary" href="{{ $tel }}">☎ Call now</a>
      <a class="btn btn-whatsapp" href="{{ $wa }}" target="_blank" rel="noopener">💬 WhatsApp us</a>
    </div>
    <p class="svc-small">Availability, call-out fees and total prices are confirmed before dispatch.</p>
  </div>
  <div class="svc-hero-media reveal"><img src="{{ $imgUrl }}" alt="{{ $page->image_alt ?: $page->title }}" loading="eager"></div>
</div></section>

<section class="svc-wrap svc-section reveal">
  <span class="svc-pill">What we do</span>
  <h2>{{ $page->title }} at your location</h2>
  <div class="svc-details">{!! nl2br(e($page->details)) !!}</div>
</section>

@include('partials.reviews')
@include('partials.need-help')
</main>

@include('partials.footer')
@include('partials.cta')
<script>(function(){var o=new IntersectionObserver(function(e){e.forEach(function(x){if(x.isIntersecting)x.target.classList.add('show')})},{threshold:.12});document.querySelectorAll('.reveal').forEach(function(el){o.observe(el)});setTimeout(function(){document.querySelectorAll('.reveal').forEach(function(el){var r=el.getBoundingClientRect();if(r.top<window.innerHeight+100)el.classList.add('show')})},300);})();</script>
</body>
</html>
