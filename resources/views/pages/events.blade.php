@extends('layouts.app')

@section('title', 'Event Venues & Corporate Conferences in Dharamshala | Dhauladhar Heights Resort')
@section('meta_description', 'Host corporate conferences, banquets, weddings, and private celebrations at Amaltas Hall (600 guests), Gulmohar Hall, Nargis Hall, Board Room & Garden Green Lawn in Dharamshala.')

@push('schema')
<script type="application/ld+json">{!! json_encode(\App\Support\SeoHelper::breadcrumbSchema(['Home' => route('home'), 'Event Venues' => route('events')]), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@section('content')
  {{-- Hero Section (3-Slide Main Banner) --}}
  <div class="mainherobanner">
    <div class="banneritem activebanner" style="background-image:url('{{ asset('images/DSC02153 (1).jpg') }}')">
      <div class="banneroverlay"></div>
      <div class="bannercontent common-hero">
        <h1>Corporate Events &amp; Conferences</h1>
        <div class="hero-links" data-aos="fade-up" data-aos-duration="1200" data-aos-delay="300">
          <a href="{{ route('home') }}">THE RESORT</a>
          <a href="{{ route('events') }}">/ Events</a>
        </div>
      </div>
    </div>

    <div class="banneritem" style="background-image:url('{{ asset('images/DSC01910.jpg') }}')">
      <div class="banneroverlay"></div>
      <div class="bannercontent common-hero">
        <h1>Private Parties &amp; Celebrations</h1>
        <div class="hero-links" data-aos="fade-up" data-aos-duration="1200" data-aos-delay="300">
          <a href="{{ route('home') }}">THE RESORT</a>
          <a href="{{ route('events') }}">/ Events</a>
        </div>
      </div>
    </div>

    <div class="banneritem" style="background-image:url('{{ asset('images/IMG_1013 (2).JPG') }}')">
      <div class="banneroverlay"></div>
      <div class="bannercontent common-hero">
        <h1>Meet, Work &amp; Inspire</h1>
        <div class="hero-links" data-aos="fade-up" data-aos-duration="1200" data-aos-delay="300">
          <a href="{{ route('home') }}">THE RESORT</a>
          <a href="{{ route('events') }}">/ Events</a>
        </div>
      </div>
    </div>

    <div class="bannercontrols">
      <div class="bannercontrol activecontrol"></div>
      <div class="bannercontrol"></div>
      <div class="bannercontrol"></div>
    </div>
  </div>

  {{-- Conferences & Events Venues Intro --}}
  <section class="title-section">
    <div class="title-wrapper">
      <span class="line" data-aos="fade-up" data-aos-duration="2000"></span>
      <div class="logo-circle" data-aos="fade-up" data-aos-duration="2000">
        <img src="{{ asset('images/dhr_logo_icon.png') }}" alt="logo">
      </div>
      <span class="line" data-aos="fade-up" data-aos-duration="2000"></span>
    </div>

    <h2 data-aos="fade-up" data-aos-duration="2000">Conferences &amp; Events Venues</h2>
    <p class="utilitesp" data-aos="fade-up" data-aos-duration="2000">
      Host exceptional gatherings with Dhauladhar Heights Resort, a premier meetings and events venue in Dharamshala.
      Nestled amidst the scenic beauty of the Dhauladhar mountains, our resort offers elegant event spaces, modern
      conference facilities, luxury accommodation, curated catering, and personalized service for seamless experiences.
    </p>
  </section>

  <div class="facility-card" data-aos="fade-right" data-aos-offset="300" data-aos-easing="ease-in-sine">
    <div class="facility-image">
      <img src="{{ asset('images/event.jpeg') }}" alt="events">
    </div>
    <div class="facility-content">
      <h4 class="tag">Book Your Event With Us</h4>

      <p class="facility-desc">
        Whether you are planning a corporate meeting in Dharamshala, business conference, team retreat, destination
        celebration, birthday party, or private social event, we provide the perfect setting for every occasion.
      </p>

      <p class="facility-desc">
        Recognized as one of the finest event venues in Dharamshala, Himachal Pradesh, Dhauladhar Heights Resort combines
        natural surroundings with premium hospitality to make every meeting productive and every event unforgettable.
        From executive board meetings and corporate offsites to family celebrations and private events, we create flawless
        experiences in one of the most beautiful destinations in Himachal Pradesh.
      </p>

      <a href="{{ config('resort.booking_url') }}" target="_blank" rel="noopener" class="eventbtn discover-button rect-btn">
        Book Now <i class="fas fa-arrow-right"></i>
      </a>
    </div>
  </div>

  {{-- Our Commitment --}}
  <section class="title-section">
    <div class="title-wrapper">
      <span class="line" data-aos="fade-up" data-aos-duration="2000"></span>
      <div class="logo-circle" data-aos="fade-up" data-aos-duration="2000">
        <img src="{{ asset('images/dhr_logo_icon.png') }}" alt="logo">
      </div>
      <span class="line" data-aos="fade-up" data-aos-duration="2000"></span>
    </div>

    <h2 data-aos="fade-up" data-aos-duration="2000">Our Commitment</h2>
    <p class="utilitesp" data-aos="fade-up" data-aos-duration="2000">
      At Resort Dhauladhar Heights, our commitment to innovation and personalised elegance is unwavering as our experts craft your meetings.
    </p>
  </section>

  {{-- Events Slider (6 Slides) --}}
  <section class="event-slider" data-aos="fade-up" data-aos-duration="2000">
    <button type="button" class="event-arrow event-prev desktop-control" aria-label="Previous"><i class="fa-solid fa-arrow-left"></i></button>

    <div class="event-slider-viewport">
      <div class="event-slider-track">
        <div class="event-slide">
          <img src="{{ asset('images/planevents-scaled.jpg') }}" alt="event-1">
          <h4>Customized Celebration Experiences</h4>
          <p>Celebrate birthdays, anniversaries, receptions, and private gatherings with personalized themes and luxury arrangements.</p>
        </div>

        <div class="event-slide">
          <img src="{{ asset('images/IMG_1057 (2).JPG') }}" alt="event-2">
          <h4>Customized Celebration Experiences</h4>
          <p>Celebrate birthdays, anniversaries, receptions, and private gatherings with personalized themes and luxury arrangements.</p>
        </div>

        <div class="event-slide">
          <img src="{{ asset('images/DSC02153 (1).jpg') }}" alt="event-3">
          <h4>Award Ceremony Celebrations</h4>
          <p>Host prestigious award nights and recognition ceremonies with sophisticated event styling and seamless management.</p>
        </div>

        <div class="event-slide">
          <img src="{{ asset('images/WhatsApp-Image-2026-02-19-at-11.34.58-AM-2.jpeg') }}" alt="event-4">
          <h4>Conference Seating Arrangements</h4>
          <p>Elegant and professionally planned seating layouts designed for corporate meetings, seminars, and business conferences.</p>
        </div>

        <div class="event-slide">
          <img src="{{ asset('images/IMG_9768 (1).jpg') }}" alt="event-5">
          <h4>Conference</h4>
          <p>Host professional conferences and corporate gatherings with modern event spaces, seamless arrangements, advanced facilities, and a refined atmosphere.</p>
        </div>

        <div class="event-slide">
          <img src="{{ asset('images/IMG_1013 (2).JPG') }}" alt="event-6">
          <h4>Corporate Event Management</h4>
          <p>From product launches to executive gatherings, experience flawless corporate event planning and premium hospitality.</p>
        </div>
      </div>
    </div>

    <button type="button" class="event-arrow event-next desktop-control" aria-label="Next">
      <i class="fa-solid fa-arrow-right"></i>
    </button>

    <div class="event-mobile-controls">
      <button type="button" class="event-arrow event-prev" aria-label="Previous"><i class="fa-solid fa-arrow-left"></i></button>
      <button type="button" class="event-arrow event-next" aria-label="Next"><i class="fa-solid fa-arrow-right"></i></button>
    </div>
  </section>

  {{-- Meeting And Conference Venues --}}
  <section class="title-section">
    <div class="title-wrapper">
      <span class="line" data-aos="fade-up" data-aos-duration="2000"></span>
      <div class="logo-circle" data-aos="fade-up" data-aos-duration="2000">
        <img src="{{ asset('images/dhr_logo_icon.png') }}" alt="logo">
      </div>
      <span class="line" data-aos="fade-up" data-aos-duration="2000"></span>
    </div>

    <h2 data-aos="fade-up" data-aos-duration="2000">Meeting And Conference Venues</h2>
    <p class="utilitesp" data-aos="fade-up" data-aos-duration="2000">
      Step into a realm of remarkable possibilities and explore a curated selection of versatile meeting and conference
      venues. From client conclaves, strategic think tank meets and grand conferences, discover spaces crafted for excellence.
    </p>
  </section>

  <section class="venue-section">
    <div class="venue-images" data-aos="fade-up" data-aos-delay="100">
      <div class="venue-image-card" data-event="wedding corporate" data-capacity="600">
        <img src="{{ asset('images/event.jpeg') }}" alt="Amaltas Hall" loading="lazy">
        <div class="venue-info">
          <h2>AMALTAS HALL</h2>
          <p class="specs">Indoor | 20000 Sq. Ft | Capacity: 600 guests</p>
          <p class="desc">Grand indoor hall perfect for weddings and large corporate events</p>
          <a href="{{ route('contact') }}?type=event&room=AMALTAS%20HALL" class="enquire-btn rect-btn">Enquire Now</a>
        </div>
      </div>

      <div class="venue-image-card" data-event="corporate conference" data-capacity="200">
        <img src="{{ asset('images/WhatsApp-Image-2026-02-19-at-11.34.59-AM-5.jpeg') }}" alt="Gulmohar Hall" loading="lazy">
        <div class="venue-info">
          <h2>GULMOHAR HALL</h2>
          <p class="specs">Indoor | 8000 Sq. Ft | Capacity: 200 guests</p>
          <p class="desc">Versatile hall for conferences and corporate events</p>
          <a href="{{ route('contact') }}?type=event&room=GULMOHAR%20HALL" class="enquire-btn rect-btn">Enquire Now</a>
        </div>
      </div>

      <div class="venue-image-card" data-event="wedding corporate" data-capacity="150">
        <img src="{{ asset('images/WhatsApp-Image-2026-02-19-at-11.35.00-AM-2.jpeg') }}" alt="Nargis Hall" loading="lazy">
        <div class="venue-info">
          <h2>NARGIS HALL</h2>
          <p class="specs">Indoor | 7000 Sq. Ft | Capacity: 150 guests</p>
          <p class="desc">Elegant hall for medium-sized weddings and corporate gatherings</p>
          <a href="{{ route('contact') }}?type=event&room=NARGIS%20HALL" class="enquire-btn rect-btn">Enquire Now</a>
        </div>
      </div>

      <div class="venue-image-card" data-event="corporate conference" data-capacity="40">
        <img src="{{ asset('images/WhatsApp-Image-2026-02-19-at-11.34.58-AM-2.jpeg') }}" alt="Meeting Room" loading="lazy">
        <div class="venue-info">
          <h2>MEETING ROOM</h2>
          <p class="specs">Indoor | 600 Sq. Ft | Capacity: 40 guests</p>
          <p class="desc">Professional space for meetings and small conferences</p>
          <a href="{{ route('contact') }}?type=event&room=MEETING%20ROOM" class="enquire-btn rect-btn">Enquire Now</a>
        </div>
      </div>

      <div class="venue-image-card" data-event="corporate" data-capacity="10">
        <img src="{{ asset('images/WhatsApp-Image-2026-02-19-at-11.35.00-AM-3.jpeg') }}" alt="Board Room" loading="lazy">
        <div class="venue-info">
          <h2>BOARD ROOM</h2>
          <p class="specs">Indoor | 200 Sq. Ft | Capacity: 10 guests</p>
          <p class="desc">Executive boardroom for high-level meetings</p>
          <a href="{{ route('contact') }}?type=event&room=BOARD%20ROOM" class="enquire-btn rect-btn">Enquire Now</a>
        </div>
      </div>

      <div class="venue-image-card" data-event="wedding" data-capacity="200">
        <img src="{{ asset('images/DSC00214-scaled.jpg') }}" alt="Garden Green Lawn 1" loading="lazy">
        <div class="venue-info">
          <h2>GARDEN GREEN LAWN 1</h2>
          <p class="specs">Outdoor | 6000 Sq. Ft | Capacity: 200 guests</p>
          <p class="desc">Beautiful outdoor lawn perfect for garden weddings</p>
          <a href="{{ route('contact') }}?type=event&room=GARDEN%20GREEN%20LAWN%201" class="enquire-btn rect-btn">Enquire Now</a>
        </div>
      </div>
    </div>
  </section>

  {{-- FACT SHEET SECTION --}}
  <div class="roomscontainer">
    <section class="room-section rowreverse factsheetsection">
      <div class="room-content" data-aos="fade-up" data-aos-delay="200">
        <h2 class="room-heading">Dhauladhar Heights Resort – Luxury Resort in Dharamshala</h2>

        <p class="room-description">
          Discover the complete experience of Dhauladhar Heights Resort, a luxury Resort in Dharamshala offering
          breathtaking views of the Himalayan ranges, elegant accommodations, and world-class hospitality. Designed for
          travelers seeking comfort, serenity, and unforgettable moments, our resort blends nature with modern luxury.
        </p>

        <p class="room-description">
          Download our detailed fact sheet to explore everything about our resort — including room categories,
          amenities, wedding venues, dining options, and exclusive services. Whether you're planning a destination
          wedding, corporate retreat, or relaxing vacation in Dharamshala, this guide provides all the essential
          information you need to plan your stay with confidence.
        </p>

        <a href="{{ route('contact') }}?type=event" class="discover-button rect-btn">
          Download Fact Sheet <i class="fas fa-arrow-right"></i>
        </a>
      </div>

      <div class="room-image">
        <div class="image-overlay-text">
          <img src="{{ asset('images/DJI_0158-1-scaled3.jpg') }}" alt="Dhauladhar Heights Resort">
        </div>
      </div>
    </section>
  </div>

  {{-- FAQ SECTION --}}
  @php
    $eventFaqs = [
      [
        'question' => 'Does Dhauladhar Heights Resort host destination weddings?',
        'answer' => 'Yes, Dhauladhar Heights Resort is an ideal venue for destination weddings, pre-wedding celebrations, receptions, engagements, and private gatherings with breathtaking mountain views and elegant event spaces.',
      ],
      [
        'question' => 'What types of events can be organized at the resort?',
        'answer' => 'We host weddings, corporate events, birthday celebrations, anniversary parties, cocktail evenings, family functions, social gatherings, and luxury private events.',
      ],
      [
        'question' => 'What is the guest capacity for events?',
        'answer' => 'Our event spaces can comfortably accommodate both intimate celebrations and large-scale gatherings with customized seating and décor arrangements.',
      ],
      [
        'question' => 'Are decoration and event planning services available?',
        'answer' => 'Yes, our team can assist with elegant décor setups, floral arrangements, stage design, lighting, entertainment, and complete event planning services.',
      ],
      [
        'question' => 'Is accommodation available for wedding guests and event attendees?',
        'answer' => 'Absolutely. The resort offers luxury rooms and suites for guests, ensuring a comfortable and memorable stay during weddings and events.',
      ],
    ];
  @endphp

  <section class="faq-section">
    <h2>Event Venue – FAQs</h2>
    @foreach($eventFaqs as $faq)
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
  <script type="application/ld+json">{!! json_encode(\App\Support\SeoHelper::faqSchema($eventFaqs), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
  @endpush
@endsection
