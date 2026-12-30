@extends('layouts.app')

@section('title', 'Luxury Rooms & Suites in Dharamshala | Dhauladhar Heights Resort')
@section('meta_description', 'Experience comfort and elegance in Executive Rooms, Executive Suites, Presidential Suites, Twin Bedded Rooms, and Deluxe Rooms with breathtaking Dhauladhar mountain views in Dharamshala.')

@push('schema')
<script type="application/ld+json">{!! json_encode(\App\Support\SeoHelper::breadcrumbSchema(['Home' => route('home'), 'Rooms' => route('rooms')]), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@section('content')
  {{-- Hero Section --}}
  <div class="common-hero roomshero">
    <h1 data-aos="fade-down" data-aos-duration="1200">Rooms</h1>
    <div class="hero-links" data-aos="fade-up" data-aos-duration="1200" data-aos-delay="300">
      <a href="{{ route('home') }}">THE RESORT</a>
      <a href="{{ route('rooms') }}">/ Find room</a>
    </div>
  </div>

  {{-- Availability Section --}}
  <section class="availability">
    <div class="availability-box" data-aos="zoom-in">
      <div class="field">
        <label for="checkIn">Check In</label>
        <input type="date" id="checkIn">
      </div>

      <div class="field">
        <label for="checkOut">Check Out</label>
        <input type="date" id="checkOut">
      </div>

      <a href="{{ config('resort.booking_url') }}"
         class="hero-btn cta-btn rect-btn disabled-btn"
         id="bookBtn"
         target="_blank"
         rel="noopener">
        Book Now
      </a>
    </div>
  </section>

  {{-- Title Section --}}
  <section class="title-section">
    <div class="title-wrapper">
      <span class="line" data-aos="fade-up" data-aos-duration="3000"></span>
      <div class="logo-circle" data-aos="fade-up" data-aos-duration="3000">
        <img src="{{ asset('images/dhr_logo_icon.png') }}" alt="logo">
      </div>
      <span class="line" data-aos="fade-up" data-aos-duration="3000"></span>
    </div>

    <h2 data-aos="fade-up" data-aos-duration="3000">Luxury Rooms with Breathtaking <br> Mountain Views</h2>
    <p class="utilitesp" data-aos="fade-up" data-aos-duration="3000">
      Experience comfort and elegance in beautifully appointed rooms and suites at Dhauladhar Heights Resort, offering panoramic views of the majestic Dhauladhar mountain range, modern amenities including high‑speed Wi‑Fi, smart TV, minibar and private balconies, plus thoughtful touches for a relaxing hill‑station stay in Dharamshala.
    </p>
  </section>

  {{-- Room Cards (Exact 5 Alternating Cards, Dynamic from DB) --}}
  @foreach($rooms as $index => $room)
  <div class="roomscontainer">
    <section class="room-section {{ $index % 2 === 1 ? 'rowreverse' : '' }}">
      <div class="room-content" data-aos="fade-up" data-aos-delay="200">
        <h2 class="room-heading">{{ $room->short_title }}</h2>

        @if($room->room_count_label)
        <ul class="room-features">
          <li>{{ $room->room_count_label }}</li>
        </ul>
        @endif

        <p class="room-description">{{ $room->description }}</p>

        <a href="{{ $room->url }}" class="discover-button rect-btn">
          Discover More <i class="fas fa-arrow-right"></i>
        </a>
      </div>

      <div class="room-image">
        <div class="image-overlay-text">
          <img src="{{ $room->card_image_url }}" alt="{{ $room->name }}" loading="lazy">
        </div>
      </div>
    </section>
  </div>
  @endforeach

  {{-- ALL 6 FAQs --}}
  @php
    $roomFaqs = [
      [
        'question' => 'What types of rooms and suites are available at Dhauladhar Heights Resort?',
        'answer' => 'Dhauladhar Heights Resort offers a wide selection of luxury accommodations including Executive Rooms, Deluxe Rooms, Twin Bedded Rooms, Executive Suites, and Presidential Suites, all designed with modern amenities and elegant interiors for a comfortable stay in Dharamshala.',
      ],
      [
        'question' => 'Do the rooms offer views of the Dhauladhar mountains?',
        'answer' => 'Yes, many rooms and suites at our luxury resort in Dharamshala feature breathtaking views of the majestic Dhauladhar mountain range, lush tea gardens, and peaceful Himalayan surroundings.',
      ],
      [
        'question' => 'What amenities are included in the resort rooms?',
        'answer' => 'Our rooms include modern amenities such as high-speed Wi-Fi, smart TVs, comfortable bedding, premium toiletries, room service, spacious bathrooms, and elegant furnishings to ensure a relaxing and luxurious stay experience.',
      ],
      [
        'question' => 'Is breakfast included with room bookings?',
        'answer' => 'Breakfast inclusion depends on the room package selected during booking. Guests can choose from room-only, breakfast-inclusive, or customized stay packages based on their travel preferences.',
      ],
      [
        'question' => 'Are the rooms suitable for families and group stays?',
        'answer' => 'Absolutely. Our spacious rooms and suites are ideal for couples, families, corporate travelers, and group stays, offering comfort, privacy, and easy access to all resort facilities in Dharamshala.',
      ],
      [
        'question' => 'How can I book rooms at Dhauladhar Heights Resort Dharamshala?',
        'answer' => 'You can book your stay directly through our official website or contact our reservations team for the best room rates, exclusive offers, and personalized assistance for your Dharamshala vacation.',
      ],
    ];
  @endphp

  <section class="faq-section">
    <h2>Rooms &amp; Suites – Frequently Asked Questions</h2>
    @foreach($roomFaqs as $faq)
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
  <script type="application/ld+json">{!! json_encode(\App\Support\SeoHelper::faqSchema($roomFaqs), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
  @endpush
@endsection
