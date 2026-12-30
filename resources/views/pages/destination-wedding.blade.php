@extends('layouts.app')

@section('title', 'Luxury Destination Wedding in Dharamshala | Dhauladhar Heights Resort')
@section('meta_description', 'Celebrate your dream destination wedding in Dharamshala at Dhauladhar Heights Resort — Vivah by Dhauladhar Heights. Grand banquet halls, tea-garden lawns, bespoke rituals & luxury stays.')

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css"/>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.5.9/slick-theme.min.css"/>
@endpush

@push('schema')
<script type="application/ld+json">{!! json_encode(\App\Support\SeoHelper::breadcrumbSchema(['Home' => route('home'), 'Destination Wedding' => route('destination-wedding')]), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@section('content')
{{-- HERO WITH WAVE --}}
<div class="hero">
    <img src="{{ asset('images/vivah_by_dh.jpg') }}" alt="Vivah by Dhauladhar Heights Resort - Destination Wedding in Dharamshala">
    <div class="wave-container">
        <svg viewBox="0 0 1440 320" preserveAspectRatio="none">
            <path d="M0,180 C100,120 200,120 300,180 C400,240 500,240 600,180 C700,120 800,120 900,180 C1000,240 1100,240 1200,180 C1300,120 1400,120 1440,180 L1440,340 L0,340 Z" fill="#ffffff"></path>
        </svg>
    </div>
</div>

{{-- FLOATING VIVAH LOGO --}}
<div class="logo-wrapper">
    <div class="logo-floating">
        <div class="vivah">
            <img src="{{ asset('images/Red.png') }}" alt="Vivah Logo">
        </div>
        <div class="by">by</div>
        <div class="resort">DHAULADHAR HEIGHTS RESORT</div>
    </div>
</div>

{{-- DESTINATION WEDDING MAIN SLIDER --}}
<div class="main">
    <section class="title-section">
        <div class="title-wrapper">
            <span class="line" data-aos="fade-up"></span>
            <div class="logo-circle" data-aos="fade-up">
                <img src="{{ asset('images/dhr_logo_icon.png') }}" alt="Dhauladhar Heights Logo">
            </div>
            <span class="line" data-aos="fade-up"></span>
        </div>
        <h2 data-aos="fade-up">Create Unforgettable Wedding Memories</h2>
        <p class="utilitesp" data-aos="fade-up">
            Celebrate love in the lap of nature and create timeless memories with your loved ones at Dhauladhar Heights Resort – the perfect destination for luxury weddings in Himachal Pradesh.
        </p>
    </section>

    <div class="destination-wrapper">
        <button type="button" class="slider-btn slider-prev" aria-label="Previous slide"><i class="fa-solid fa-arrow-left"></i></button>
        <button type="button" class="slider-btn slider-next" aria-label="Next slide"><i class="fa-solid fa-arrow-right"></i></button>

        <div class="destination-main-slider">
            <div class="destination-slide">
                <img src="{{ asset('images/0P7A6637.jpg') }}" alt="Luxury Destination Weddings in Dharamshala">
                <div class="destination-slide-text">
                    <h2>LUXURY DESTINATION WEDDINGS</h2>
                    <p>Create unforgettable memories with elegant destination wedding celebrations in breathtaking locations.</p>
                </div>
            </div>
            <div class="destination-slide">
                <img src="{{ asset('images/DSC09631-scaled.jpg') }}" alt="Royal Baraat Experience">
                <div class="destination-slide-text">
                    <h2>ROYAL BARAAT EXPERIENCE</h2>
                    <p>Celebrate traditional wedding rituals with grand baraat entries, royal vibes, and cultural charm.</p>
                </div>
            </div>
            <div class="destination-slide">
                <img src="{{ asset('images/0P7A5669.jpg') }}" alt="Elegant Bridal Moments">
                <div class="destination-slide-text">
                    <h2>ELEGANT BRIDAL MOMENTS</h2>
                    <p>Capture timeless bridal beauty with luxurious wedding photography and romantic destination settings.</p>
                </div>
            </div>
            <div class="destination-slide">
                <img src="{{ asset('images/sangeet1.jpg') }}" alt="Traditional Cultural Celebrations">
                <div class="destination-slide-text">
                    <h2>TRADITIONAL CULTURAL CELEBRATIONS</h2>
                    <p>Enjoy vibrant wedding festivities with folk performances, music, dance, and unforgettable cultural experiences.</p>
                </div>
            </div>
        </div>

        <div class="mobile-nav">
            <button type="button" class="btn mobile-btn mobile-prev" aria-label="Previous"><i class="fa-solid fa-arrow-left"></i></button>
            <button type="button" class="btn mobile-btn mobile-next" aria-label="Next"><i class="fa-solid fa-arrow-right"></i></button>
        </div>
    </div>
</div>

{{-- BESPOKE WEDDING EXPERIENCES SLIDER --}}
<div class="weddingfestivalcontainer">
    <section class="title-section">
        <div class="title-wrapper">
            <span class="line" data-aos="fade-up"></span>
            <div class="logo-circle" data-aos="fade-up">
                <img src="{{ asset('images/dhr_logo_icon.png') }}" alt="logo">
            </div>
            <span class="line" data-aos="fade-up"></span>
        </div>
        <h2 data-aos="fade-up">Bespoke Wedding Experiences</h2>
        <p class="utilitesp" data-aos="fade-up">
            Celebrate your dream destination wedding amidst breathtaking mountain views, elegant décor, and unforgettable moments crafted with timeless luxury.
        </p>
    </section>

    <div class="container" data-aos="zoom-out-right">
        <div class="slide">
            <div class="item" style="background:linear-gradient(to bottom, rgba(0,0,0,0.5), rgba(0,0,0,0.7)), url('{{ asset('images/weddingshoweimg.jpg') }}'); background-size:cover; background-position:center;">
                <div class="content">
                    <div class="name">Bridal Shower</div>
                    <div class="description">Embrace joy with your loved ones at our thoughtfully designed venues for an unforgettable and personalised bridal shower.</div>
                </div>
            </div>
            <div class="item" style="background:linear-gradient(to bottom, rgba(0,0,0,0.5), rgba(0,0,0,0.7)), url('{{ asset('images/mehndinewimg (1).jpg') }}'); background-size:cover; background-position:center;">
                <div class="content">
                    <div class="name">Pre Wedding Gathering</div>
                    <div class="description">Enjoy joyful celebrations with your loved ones through laughter, beautiful décor, and cherished moments before the wedding.</div>
                </div>
            </div>
            <div class="item" style="background:linear-gradient(to bottom, rgba(0,0,0,0.5), rgba(0,0,0,0.7)), url('{{ asset('images/TurmericRituals.jpg') }}'); background-size:cover; background-position:center;">
                <div class="content">
                    <div class="name">Haldi Ceremony</div>
                    <div class="description">Experience the warmth of sacred traditions surrounded by fragrant flowers, golden hues, joyful blessings, and cheerful celebrations.</div>
                </div>
            </div>
            <div class="item" style="background:linear-gradient(to bottom, rgba(0,0,0,0.5), rgba(0,0,0,0.7)), url('{{ asset('images/sangeetnew (1).jpg') }}'); background-size:cover; background-position:center;">
                <div class="content">
                    <div class="name">Musical Evenings</div>
                    <div class="description">Dance beneath sparkling lights and celebrate togetherness with enchanting performances, rhythmic beats, and unforgettable festive energy.</div>
                </div>
            </div>
            <div class="item" style="background:linear-gradient(to bottom, rgba(0,0,0,0.5), rgba(0,0,0,0.7)), url('{{ asset('images/DSC00899.jpg') }}'); background-size:cover; background-position:center;">
                <div class="content">
                    <div class="name">Forever Begins Here</div>
                    <div class="description">Create a magical start to your journey together with a romantic and unforgettable celebration of love.</div>
                </div>
            </div>
        </div>
        <div class="button">
            <button type="button" class="prev" aria-label="Previous"><i class="fa-solid fa-arrow-left"></i></button>
            <button type="button" class="next" aria-label="Next"><i class="fa-solid fa-arrow-right"></i></button>
        </div>
    </div>
</div>

{{-- BROCHURE SECTION --}}
<div class="roomscontainer">
    <section class="room-section rowreverse factsheetsection">
        <div class="room-content" data-aos="fade-up" data-aos-delay="200">
            <h2 class="room-heading">Discover Dhauladhar Heights Brochure</h2>
            <p class="room-description">
                Get an in-depth look at Dhauladhar Heights Resort, one of the best luxury Resorts in Dharamshala, Himachal Pradesh. Surrounded by the breathtaking Dhauladhar mountain range, our resort offers a perfect blend of natural beauty, modern comfort, and premium hospitality.
            </p>
            <p class="room-description">
                Inside the brochure, explore our spacious rooms and suites, luxury amenities, multi-cuisine dining, destination wedding venues, corporate event spaces, and personalized guest services.
            </p>
            <a href="{{ route('contact') }}?type=wedding" class="discover-button">
                Request Brochure Sheet <i class="fas fa-arrow-right"></i>
            </a>
        </div>
        <div class="room-image">
            <div class="image-overlay-text">
                <img src="{{ asset('images/DSC01246 (1).jpg') }}" alt="Dhauladhar Heights Resort Wedding Brochure">
            </div>
        </div>
    </section>
</div>

{{-- WEDDING INQUIRY FORM (DB + EMAIL CONNECTED!) --}}
<section class="title-section">
    <div class="title-wrapper">
        <span class="line" data-aos="fade-up"></span>
        <div class="logo-circle" data-aos="fade-up">
            <img src="{{ asset('images/dhr_logo_icon.png') }}" alt="logo">
        </div>
        <span class="line" data-aos="fade-up"></span>
    </div>
    <h2 data-aos="fade-up">Craft Your Grand Destination Wedding Experience</h2>
    <p class="utilitesp" data-aos="fade-up">
        Begin your journey to an unforgettable celebration with bespoke wedding experiences, timeless elegance, and luxurious hospitality at Dhauladhar Heights Resort.
    </p>
</section>

<div class="weddingcontact-form" data-aos="zoom-in" data-aos-duration="900">
    <h2>Begin Your Celebration With Us</h2>
    @if(session('success'))
        <div style="background:#dcfce7; color:#166534; padding:12px 16px; border-radius:8px; margin-bottom:16px; font-size:14px;">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
        </div>
    @endif
    <form action="{{ route('inquiry.submit') }}" method="POST">
        @csrf
        <input type="hidden" name="type" value="wedding">
        <input type="hidden" name="message" value="Destination wedding inquiry submitted from Vivah wedding page.">
        <div class="weddingcontactdetails">
            <input type="text" name="name" placeholder="Guest Name" required />
            <input type="email" name="email" placeholder="Enter your email" required />
            <input type="tel" name="phone" placeholder="Contact Number" required />
            <input type="number" name="guests" placeholder="No. of Guests" min="1" required />
            <input type="date" name="event_date" required />
            <button type="submit" class="hero-btn cta-btn">SUBMIT</button>
        </div>
    </form>
</div>

{{-- LATEST WEDDING BLOGS --}}
<div class="weddingplaces">
    <section class="title-section">
        <div class="title-wrapper">
            <span class="line" data-aos="fade-up"></span>
            <div class="logo-circle" data-aos="fade-up">
                <img src="{{ asset('images/dhr_logo_icon.png') }}" alt="logo">
            </div>
            <span class="line" data-aos="fade-up"></span>
        </div>
        <h2 data-aos="fade-up">Destination Weddings &amp; Celebrations in Dharamshala</h2>
        <p class="utilitesp" data-aos="fade-up">
            Turn your dream wedding into reality at Dhauladhar Heights Resort in Dharamshala. Nestled in the lap of the majestic Dhauladhar mountains, our resort offers a breathtaking backdrop for destination weddings, pre-wedding shoots, and intimate celebrations.
        </p>
    </section>

    <section class="blog-section">
        <div class="section-header" data-aos="fade-up">
            <span class="sub-title">LATEST BLOGS</span>
            <h2>Stories, Travel Guides &amp; Mountain Experiences</h2>
            <p class="section-description">
                Discover the best of Dharamshala with insights from Dhauladhar Heights Resort.
            </p>
        </div>
        <div class="blog-grid">
            @foreach($weddingBlogs as $blog)
            <article class="blog-card" data-aos="fade-up">
                <div class="img-container">
                    <a href="{{ $blog->url }}" aria-label="Read {{ $blog->title }}">
                        <img src="{{ $blog->image_url }}" alt="{{ $blog->title }}" loading="lazy">
                    </a>
                </div>
                <div class="card-content">
                    <span class="category">{{ $blog->category }}</span>
                    <h3 class="post-title"><a href="{{ $blog->url }}">{{ $blog->title }}</a></h3>
                    <div class="post-meta">
                        <span class="date"><i class="fa-regular fa-calendar"></i> {{ ($blog->published_at ?: $blog->created_at)?->format('F d, Y') }}</span>
                    </div>
                </div>
            </article>
            @endforeach
        </div>
        <div class="view-all-btn" data-aos="fade-up">
            <a href="{{ route('blog.index') }}" class="theme-btn">View All Blogs <i class="fas fa-arrow-right"></i></a>
        </div>
    </section>
</div>

{{-- FAQs --}}
@php
    $weddingFaqs = [
        ['question' => 'Is Dhauladhar Heights Resort suitable for destination weddings?', 'answer' => 'Yes, it is a premier destination wedding resort in Dharamshala with panoramic mountain views, grand indoor banquet halls, and outdoor tea-garden lawns.'],
        ['question' => 'Do you provide wedding planning services?', 'answer' => 'We assist with decoration, lighting, floral arrangements, Kangri Dham & multi-cuisine catering, accommodation, and complete event coordination.'],
        ['question' => 'What is the best season for a wedding in Dharamshala?', 'answer' => 'March to June and September to November are ideal for outdoor destination weddings with pleasant weather and clear Dhauladhar peak views.'],
    ];
@endphp
<section class="faq-section">
    <h2>Destination Wedding – FAQs</h2>
    @foreach($weddingFaqs as $faq)
    <div class="faq-item">
        <button type="button" class="faq-question">{{ $faq['question'] }}<span>+</span></button>
        <div class="faq-answer"><p>{{ $faq['answer'] }}</p></div>
    </div>
    @endforeach
</section>
@push('schema')
<script type="application/ld+json">{!! json_encode(\App\Support\SeoHelper::faqSchema($weddingFaqs), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush
@endsection

@push('vendor-scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>
@endpush
