@extends('layouts.app')

@section('title', 'Contact Us | Dhauladhar Heights Resort Dharamshala')
@section('meta_description', 'Get in touch with Dhauladhar Heights Resort on Tea Garden Road, Kunal Pathri, Dharamshala for bookings, destination weddings, and event inquiries.')

@push('schema')
<script type="application/ld+json">{!! json_encode(\App\Support\SeoHelper::breadcrumbSchema(['Home' => route('home'), 'Contact' => route('contact')]), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@section('content')
  {{-- Hero Section --}}
  <div class="common-hero contact-hero">
    <h1 data-aos="fade-down" data-aos-duration="1200">Contact</h1>
    <div class="hero-links" data-aos="fade-up" data-aos-duration="1200" data-aos-delay="300">
      <a href="{{ route('home') }}">THE RESORT</a>
      <a href="{{ route('contact') }}">/ Contact</a>
    </div>
  </div>

  {{-- Contact Form Section --}}
  <section class="contact-section contactpage">
    <div class="contact-wrapper">

      {{-- LEFT IMAGE --}}
      <div class="contact-information" data-aos="zoom-in" data-aos-duration="1000">
        <div class="contactimage">
          <img src="{{ asset('images/aboutbanner - Copy.jpg') }}" alt="reception area">
        </div>
      </div>

      {{-- RIGHT FORM (Connected to Laravel DB + Mail) --}}
      <div class="contact-form" data-aos="zoom-in" data-aos-duration="1000" data-aos-delay="200">
        <h3>GET IN TOUCH</h3>

        @if(session('success'))
          <div style="background:#dcfce7; color:#166534; padding:12px 16px; border-radius:6px; margin-bottom:16px; font-size:14px;">
            <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
          </div>
        @endif

        @if($errors->any())
          <div style="background:#fee2e2; color:#991b1b; padding:12px 16px; border-radius:6px; margin-bottom:16px; font-size:14px;">
            @foreach($errors->all() as $error)
              <div>{{ $error }}</div>
            @endforeach
          </div>
        @endif

        <form action="{{ route('inquiry.submit') }}" method="POST" id="laravelContactForm">
          @csrf
          <input type="hidden" name="type" value="{{ request('type', 'contact') }}">
          @if(request('room'))
            <input type="hidden" name="room_type" value="{{ request('room') }}">
          @endif

          <div class="input-group">
            <input type="text" name="name" value="{{ old('name') }}" required>
            <label>Your Name</label>
          </div>

          <div class="input-group">
            <input type="email" name="email" value="{{ old('email') }}" required>
            <label>Email Address</label>
          </div>

          <div class="input-group">
            <input type="tel" name="phone" value="{{ old('phone') }}" required>
            <label>Phone Number</label>
          </div>

          <div class="input-group">
            <textarea name="message" required>{{ old('message', request('room') ? 'I would like to inquire about ' . request('room') . '.' : '') }}</textarea>
            <label>Your Message</label>
          </div>

          <button type="submit" class="rect-btn">SEND MESSAGE</button>
        </form>
      </div>

    </div>
  </section>

  {{-- Location Details --}}
  <section class="dh-contact-area">
    <div class="dh-contact-top">
      <small>CONTACT US</small>
      <h2>CONTACT WITH <span>US</span></h2>
      <p>
        Get in touch with Dhauladhar Heights for bookings, inquiries, or assistance.
        Our friendly team is here to provide seamless support and ensure your stay is unforgettable.
      </p>
    </div>

    <div class="dh-box-wrapper">
      {{-- CALL --}}
      <div class="dh-contact-card">
        <div class="dh-icon"><i class="fas fa-phone-alt"></i></div>
        <h3>Call Us Now</h3>
        <p>
          +91 70188-41900<br>
          +91 80915-08200
        </p>
      </div>

      {{-- EMAIL --}}
      <div class="dh-contact-card">
        <div class="dh-icon"><i class="fas fa-envelope"></i></div>
        <h3>Email Us</h3>
        <p>
          reservation@dhauladharheights<br>
          resort.com
        </p>
      </div>

      {{-- LOCATION --}}
      <div class="dh-contact-card">
        <div class="dh-icon"><i class="fas fa-location-dot"></i></div>
        <h3>Find us</h3>
        <p>
          Dhauladhar Heights Resort<br>
          Tea Garden Road, Kunal Pathri,<br>
          Dharamshala, Himachal Pradesh 176217
        </p>
      </div>
    </div>
  </section>

  {{-- DHARAMSHALA MAP --}}
  <div class="map-wrapper">
    <iframe class="hotel-map"
      src="https://maps.google.com/maps?q=Dhauladhar%20Heights%20Resort%20Dharamshala&t=&z=15&ie=UTF8&iwloc=&output=embed"
      loading="lazy" allowfullscreen>
    </iframe>
  </div>

  {{-- MAP FEATURES --}}
  <div class="map-features">
    <div class="feature">
      <i class="fa-solid fa-mountain-sun"></i>
      <h4>Mountain Views</h4>
      <p>Breathtaking Dhauladhar range</p>
    </div>

    <div class="feature">
      <i class="fa-solid fa-car"></i>
      <h4>Parking</h4>
      <p>Spacious on-site parking</p>
    </div>

    <div class="feature">
      <i class="fa-solid fa-location-crosshairs"></i>
      <h4>Prime Location</h4>
      <p>Close to McLeod Ganj</p>
    </div>

    <div class="feature">
      <i class="fa-solid fa-plane"></i>
      <h4>Airport Access</h4>
      <p>20 min from Kangra Airport</p>
    </div>
  </div>
@endsection
