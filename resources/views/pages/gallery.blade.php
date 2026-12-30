@extends('layouts.app')

@section('title', 'Our Resort Gallery | Dhauladhar Heights Resort Dharamshala')
@section('meta_description', 'Browse luxury rooms, suites, destination weddings, banquet halls, and breathtaking Himalayan views at Dhauladhar Heights Resort, Dharamshala.')

@push('schema')
<script type="application/ld+json">{!! json_encode(\App\Support\SeoHelper::breadcrumbSchema(['Home' => route('home'), 'Gallery' => route('gallery')]), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@section('content')
  {{-- Hero Section --}}
  <div class="common-hero about-hero">
    <h1 data-aos="fade-down" data-aos-duration="1200">Our Resort Gallery</h1>
    <div class="hero-links" data-aos="fade-up" data-aos-duration="1200" data-aos-delay="300">
      <a href="{{ route('home') }}">THE RESORT</a>
      <a href="{{ route('gallery') }}">/ Gallery</a>
    </div>
  </div>

  <section class="editorial-gallery">
    {{-- FILTER BUTTONS --}}
    <div class="editorial-filters">
      <button type="button" class="rect-btn active" data-filter="all">All</button>
      <button type="button" class="rect-btn" data-filter="room">Rooms</button>
      <button type="button" class="rect-btn" data-filter="resort">Resort</button>
      <button type="button" class="rect-btn" data-filter="wedding">Wedding</button>
    </div>

    {{-- MASONRY GRID (24 Exact Photos) --}}
    <div class="editorial-grid">
      {{-- ROOMS --}}
      <div class="editorial-item room"><img src="{{ asset('images/executiveelite.jpg') }}" alt="Executive Room" loading="lazy"></div>
      <div class="editorial-item room"><img src="{{ asset('images/DSC00176-Edit-scaled.jpg') }}" alt="Luxury Room Interior" loading="lazy"></div>
      <div class="editorial-item room"><img src="{{ asset('images/DSC01124-HDR-2-scaled.jpg') }}" alt="Suite Bedroom" loading="lazy"></div>
      <div class="editorial-item room"><img src="{{ asset('images/DSC03083-copy-scaled.jpg') }}" alt="Executive Suite" loading="lazy"></div>
      <div class="editorial-item room"><img src="{{ asset('images/twinbebbed.jpg') }}" alt="Twin Bedded Room" loading="lazy"></div>
      <div class="editorial-item room"><img src="{{ asset('images/presidentialmain.jpg') }}" alt="Presidential Suite" loading="lazy"></div>
      <div class="editorial-item room"><img src="{{ asset('images/DSC01195-HDR-scaled.jpg') }}" alt="Presidential Suite Living" loading="lazy"></div>
      <div class="editorial-item room"><img src="{{ asset('images/DSC00821-HDR-2-1-scaled.jpg') }}" alt="Twin Bedroom View" loading="lazy"></div>

      {{-- WEDDING --}}
      <div class="editorial-item wedding"><img src="{{ asset('images/DSC09149-scaled.jpg') }}" alt="Wedding Dining" loading="lazy"></div>
      <div class="editorial-item wedding"><img src="{{ asset('images/DSC09631-scaled.jpg') }}" alt="Wedding Resort Backdrop" loading="lazy"></div>
      <div class="editorial-item wedding"><img src="{{ asset('images/IMG_3817-scaled.jpg') }}" alt="Wedding Celebration" loading="lazy"></div>
      <div class="editorial-item wedding"><img src="{{ asset('images/IMG_6445-scaled.jpg') }}" alt="Destination Wedding Moment" loading="lazy"></div>
      <div class="editorial-item wedding"><img src="{{ asset('images/PHOTO-2024-01-20-20-04-51.jpg') }}" alt="Wedding Venue Setup" loading="lazy"></div>
      <div class="editorial-item wedding"><img src="{{ asset('images/PHOTO-2024-01-20-20-04-47-2.jpg') }}" alt="Wedding Event" loading="lazy"></div>
      <div class="editorial-item wedding"><img src="{{ asset('images/PHOTO-2024-01-20-20-04-52.jpg') }}" alt="Wedding Reception" loading="lazy"></div>
      <div class="editorial-item wedding"><img src="{{ asset('images/WhatsApp-Image-2026-02-19-at-11.35.01-AM-1.jpeg') }}" alt="Wedding Banquet Hall" loading="lazy"></div>

      {{-- RESORT --}}
      <div class="editorial-item resort"><img src="{{ asset('images/PANO_0001-Pano-2-1-scaled.jpg') }}" alt="Panoramic Resort View" loading="lazy"></div>
      <div class="editorial-item resort"><img src="{{ asset('images/DJI_0158-1-scaled3.jpg') }}" alt="Aerial Resort View" loading="lazy"></div>
      <div class="editorial-item resort"><img src="{{ asset('images/DSC00213-scaled.jpg') }}" alt="Resort Exterior" loading="lazy"></div>
      <div class="editorial-item resort"><img src="{{ asset('images/DSC00214-scaled.jpg') }}" alt="Garden Green Lawn" loading="lazy"></div>
      <div class="editorial-item resort"><img src="{{ asset('images/DSC00210-scaled.jpg') }}" alt="Dhauladhar Mountain View" loading="lazy"></div>
      <div class="editorial-item resort"><img src="{{ asset('images/DSC00219-scaled.jpg') }}" alt="Resort Courtyard" loading="lazy"></div>
      <div class="editorial-item resort"><img src="{{ asset('images/DSC09998-scaled.jpg') }}" alt="Evening Ambiance" loading="lazy"></div>
      <div class="editorial-item resort"><img src="{{ asset('images/WhatsApp-Image-2026-02-19-at-11.34.59-AM-4.jpeg') }}" alt="Resort Hall Interior" loading="lazy"></div>
    </div>
  </section>

  {{-- LIGHTBOX --}}
  <div class="lightbox">
    <span class="close">&times;</span>
    <img class="lightbox-img" alt="Gallery Preview">
  </div>
@endsection
