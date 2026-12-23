@extends('layouts.store')

{{--
  hairhimayat-official.com landing page. Text and content follow the live site; logo, favicon and colours are Hedaaya's.
  Everything the JS relies on is kept: #countdown [data-cd], #product-details (ViewContent), [data-order-cta] (AddToCart),
  [data-section] keys (only the ones in SafeData::SECTIONS reach Meta), .yt[data-yt], [data-lb], #checkoutForm, .fld/.msg,
  #submitBtn, #stickyOrder, #order, .ftr.
--}}

@php
  $price = (float) $package->price;
  $delivery = (float) setting('delivery.charge', 0);
  $total = $price + $delivery;
  $img = $product->imageUrl() ?: asset('images/hh/combo.webp');
  $phone = (string) setting('store.phone');
  $tel = preg_replace('/[^\d+]/', '', $phone);
  $wa = preg_replace('/\D/', '', (string) setting('store.whatsapp'));
  $waLink = $wa ? 'https://wa.me/'.$wa.'?text='.rawurlencode('Hello, order korte cai kivabe korbo?') : null;
  $messenger = (string) setting('store.messenger_url');
  $money = fn ($n) => '৳ '.number_format((float) $n, 2);
  $logo = asset('images/hedaaya-logo.png');
  $bsti = asset('images/certs/bsti-logo.svg');
  $bcsir = asset('images/certs/bcsir-logo.webp');
  // ── Hero video. Click-to-play facade: only the thumbnail loads until the visitor taps it.
  $heroVid = 'S1hsY1Xqlfk';
  // ➕ OPTIONAL — CUSTOM HERO THUMBNAIL: save your own designed thumbnail as public/images/hero-video-thumb.webp
  //    (16:9, 1280×720, under ~80 KB). While that file does not exist, the YouTube thumbnail is used.
  $heroThumb = is_file(public_path('images/hero-video-thumb.webp')) ? asset('images/hero-video-thumb.webp') : null;

  // ── Customer video reviews (lower section). Same facade: thumbnails only, the player loads on click.
  $yt = ['lQCJ1CFmtpY', 'mPU4hhvIBnk', 'sN00O873pys', 'wdxkeq0lYmM', 'Q1_7VwlMXcQ', 'caxQchGIop4', 'DX5xse-KZA8', 'ezxMXv4qs2k'];
  // ➕ PLACEHOLDER — NEW YOUTUBE REVIEW VIDEOS: paste a video ID (e.g. 'lQCJ1CFmtpY') or a full link
  //    (youtube.com/watch?v=…, youtu.be/…, youtube.com/shorts/…) between the quotes. Empty slots are not shown.
  $ytExtra = [
    '', // ← new YouTube review video 9
    '', // ← new YouTube review video 10
    '', // ← new YouTube review video 11
  ];
  $ytId = fn ($v) => preg_match('~(?:^|v=|youtu\.be/|shorts/|embed/)([A-Za-z0-9_-]{11})(?:$|[?&/#])~', trim((string) $v), $m) ? $m[1] : null;
  $yt = array_values(array_unique([...$yt, ...array_filter(array_map($ytId, $ytExtra))]));

  // ── Screenshot reviews: review1–6 are the current ones.
  // ➕ PLACEHOLDER — NEW SCREENSHOT REVIEWS: save each screenshot at the path below (portrait, ~640 px wide, .webp),
  //    or replace the path with a full https:// image URL. A slot whose file does not exist yet is not shown.
  $reviewExtra = [
    'images/reviews/review7.webp', // ← new screenshot review 7
    'images/reviews/review8.webp', // ← new screenshot review 8
    'images/reviews/review9.webp', // ← new screenshot review 9
  ];
  $reviews = array_map(fn ($i) => asset('images/hh/review'.$i.'.webp'), range(1, 6));
  foreach ($reviewExtra as $r) {
      if (str_starts_with($r, 'https://')) {
          $reviews[] = $r;
      } elseif ($r !== '' && is_file(public_path($r))) {
          $reviews[] = asset($r);
      }
  }
  $symptoms = [
    ['problem4.webp', 'শুকনো ও সাদা চামড়ার স্তর'],
    ['problem3.webp', 'চুলকানি ও ক্ষত সৃষ্টি হওয়া'],
    ['problem2.webp', 'খুশকির মতো ফ্লেক পড়া'],
    ['problem1.webp', 'মাথার ত্বক শক্ত বা লাল হওয়া'],
  ];
  $benefits = [
    'ফাংগাল ইনফেকশন সম্পূর্ণ দূর করে।',
    'মাথার ত্বকে ফুঁসকুড়ি, ব্যথা সমস্যা ভালো করে।',
    'জিদ্দি খুশকি, এলার্জি এবং চুলকানি দূর করবে।',
    'মাথার ত্বকে একজিমা ও সোরিয়াসিস সমস্যা ভালো করে।',
    'মাত্র ১০-১৫ দিনে চুল পড়া বন্ধ করে ও রুক্ষ চুলকে প্রাণবন্ত করে।',
  ];
  // [image, logo, title, rows, text]
  $certs = [
    ['cert1.webp', 'bcsir', 'BCSIR এনালাইসিস রিপোর্ট (১)', [['প্রতিষ্ঠান', 'BCSIR ল্যাবরেটরিজ, ঢাকা।'], ['নমুনা', 'হেদায়া স্ক্যাল্প টনিক।']], 'নমুনাটি নিরাপদ এবং এতে pH ৭.২ পাওয়া গেছে। এটি পানিতে সম্পূর্ণ দ্রবণীয়।'],
    ['cert2.webp', 'bcsir', 'BCSIR এনালাইসিস রিপোর্ট (২)', [['প্রতিষ্ঠান', 'BCSIR ল্যাবরেটরিজ, ঢাকা।'], ['নমুনা', 'হেদায়া ডিপ ক্লেনজিং শ্যাম্পু।']], 'নমুনাটি pH ৬.৮ এবং পানিতে সম্পূর্ণ দ্রবণীয়, যা ব্যবহারের জন্য উপযুক্ত।'],
    ['cert3.webp', 'bsti', 'BSTI লাইসেন্স (স্ক্যাল্প রিফিল)', [['নম্বর', 'DHK-CM-0000000007410।'], ['মেয়াদ', '২০২৬ - ২০২৯ পর্যন্ত।']], 'বিএসটিআই দ্বারা পণ্যের গুণমান নিশ্চিত করার পর এই লাইসেন্সটি প্রদান করা হয়েছে।'],
    ['cert4.webp', 'bsti', 'BSTI লাইসেন্স (স্ক্যাল্প ওয়াশ)', [['নম্বর', 'DHK-CM-0000000007410।'], ['মেয়াদ', '২০২৬ - ২০২৯ পর্যন্ত।']], 'পণ্যের মান সঠিক থাকলেই এই গুণমান নিশ্চিতকরণ সনদটি প্রদান করা হয়।'],
  ];
  $items = [
    ['Infection Healer', '৳ ১,২৯০'],
    ['Infection Cleaner', '৳ ৯৯০'],
    ['সকল ধরনের সোরিয়াসিস (E-Book)', '৳ ৪৫০'],
    ['প্রাকৃতিক উপায় (E-Book)', '৳ ৬০০'],
    ['Private Facebook Support Group (Exclusive Access)', '৳ ২০০'],
    ['24/7 স্পেশালিস্ট সাপোর্ট', 'PRICELESS'],
  ];
  $itemsTotal = 3530; // sum of the item prices above, as on the live site
  $check = '<svg viewBox="0 0 20 20" width="20" height="20" aria-hidden="true"><circle cx="10" cy="10" r="10" fill="#15803D"/><path d="M5.5 10.5l3 3 6-6.5" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>';
  $arrow = '<svg viewBox="0 0 576 512" width="22" height="20" aria-hidden="true"><path fill="currentColor" d="M0 24C0 10.7 10.7 0 24 0H69.5c22 0 41.5 12.8 50.6 32h411c26.3 0 45.5 25 38.6 50.4l-41 152.3c-8.5 31.4-37 53.3-69.5 53.3H170.7l5.4 28.5c2.2 11.3 12.1 19.5 23.6 19.5H488c13.3 0 24 10.7 24 24s-10.7 24-24 24H199.7c-34.6 0-64.3-24.6-70.7-58.5L77.4 54.5c-.7-3.8-4-6.5-7.9-6.5H24C10.7 48 0 37.3 0 24zM128 464a48 48 0 1 1 96 0 48 48 0 1 1-96 0zm336-48a48 48 0 1 1 0 96 48 48 0 1 1 0-96z"/></svg>'; // solid shopping cart (Font Awesome Free, CC BY 4.0)
  $shield = '<svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><path fill="currentColor" d="M12 2l8 3v6c0 5-3.4 9.4-8 11-4.6-1.6-8-6-8-11V5zm-1.2 13.6l6-6-1.4-1.4-4.6 4.6-2.2-2.2-1.4 1.4z"/></svg>';
@endphp

@section('title', (string) ($product->meta_title ?: 'স্ক্যাল্প কেয়ার কম্বো — BCSIR & BSTI Certified | Hedaaya'))
@section('description', (string) ($product->meta_description ?: 'সোরিয়াসিস, খুশকি ও ফাংগাল ইনফেকশন দূর করতে স্ক্যাল্প কেয়ার কম্বো। BCSIR & BSTI Certified।'))

@section('head')
<link rel="canonical" href="{{ url('/') }}">
<meta property="og:type" content="product">
<meta property="og:title" content="{{ $product->meta_title ?: 'স্ক্যাল্প কেয়ার কম্বো — BCSIR & BSTI Certified' }}">
<meta property="og:image" content="{{ $img }}">
<meta property="product:price:amount" content="{{ $price }}">
<meta property="product:price:currency" content="{{ setting('store.currency', 'BDT') }}">
<link rel="preconnect" href="https://i.ytimg.com">
<link rel="dns-prefetch" href="https://www.youtube-nocookie.com">
<link rel="dns-prefetch" href="https://www.youtube.com">
@if($heroThumb)
<link rel="preload" as="image" href="{{ $heroThumb }}" fetchpriority="high">
@else
<link rel="preload" as="image" href="https://i.ytimg.com/vi/{{ $heroVid }}/hqdefault.jpg" imagesrcset="https://i.ytimg.com/vi/{{ $heroVid }}/hqdefault.jpg 480w, https://i.ytimg.com/vi/{{ $heroVid }}/maxresdefault.jpg 1280w" imagesizes="(min-width: 760px) 720px, 100vw" fetchpriority="high">
@endif
@endsection

@section('body')
<header class="nav">
  <div class="wrap">
    <a class="nav-brand" href="{{ url('/') }}" aria-label="Hedaaya">
      <img src="{{ $logo }}" alt="" width="46" height="44">
      <span>HEDAAYA</span>
    </a>
    <a href="#order" class="nav-cta" data-order-cta="header">অর্ডার করুন</a>
  </div>
</header>

<main>
{{-- ── Hero ──────────────────────────────────────────────────── --}}
<section data-section="hero" class="hero">
  <div class="wrap narrow hero-col">
    <div class="hero-top">
      <p class="ht-h"><span class="hl">৩০ দিনের</span> মানি ব্যাক গ্যারান্টি!</p>
      <p class="ht-sub">মাত্র ১৫ থেকে ৩০ দিনে <b class="hl">৯৮.২% ব্যবহারকারী</b> রেজাল্ট পেয়েছেন</p>
    </div>
    <div class="video-box">
      <button type="button" class="yt yt-hero" data-yt="{{ $heroVid }}" data-title="Hero ভিডিও" aria-label="ভিডিও চালু করুন">
        @if($heroThumb)
        <img src="{{ $heroThumb }}" alt="" width="1280" height="720" fetchpriority="high" decoding="async">
        @else
        <img src="https://i.ytimg.com/vi/{{ $heroVid }}/hqdefault.jpg" srcset="https://i.ytimg.com/vi/{{ $heroVid }}/hqdefault.jpg 480w, https://i.ytimg.com/vi/{{ $heroVid }}/maxresdefault.jpg 1280w" sizes="(min-width: 760px) 720px, 100vw" alt="" width="1280" height="720" fetchpriority="high" decoding="async">
        @endif
        <span class="play" aria-hidden="true"></span>
      </button>
    </div>
    <a href="#certs" class="seal-row" aria-label="BCSIR & BSTI Certified — সার্টিফিকেট দেখুন">
      <span class="medal"><span><img src="{{ $bcsir }}" alt="BCSIR logo" width="40" height="40"></span></span>
      <span class="medal"><span><img src="{{ $bsti }}" alt="BSTI logo" width="40" height="28"></span></span>
      <span class="seal-txt"><b>BCSIR &amp; BSTI</b><span class="ribbon">{!! $shield !!} CERTIFIED</span></span>
    </a>
    <p class="refund">উপকারে না আসলে <span class="hl">সম্পূর্ণ টাকা ফেরত!</span></p>
    <div class="hero-copy">
      <!-- <p class="narr">মলম, তেল, শ্যাম্পু, ঘরোয়া রেমেডি অনেক কিছু ট্রাই করেছেন? এবার বেছে নিন আসল সমাধান।</p> -->
      <p class="narr hero-big">সোরিয়াসিস, খুশকি ও ফাংগাল ইনফেকশন
দূর করতে স্ক্যাল্প কেয়ার কম্বো।</p>
      <!-- <h1>সোরিয়াসিস, খুশকি ও ফাংগাল ইনফেকশন <span>দূর করতে <span class="hl">স্ক্যাল্প কেয়ার কম্বো।</span></span></h1> -->
    </div>
    <a href="#order" class="btn-cta" data-order-cta="hero">এখনই অর্ডার করুন {!! $arrow !!}</a>
  </div>
</section>

{{-- ── Symptoms ──────────────────────────────────────────────── --}}
<section data-section="symptoms" class="sec">
  <div class="wrap">
    <header class="sh">
      <h2>আপনার স্ক্যাল্পে কি এই <span class="hl">লক্ষণগুলো</span> আছে?</h2>
      <p class="sub">লক্ষণগুলো মিলে গেলে আর দেরি করবেন না, ইনফেকশন বাড়তে দেবেন না।</p>
    </header>
    <div class="grid4" data-lb-group="symptoms">
      @foreach($symptoms as [$file, $label])
      <figure class="sym">
        <button type="button" class="shot" data-lb="{{ asset('images/hh/'.$file) }}" data-lb-cap="{{ $label }}" aria-label="{{ $label }} বড় করে দেখুন">
          <img src="{{ asset('images/hh/'.$file) }}" alt="{{ $label }}" width="300" height="300" loading="lazy" decoding="async">
        </button>
        <figcaption>{{ $label }}</figcaption>
      </figure>
      @endforeach
    </div>
    <div class="sec-cta"><a href="#order" class="btn-cta" data-order-cta="symptoms">অর্ডার করুন {!! $arrow !!}</a></div>
  </div>
</section>

{{-- ── Efficacy ──────────────────────────────────────────────── --}}
<section data-section="efficacy" class="sec mint" id="product-details">
  <div class="wrap">
    <div class="sol">
      <div class="prod-card">
        <button type="button" class="shot" data-lb="{{ $img }}" data-lb-cap="Scalp Care Combo" aria-label="ছবি বড় করে দেখুন">
          <img src="{{ $img }}" alt="{{ $product->name }}" width="800" height="800" loading="lazy" decoding="async">
        </button>
      </div>
      <div>
        <h2 class="eff-h">স্ক্যাল্প কেয়ার কম্বো-এর <span class="hl">কার্যকারিতা:</span></h2>
        <ul class="eff">
          @foreach($benefits as $b)<li>{!! $check !!}<span>{{ $b }}</span></li>@endforeach
        </ul>
        <div class="sec-cta left"><a href="#order" class="btn-cta" data-order-cta="efficacy">অর্ডার করুন {!! $arrow !!}</a></div>
      </div>
    </div>
  </div>
</section>

{{-- ── Video reviews ─────────────────────────────────────────── --}}
<section data-section="videos" class="sec dark">
  <div class="wrap">
    <header class="sh">
      <h2>গ্রাহকদের <span class="hl">ভিডিও রিভিউ</span></h2>
      <p class="sub">যারা ব্যবহার করেছেন, তাদের মুখ থেকেই শুনুন সত্যতা</p>
    </header>
    <div class="vgrid">
      @foreach($yt as $id)
      <button type="button" class="yt" data-yt="{{ $id }}" data-title="রিভিউ ভিডিও {{ $loop->iteration }}" aria-label="রিভিউ ভিডিও চালু করুন">
        <img src="https://i.ytimg.com/vi/{{ $id }}/hqdefault.jpg" alt="" width="480" height="360" loading="lazy" decoding="async">
        <span class="play" aria-hidden="true"></span>
      </button>
      @endforeach
    </div>
    <p class="swipe-hint" aria-hidden="true">← স্লাইড করে আরও ভিডিও দেখুন →</p>
  </div>
</section>

{{-- ── Written reviews ───────────────────────────────────────── --}}
<section data-section="reviews" class="sec">
  <div class="wrap">
    <header class="sh">
      <h2>আমাদের রয়েছে <span class="hl big">৯৩,০০০+</span> পজিটিভ রিভিউ</h2>
    </header>
    <div class="hscroll" data-lb-group="reviews">
      @foreach($reviews as $src)
      <button type="button" class="shot" data-lb="{{ $src }}" data-lb-cap="গ্রাহকের রিভিউ" aria-label="রিভিউ {{ $loop->iteration }} বড় করে দেখুন">
        <img src="{{ $src }}" alt="গ্রাহকের রিভিউ {{ $loop->iteration }}" loading="lazy" decoding="async" width="320" height="560">
      </button>
      @endforeach
    </div>
    <p class="swipe-hint" aria-hidden="true">← স্লাইড করুন →</p>
    <div class="sec-cta"><a href="#order" class="btn-cta" data-order-cta="reviews">অর্ডার করুন {!! $arrow !!}</a></div>
  </div>
</section>

{{-- ── Certification ─────────────────────────────────────────── --}}
<section data-section="certs" class="sec sage" id="certs">
  <div class="wrap">
    <header class="sh">
      <p class="eyebrow">১০০% পরীক্ষিত এবং অনুমোদিত</p>
      <h2>আমাদের <span class="hl">সার্টিফিকেশন ও গুণমান</span> নিশ্চিতকরণ</h2>
      <p class="sub">আমাদের স্ক্যাল্প কেয়ার কম্বো পণ্যটি বাংলাদেশের শীর্ষস্থানীয় সরকারি প্রতিষ্ঠান দ্বারা পরীক্ষিত এবং অনুমোদিত।</p>
    </header>
    <div class="auth-row">
      <div class="auth-seal"><span class="medal lg"><span><img src="{{ $bcsir }}" alt="BCSIR logo" width="60" height="60" loading="lazy"></span></span><b>BCSIR</b><small>ল্যাবে পরীক্ষিত</small></div>
      <div class="auth-seal"><span class="medal lg"><span><img src="{{ $bsti }}" alt="BSTI logo" width="60" height="42" loading="lazy"></span></span><b>BSTI</b><small>লাইসেন্সপ্রাপ্ত</small></div>
    </div>
    <div class="certs" data-lb-group="certs">
      @foreach($certs as [$file, $org, $title, $rows, $text])
      <article class="cert">
        <button type="button" class="shot" data-lb="{{ asset('images/hh/'.$file) }}" data-lb-cap="{{ $title }} · {{ $text }}" aria-label="{{ $title }} বড় করে দেখুন">
          <img src="{{ asset('images/hh/'.$file) }}" alt="{{ $title }}" loading="lazy" decoding="async" width="400" height="560">
        </button>
        <h3>{{ $title }}</h3>
        <dl>@foreach($rows as [$k, $v])<dt>{{ $k }}:</dt><dd>{{ $v }}</dd>@endforeach</dl>
        <p>{{ $text }}</p>
      </article>
      @endforeach
    </div>
    <p class="swipe-hint" aria-hidden="true">← স্লাইড করুন →</p>
  </div>
</section>

{{-- ── Package + why us ──────────────────────────────────────── --}}
<section data-section="package" class="sec mint">
  <div class="wrap narrow">
    <div class="pkg">
      <div class="pkg-head">
        <img class="offer-tag" src="{{ asset('images/hh/offer-tag.webp') }}" alt="Special offer" width="438" height="139" loading="lazy" decoding="async">
        <div><h3>কম্বো প্যাকেজে যা যা পাচ্ছেন</h3><p>আজই অর্ডার করলে পাচ্ছেন বিশেষ অফার!</p></div>
      </div>
      <ul class="pkg-items">
        @foreach($items as [$name, $val])<li>{!! $check !!}<span>{{ $name }}</span><b>{{ $val }}</b></li>@endforeach
      </ul>
      <div class="pkg-total">
        @if($itemsTotal > $price)<p class="was">রেগুলার মোট মূল্য: <s>৳ {{ bn_digits(number_format($itemsTotal)) }}</s></p>@endif
        <p class="offer">আজকের অফার মূল্য মাত্র <b>৳{{ bn_digits(number_format($price)) }}</b> !</p>
        <p class="fair">স্টক ফুরিয়ে যাওয়ার আগেই অর্ডার করুন!</p>
        <a href="#order" class="btn-cta" data-order-cta="package">অফার মূল্যে অর্ডার করুন {!! $arrow !!}</a>
        <p class="cod">প্রোডাক্ট হাতে পেয়ে পেমেন্ট করার সুবিধা (Cash on Delivery)</p>
      </div>
    </div>

    <h2 class="why-h">আমাদের থেকেই <span class="hl">কেন নিবেন?</span></h2>
    <ul class="trust">
      <li><span class="ti">{!! $shield !!}</span><b>BCSIR এবং BSTI</b><span>Certified</span></li>
      <li><span class="ti"><svg viewBox="0 0 24 24" width="24" height="24" aria-hidden="true"><path fill="currentColor" d="M20 3C10 3 4 8 4 15c0 1.8.5 3.4 1.3 4.7L3.6 21.4 5 22.8l1.7-1.7A8 8 0 0 0 11 22c7 0 10-7 9-19zM11 20c-1 0-2-.2-2.8-.6C10 15 13 12 17 10c-4.6 1.2-8 4.3-9.9 8.1A6 6 0 0 1 6 15c0-5 4-9.6 12-10-.1 8.6-2.8 15-7 15z"/></svg></span><b>১০০%</b><span>প্রাকৃতিক ও সাইড-ইফেক্ট মুক্ত।</span></li>
      <li><span class="ti"><svg viewBox="0 0 24 24" width="24" height="24" aria-hidden="true"><path fill="currentColor" d="M12 4a8 8 0 0 1 7.7 6H22l-3.5 4-3.5-4h2.6A6 6 0 1 0 12 18a6 6 0 0 0 4.2-1.7l1.4 1.4A8 8 0 1 1 12 4zm-1 4h2v4.4l3 1.8-1 1.7-4-2.4z"/></svg></span><b>১৫</b><span>থেকে ৩০ দিনে কাজ না হলে মানি ব্যাক গ্যারান্টি!</span></li>
      <li><span class="ti"><svg viewBox="0 0 24 24" width="24" height="24" aria-hidden="true"><path fill="currentColor" d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20zm1 15.9V19h-2v-1.1c-1.6-.3-3-1.3-3.1-3h2c.1.9.8 1.5 2.1 1.5 1.4 0 1.7-.7 1.7-1.1 0-.6-.3-1.1-1.9-1.5-1.8-.4-3-1.2-3-2.7 0-1.3 1-2.2 2.2-2.5V7.5h2v1.1c1.4.3 2.2 1.4 2.3 2.6h-2c0-.8-.5-1.4-1.6-1.4s-1.6.5-1.6 1.1c0 .5.4.9 1.9 1.3s3 1 3 2.9c0 1.4-1 2.3-2.4 2.6z"/></svg></span><b>ক্যাশ অন ডেলিভারি</b><span>প্রোডাক্ট হাতে পেয়ে, কোয়ালিটি চেক করে পেমেন্ট করার সুবিধা।</span></li>
    </ul>
  </div>
</section>

{{-- ── Order form ────────────────────────────────────────────── --}}
<section data-section="order" class="sec order-sec" id="order">
  <div class="wrap narrow">
    <header class="sh">
      <h2>অর্ডার করতে <span class="hl">ফর্মটি পূরণ করুন</span></h2>
    </header>
    @if($recentOrder)
    <div class="ordered" id="alreadyOrdered" data-clarity-mask="true">
      <div class="ordered-tick" aria-hidden="true">✓</div>
      <h3>আপনি অর্ডার করেছেন!</h3>
      <p>আমাদের প্রতিনিধি শীঘ্রই আপনাকে কল করে অর্ডারটি কনফার্ম করবেন।</p>
      <p class="ordered-no">অর্ডার নম্বর: <b>{{ $recentOrder->order_number }}</b></p>
      <a class="btn-cta" href="{{ route('order.success', $recentOrder) }}">অর্ডারের বিস্তারিত দেখুন</a>
      @if($tel)<p class="ordered-help">কোনো পরিবর্তন করতে চাইলে কল করুন: <a href="tel:{{ $tel }}">{{ $phone }}</a></p>@endif
    </div>
    @else
    @if($tester)<p class="tester-note">Tester mode: no 24-hour limit in this browser.</p>@endif
    <form id="checkoutForm" class="order" novalidate data-clarity-mask="true" autocomplete="on">
      <div class="col">
        <h3>Billing details</h3>
        <div class="fld" data-f="name">
          <label for="f_name">Name <abbr title="required">*</abbr></label>
          <input id="f_name" name="name" type="text" autocomplete="name" maxlength="120" required aria-describedby="e_name" placeholder="আপনার নাম">
          <p class="msg" id="e_name" role="alert"></p>
        </div>
        <div class="fld" data-f="address">
          <label for="f_address">Address <abbr title="required">*</abbr></label>
          <input id="f_address" name="address" type="text" autocomplete="street-address" maxlength="500" required aria-describedby="e_address" placeholder="বাসা/রোড, এলাকা, থানা, জেলা">
          <p class="msg" id="e_address" role="alert"></p>
        </div>
        <div class="fld" data-f="phone">
          <label for="f_phone">Phone <abbr title="required">*</abbr></label>
          <input id="f_phone" name="phone" type="tel" inputmode="tel" autocomplete="tel" maxlength="30" required aria-describedby="e_phone" placeholder="01XXXXXXXXX">
          <p class="msg" id="e_phone" role="alert"></p>
        </div>
        <div class="ship">
          <svg viewBox="0 0 24 24" width="24" height="24" aria-hidden="true"><path fill="currentColor" d="M3 5h11v9h1.2a3 3 0 0 1 5.6 0H22v-4.2L19.2 7H16V5h3.8L24 9.2V16h-2.2a3 3 0 0 1-5.6 0H9.8a3 3 0 0 1-5.6 0H1V5h2zm4 9a1.5 1.5 0 1 0 0 3 1.5 1.5 0 0 0 0-3zm12 0a1.5 1.5 0 1 0 0 3 1.5 1.5 0 0 0 0-3z"/></svg>
          <span>{{ $delivery > 0 ? 'Shipping: '.$money($delivery) : 'Free shipping' }}</span>
        </div>
      </div>
      <div class="col">
        <h3>Your order</h3>
        <table class="sum">
          <tr><th>Product</th><th>Subtotal</th></tr>
          <tr><td>{{ $product->name }} <b>× 1</b></td><td>{{ $money($price) }}</td></tr>
          <tr><td>Subtotal</td><td>{{ $money($price) }}</td></tr>
          <tr><td>Shipping</td><td>{{ $delivery > 0 ? $money($delivery) : 'Free!' }}</td></tr>
          <tr class="tot"><td>Total</td><td>{{ $money($total) }}</td></tr>
        </table>
        <div class="paybox">
          <label><input type="radio" checked disabled> Cash on delivery</label>
          <p>Pay with cash upon delivery.</p>
        </div>
        <p class="privacy">Your personal data will be used to process your order, support your experience throughout this website, and for other purposes described in our <a href="{{ route('page', 'privacy') }}">privacy policy</a>.</p>
        <button type="submit" class="place" id="submitBtn">Place Order {{ $money($total) }}</button>
      </div>
    </form>
    @endif
  </div>
</section>

{{-- ── Contact ───────────────────────────────────────────────── --}}
<section data-section="contact" class="sec contact-sec">
  <div class="wrap narrow center">
    <h2>যেকোনো প্রয়োজনে যোগাযোগ করুন</h2>
    <div class="contact">
      @if($messenger)<a class="c-msg" href="{{ $messenger }}" target="_blank" rel="noopener" data-clarity-event="messenger_click">মেসেঞ্জারে মেসেজ করুন</a>@endif
      @if($waLink)<a class="c-wa" href="{{ $waLink }}" target="_blank" rel="noopener" data-clarity-event="whatsapp_click">WhatsApp করুন</a>@endif
      @if($tel)<a class="c-call" href="tel:{{ $tel }}" data-clarity-event="call_click">কল করুন</a>@endif
    </div>
  </div>
</section>
</main>

<div class="lb" id="lightbox" hidden role="dialog" aria-modal="true" aria-label="ছবি">
  <button type="button" class="lb-x" data-lb-close aria-label="বন্ধ করুন">&times;</button>
  <button type="button" class="lb-nav lb-prev" data-lb-step="-1" aria-label="আগের ছবি">&#8249;</button>
  <div class="lb-stage" id="lightboxStage"><img id="lightboxImg" src="" alt=""></div>
  <button type="button" class="lb-nav lb-next" data-lb-step="1" aria-label="পরের ছবি">&#8250;</button>
  <div class="lb-foot"><p class="lb-cap" id="lightboxCap"></p><span class="lb-count" id="lightboxCount"></span><small class="lb-tip"></small></div>
</div>

@unless($recentOrder)
<div class="sticky-order" id="stickyOrder">
  <span class="so-price"><b>৳{{ bn_digits(number_format($price)) }}</b>@if($itemsTotal > $price)<s>৳{{ bn_digits(number_format($itemsTotal)) }}</s>@endif</span>
  <a href="#order" class="so-btn" data-order-cta="sticky" data-goto-form>এখনই অর্ডার করুন</a>
</div>
@endunless

<div class="float">
  @if($waLink)<a class="f-wa" href="{{ $waLink }}" target="_blank" rel="noopener" aria-label="WhatsApp" data-clarity-event="whatsapp_float">
    <svg viewBox="0 0 24 24" width="28" height="28" aria-hidden="true"><path fill="#fff" d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2zm0 18.2a8.2 8.2 0 0 1-4.2-1.2l-.3-.2-3 .8.8-2.9-.2-.3A8.2 8.2 0 1 1 12 20.2zm4.5-6.1c-.2-.1-1.5-.7-1.7-.8-.2-.1-.4-.1-.6.1l-.8 1c-.1.2-.3.2-.5.1a6.7 6.7 0 0 1-3.3-2.9c-.2-.4.2-.4.7-1.3.1-.2 0-.3 0-.4l-.8-1.8c-.2-.5-.4-.4-.6-.4h-.5a1 1 0 0 0-.7.3 3 3 0 0 0-.9 2.2 5.2 5.2 0 0 0 1.1 2.7 11.8 11.8 0 0 0 4.5 4c1.7.7 2.3.8 3.2.6.5-.1 1.5-.6 1.7-1.2.2-.6.2-1.1.2-1.2-.1-.1-.3-.2-.5-.3z"/></svg>
  </a>@endif
  @if($tel)<a class="f-call" href="tel:{{ $tel }}" aria-label="Call" data-clarity-event="call_float">
    <svg viewBox="0 0 24 24" width="26" height="26" aria-hidden="true"><path fill="#fff" d="M6.6 10.8a15.1 15.1 0 0 0 6.6 6.6l2.2-2.2c.3-.3.7-.4 1-.2 1.1.4 2.3.6 3.6.6.6 0 1 .4 1 1V20c0 .6-.4 1-1 1A17 17 0 0 1 3 4c0-.6.4-1 1-1h3.5c.6 0 1 .4 1 1 0 1.3.2 2.5.6 3.6.1.3 0 .7-.2 1z"/></svg>
  </a>@endif
</div>
@endsection

@section('scripts')
<script id="hh-config" type="application/json">{!! json_encode(['product' => $productData, 'tracking' => $tracking, 'checkoutUrl' => route('checkout.store')], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP) !!}</script>
<script src="{{ asset('js/tracker.js') }}?v={{ filemtime(public_path('js/tracker.js')) }}" defer></script>
<script src="{{ asset('js/landing.js') }}?v={{ filemtime(public_path('js/landing.js')) }}" defer></script>
@if(\App\Support\Gtm::id(request()))<script src="{{ asset('js/gtm.js') }}?v={{ filemtime(public_path('js/gtm.js')) }}" defer></script>@endif
@endsection
