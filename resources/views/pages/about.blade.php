@extends('layouts.app')

@php
    $googleReviewsUrl = 'https://www.google.com/travel/Resorts/entity/CgsI7_2S5eW34JLyARAB/reviews?q=Resort%20dhauladhar%20dharamshala%20tea%20garden&hl=en-IN&gl=in';
@endphp

@section('title', 'Elevating Luxury Hospitality in the Heart of Dharamshala | Dhauladhar Heights Resort')
@section('meta_description', 'Nestled in Dharamshala’s serene tea gardens, Dhauladhar Heights Resort offers 74+ luxury rooms, grand banquet halls, and warm Himalayan hospitality.')

@push('schema')
<script type="application/ld+json">{!! json_encode(\App\Support\SeoHelper::breadcrumbSchema(['Home' => route('home'), 'About Us' => route('about')]), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@push('styles')
<style>
    .read-more-btn {
        color: #5DC5E3;
        font-weight: 600;
        text-decoration: none;
        margin-left: 5px;
        font-size: 13px;
        transition: color 0.3s;
        cursor: pointer;
    }
    .card-box:hover .read-more-btn {
        color: #fff !important;
    }
    .feedback-slider-container {
        max-width: 1090px;
        margin: 60px auto 0;
        overflow: hidden;
        width: 100%;
    }
    .feedback-slider-track {
        display: flex;
        gap: 20px;
        margin: 0;
        max-width: none;
        transition: transform 0.5s ease;
        width: max-content;
    }
    .feedback-slider-track .feedback-card {
        flex: 0 0 350px;
        max-width: 350px;
        min-width: 350px;
    }
    @media (max-width: 1130px) {
        .feedback-slider-container { max-width: 720px; }
    }
    @media (max-width: 760px) {
        .feedback-slider-container { max-width: 350px; }
    }
    @media (max-width: 420px) {
        .feedback-slider-track .feedback-card {
            flex-basis: calc(100vw - 40px);
            max-width: calc(100vw - 40px);
            min-width: calc(100vw - 40px);
        }
    }
</style>
@endpush

@section('content')
  {{-- Hero Section --}}
  <div class="common-hero about-hero">
    <h1 data-aos="fade-down" data-aos-duration="1200">About Us</h1>
    <div class="hero-links" data-aos="fade-up" data-aos-duration="1200" data-aos-delay="300">
      <a href="{{ route('home') }}">THE RESORT</a>
      <a href="{{ route('about') }}">/ About Us</a>
    </div>
  </div>

  {{-- Split Section --}}
  <section class="split-section">
    <div class="split-wrapper">
      <div class="split-image" data-aos="zoom-in">
        <span class="gold-strip"></span>
        <img src="{{ asset('images/Copy-of-DSC09939-scaled.jpg') }}" alt="Luxury Room">
      </div>

      <div class="split-content" data-aos="zoom-in-left">
        <span class="tag">About Dhauladhar Heights Resort</span>
        <h2 class="title">
          Elevating Hospitality in the Heart of the Himalayas
        </h2>

        <p class="description">
          Nestled in Dharamshala’s serene tea gardens, Dhauladhar Heights Resort blends nature, luxury, and warm hospitality. Spread across 4 acres, it offers breathtaking views of the Dhauladhar range. With 74 elegantly designed rooms and suites, the resort provides comfort, sophistication, and tranquility for both leisure and business travellers in a peaceful setting.
        </p>

        <p class="description">
          Dhauladhar Heights Resort features the region’s largest banqueting and events facility, ideal for weddings, corporate gatherings, and celebrations. Guests enjoy scenic mornings and relaxing evenings with modern amenities and spacious venues. Whether for leisure or business, the resort ensures memorable experiences with seamless service, refined comfort, and unmatched natural surroundings in Dharamshala.
        </p>
      </div>
    </div>
  </section>

  {{-- Message from the General Manager --}}
  <div class="teamcontainer">
    <section class="title-section">
      <div class="title-wrapper">
        <span class="line" data-aos="fade-up" data-aos-duration="2000"></span>
        <div class="logo-circle" data-aos="fade-up" data-aos-duration="2000">
          <img src="{{ asset('images/dhr_logo_icon.png') }}" alt="logo">
        </div>
        <span class="line" data-aos="fade-up" data-aos-duration="2000"></span>
      </div>

      <h2 data-aos="fade-up" data-aos-duration="2000">Message from the General Manager</h2>
      <p class="utilitesp" data-aos="fade-up" data-aos-duration="2000">
        At Dhauladhar Heights Resort, we are committed to offering the finest luxury hospitality in Dharamshala. Every guest experience is thoughtfully crafted with warm service, modern comforts, and personalized care, ensuring a memorable and truly welcoming stay in the heart of Himachal Pradesh.
      </p>
    </section>

    <div class="roomscontainer">
      <section class="room-section rowreverse">
        <div class="room-content" data-aos="fade-up" data-aos-delay="200">
          <h2>Message from the General Manager</h2>

          <p class="room-description message">
            "At Dhauladhar Heights Resort, we believe true hospitality lies in creating memorable experiences with warmth and elegance.
          </p>
          <p class="room-description message">
            Set amidst the serene tea gardens of Dharamshala and overlooking the majestic Dhauladhar range, our resort reflects our philosophy of “Elevating Hospitality in the Heart of the Himalayas.” Every detail—from our thoughtfully designed rooms and suites to our grand banqueting spaces—is crafted to offer comfort, luxury, and seamless service.
          </p>
          <p class="room-description message">
            Whether you are here for leisure, business, or celebrations, it is our privilege to make your stay truly exceptional".
          </p>

          <div class="designation">
            <span class="ownername">Warm Regards,</span>
            <h3 class="post">Lucky Nehria</h3>
            <h4>General Manager</h4>
            <h4>Dhauladhar Heights Resort, Dharamshala (H.P)</h4>
          </div>
        </div>

        <div class="room-image gm-image">
          <div class="image-overlay-text">
            <img src="{{ asset('images/HotelManager.jpeg') }}" alt="Lucky Nehria - General Manager" class="ResortManager">
          </div>
        </div>
      </section>
    </div>
  </div>

  {{-- Feedback / Guest Reviews Slider --}}
  <section class="feedback" style="overflow: hidden;">
    <div class="feedback-header" data-aos="zoom-out-up">
      <div>
        <span class="tag">Guest Experiences</span>
        <h2>What Our Guests Say<br> About Their Stay?</h2>
      </div>
      <div style="display:flex; flex-direction:column; align-items:flex-end; gap: 15px;">
        <div class="nav-btns" style="display: flex; gap: 10px;">
          <button type="button" class="feedback-prev rect-btn" style="cursor:pointer; width:40px; height:40px; border:1px solid #ccc; background:#fff; border-radius:4px;"><i class="fa-solid fa-arrow-left"></i></button>
          <button type="button" class="feedback-next rect-btn" style="cursor:pointer; width:40px; height:40px; border:1px solid #ccc; background:#fff; border-radius:4px;"><i class="fa-solid fa-arrow-right"></i></button>
        </div>
        <a href="{{ $googleReviewsUrl }}" target="_blank" rel="noopener" style="text-decoration:none; color:#5DC5E3; font-weight:600; font-size:15px; border-bottom:1px solid #5DC5E3; padding-bottom:2px;">See all reviews <i class="fa-solid fa-arrow-right" style="font-size:12px;"></i></a>
      </div>
    </div>

    <div class="feedback-slider-container" data-aos="zoom-in">
      <div class="feedback-cards feedback-slider-track">
        @foreach($reviews as $rev)
          <div class="feedback-card">
            <div class="card-box">
              <div class="stars">
                @for($i = 1; $i <= 5; $i++)
                  @if($i <= $rev->rating)
                    <i class="fa-solid fa-star" style="color:#cf9a2c;"></i>
                  @else
                    <i class="fa-regular fa-star" style="color:#cf9a2c;"></i>
                  @endif
                @endfor
              </div>
              <p class="review-text-container">
                @if(strlen($rev->review_text) > 120)
                  <span class="review-short">{{ \Illuminate\Support\Str::limit($rev->review_text, 115) }}</span>
                  <a href="{{ $googleReviewsUrl }}" class="read-more-btn" target="_blank" rel="noopener">Read More</a>
                @else
                  {{ $rev->review_text }}
                @endif
              </p>
              <span class="arrow"></span>
            </div>
            <div class="user">
              @if($rev->image_url)
                <img src="{{ $rev->image_url }}" alt="{{ $rev->reviewer_name }}" style="width:50px;height:50px;border-radius:50%;object-fit:cover;">
              @else
                <div style="width:50px;height:50px;border-radius:50%;background:#1D285C;color:#5DC5E3;display:flex;align-items:center;justify-content:center;font-weight:700;">{{ $rev->initials }}</div>
              @endif
              <div>
                <h4>{{ $rev->reviewer_name }}</h4>
                <span>{{ $rev->guest_type }}</span>
              </div>
            </div>
          </div>
        @endforeach
      </div>
    </div>
  </section>

  {{-- Latest Blogs Section --}}
  <section class="blog-section">
    <div class="section-header" data-aos="fade-up">
      <span class="sub-title">LATEST BLOGS</span>
      <h2>Stories, Travel Guides &amp; Mountain Experiences</h2>
      <p class="section-description">
        Discover the best of Dharamshala with insights from Dhauladhar Heights Resort. From travel guides and local attractions to luxury stay experiences and hidden gems near the Dhauladhar mountain range.
      </p>
    </div>

    <div class="blog-grid">
      @foreach($latestBlogs as $blog)
      <article class="blog-card" data-aos="fade-up">
        <div class="img-container">
          <a href="{{ $blog->url }}" aria-label="Read {{ $blog->title }}">
            <img src="{{ $blog->image_url }}" alt="{{ $blog->title }}" loading="lazy" onerror="this.onerror=null; this.src='{{ asset('images/DSC09631-scaled.jpg') }}';">
          </a>
        </div>
        <div class="card-content">
          <span class="category">{{ $blog->category ?: 'General' }}</span>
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
@endsection

@push('scripts')
<script>
  document.addEventListener("DOMContentLoaded", () => {
    const track = document.querySelector('.feedback-slider-track');
    const prevBtn = document.querySelector('.feedback-prev');
    const nextBtn = document.querySelector('.feedback-next');

    if (track && prevBtn && nextBtn) {
      let index = 0;
      const cards = track.querySelectorAll('.feedback-card');
      if (cards.length === 0) return;

      let autoPlayInterval;

      function startAutoPlay() {
        stopAutoPlay();
        autoPlayInterval = setInterval(() => nextBtn.click(), 5000);
      }

      function stopAutoPlay() {
        clearInterval(autoPlayInterval);
      }

      function getGap() {
        return parseFloat(window.getComputedStyle(track).gap) || 0;
      }

      function getCardWidthWithGap() {
        return cards[0].getBoundingClientRect().width + getGap();
      }

      function getVisibleCards() {
        const cardWidthWithGap = getCardWidthWithGap();
        const containerWidth = track.parentElement.offsetWidth + getGap();
        return Math.max(1, Math.min(3, Math.floor(containerWidth / cardWidthWithGap)));
      }

      function getMaxIndex() {
        return Math.max(0, cards.length - getVisibleCards());
      }

      function updateSlider() {
        const cardWidthWithGap = getCardWidthWithGap();
        index = Math.min(index, getMaxIndex());
        track.style.transform = `translateX(-${index * cardWidthWithGap}px)`;
      }

      nextBtn.addEventListener('click', () => {
        stopAutoPlay();
        const visibleCards = getVisibleCards();
        const maxIndex = getMaxIndex();
        index = index < maxIndex ? Math.min(index + visibleCards, maxIndex) : 0;
        updateSlider();
        startAutoPlay();
      });

      prevBtn.addEventListener('click', () => {
        stopAutoPlay();
        const visibleCards = getVisibleCards();
        const maxIndex = getMaxIndex();
        index = index > 0 ? Math.max(index - visibleCards, 0) : maxIndex;
        updateSlider();
        startAutoPlay();
      });

      track.parentElement.addEventListener('mouseenter', stopAutoPlay);
      track.parentElement.addEventListener('mouseleave', startAutoPlay);
      window.addEventListener('resize', updateSlider);

      updateSlider();
      startAutoPlay();
    }
  });
</script>
@endpush
