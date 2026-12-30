@extends('layouts.app')

@section('title', $room->meta_title ?: ($room->name . ' | Dhauladhar Heights Resort Dharamshala'))
@section('meta_description', $room->meta_description ?: $room->description)
@section('meta_keywords', $room->meta_keywords ?: ($room->name . ', luxury resort Dharamshala, Dhauladhar Heights'))
@section('og_image', $room->hero_image_url)

@push('schema')
<script type="application/ld+json">{!! json_encode(\App\Support\SeoHelper::roomSchema($room), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
<script type="application/ld+json">{!! json_encode(\App\Support\SeoHelper::breadcrumbSchema(['Home' => route('home'), 'Rooms' => route('rooms'), $room->name => $room->url]), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@section('content')
  {{-- Hero Section --}}
  <div class="common-hero" id="roomHero" style="background-image:url('{{ $room->hero_image_url }}');">
    <h1 data-aos="fade-down" data-aos-duration="1200">{{ $room->name }}</h1>
    <div class="hero-links" data-aos="fade-up" data-aos-duration="1200" data-aos-delay="300">
      <a href="{{ route('home') }}">THE RESORT</a>
      <a href="{{ route('rooms') }}">/ Rooms</a>
      <a href="{{ $room->url }}">/ {{ $room->name }}</a>
    </div>
  </div>

  {{-- Room Detail Title --}}
  <div class="romm-detail">
    <section class="title-section">
      <div class="title-wrapper">
        <span class="line" data-aos="fade-up" data-aos-duration="3000"></span>
        <div class="logo-circle" data-aos="fade-up" data-aos-duration="3000">
          <img src="{{ asset('images/dhr_logo_icon.png') }}" alt="logo">
        </div>
        <span class="line" data-aos="fade-up" data-aos-duration="3000"></span>
      </div>

      <h2 data-aos="fade-up" data-aos-duration="3000">Room Details</h2>
      <p class="utilitesp" data-aos="fade-up" data-aos-duration="3000">
        Stay in comfort and style at Dhauladhar Heights Resort, with rooms offering stunning Dhauladhar mountain views, modern
        amenities, and cozy interiors. Perfect for couples, families, or solo travelers, each room ensures a relaxing and memorable
        stay in Dharamshala.
      </p>
    </section>
  </div>

  {{-- ROOMS SWITCHER BUTTONS --}}
  <div class="room-buttons">
    @foreach($allRooms as $item)
    <div class="room-button rect-btn {{ $item->id === $room->id ? 'active' : '' }}" data-room="{{ $item->slug }}">
      <a href="{{ $item->url }}">{{ $item->name === 'Twin Bedded Room' ? 'Twin Bed' : $item->name }}</a>
    </div>
    @endforeach
  </div>

  {{-- Selected Room Details (SSR for SEO + enhanced by script.js) --}}
  <div class="roomscontainer">
    <section class="room-section" id="roomDetails">
      <div class="room-content" data-aos="fade-up">
        <h2 class="room-heading">{{ $room->short_title }}</h2>
        @if($room->room_count_label)
        <ul class="room-features">
          <li>{{ $room->room_count_label }}</li>
        </ul>
        @endif
        <p class="room-description">{{ $room->description }}</p>
        <a href="{{ $room->booking_url ?: config('resort.booking_url') }}" target="_blank" rel="noopener" class="discover-button rect-btn">
          BOOK now
        </a>
      </div>
      <div class="room-image">
        <div class="image-overlay-text">
          <img src="{{ $room->card_image_url }}" alt="{{ $room->name }}">
        </div>
      </div>
    </section>
  </div>

  {{-- Amenities + Selected Room 3-Image Auto Slider --}}
  <div class="roomscontainer">
    <section class="room-section">
      <div class="room-content" data-aos="fade-left">
        <div class="roomaminities-content">
          <span class="roomaminities-subtitle">AMENITIES</span>
          <h2 class="roomaminities-title">What's Included</h2>
          <ul class="roomaminities-list">
            @foreach(($room->amenities ?: ['Free Wi-Fi', 'LED / Smart TV with cable channels', 'Wardrobe', 'Mountain / Garden View', 'Cubical Shower']) as $amenity)
              <li>{{ $amenity }}</li>
            @endforeach
          </ul>
        </div>
      </div>

      <div class="room-image">
        <div class="selectedroomslider">
          <div class="slides"></div>
          <div class="slider-dots"></div>
        </div>
      </div>
    </section>
  </div>

  {{-- Rooms Auto-Play Showcase Slider --}}
  <div class="rooms-slider">
    <div class="rooms-track">
      @foreach($allRooms->take(4) as $idx => $sRoom)
      <div class="room-slide {{ $idx === 0 ? 'active' : '' }}">
        <div class="roomscontainer">
          <section class="room-section rowreverse">
            <div class="room-content" data-aos="fade-left">
              <h2 class="room-heading">{{ $sRoom->short_title }}</h2>
              @if($sRoom->room_count_label)
              <ul class="room-features">
                <li>{{ $sRoom->room_count_label }}</li>
              </ul>
              @endif
              <p class="room-description">{{ $sRoom->description }}</p>
              <a href="{{ $sRoom->url }}" class="discover-button rect-btn">
                Discover More <i class="fas fa-arrow-right"></i>
              </a>
            </div>
            <div class="room-image">
              <div class="image-overlay-text">
                <img src="{{ $sRoom->card_image_url }}" alt="{{ $sRoom->name }}" loading="lazy">
              </div>
            </div>
          </section>
        </div>
      </div>
      @endforeach
    </div>
    <div class="slider-dots"></div>
  </div>

  {{-- ALL 6 LUXURY STAY FAQs --}}
  @php
    $detailFaqs = [
      [
        'question' => 'What makes the rooms at Dhauladhar Heights Resort special?',
        'answer' => 'Thoughtfully designed with elegant interiors, premium comforts, and breathtaking Dhauladhar mountain views, every room at Dhauladhar Heights Resort offers a perfect blend of luxury, tranquility, and Himalayan charm for an unforgettable Dharamshala stay.',
      ],
      [
        'question' => 'Do the rooms feature scenic mountain views?',
        'answer' => 'Yes, most rooms and suites open to stunning views of the majestic Dhauladhar ranges, lush tea gardens, and serene natural surroundings, creating a peaceful retreat in the heart of Dharamshala.',
      ],
      [
        'question' => 'What in-room amenities can guests expect?',
        'answer' => 'Guests can enjoy luxurious bedding, high-speed Wi-Fi, Smart LED television, premium bath amenities, elegant bathrooms, tea & coffee facilities, wardrobe space, room service, and carefully curated comforts designed for a refined hospitality experience.',
      ],
      [
        'question' => 'Are the rooms suitable for couples and family stays?',
        'answer' => 'Absolutely. Whether you are planning a romantic getaway, a family vacation, or a relaxing mountain retreat, our spacious accommodations are crafted to deliver comfort, privacy, and memorable moments for every guest.',
      ],
      [
        'question' => 'What are the check-in and check-out timings?',
        'answer' => 'Check-in begins at 2:00 PM and check-out is until 11:00 AM. Our hospitality team will gladly assist with early arrivals or late departures, subject to room availability.',
      ],
      [
        'question' => 'Is dining and room service available for guests?',
        'answer' => 'Yes, guests can indulge in delicious cuisine and personalized in-room dining services, allowing you to enjoy exceptional hospitality and comfort throughout your stay.',
      ],
    ];
  @endphp

  <section class="faq-section">
    <h2>Luxury Stay FAQs</h2>
    @foreach($detailFaqs as $faq)
    <div class="faq-item">
      <button type="button" class="faq-question">
        {{ $faq['question'] }}
        <span>+</span>
      </button>
      <div class="faq-answer">
        <p>{{ $faq['answer'] }}</p>
      </div>
    </div>
    @endforeach
  </section>
  @push('schema')
  <script type="application/ld+json">{!! json_encode(\App\Support\SeoHelper::faqSchema($detailFaqs), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
  @endpush
@endsection
