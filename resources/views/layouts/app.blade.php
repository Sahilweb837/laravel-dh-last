@php
    $siteTitle = \App\Models\SeoSetting::getValue('site_title', 'Dhauladhar Heights Resort | Best Luxury Resort in Dharamshala Himachal Pradesh');
    $siteDesc = \App\Models\SeoSetting::getValue('site_description', 'Best luxury resort in Dharamshala, Himachal Pradesh overlooking the Dhauladhar mountains and Kangra Valley tea gardens.');
    $siteKeywords = \App\Models\SeoSetting::getValue('site_keywords', 'Dhauladhar Heights Resort, best luxury resort in Dharamshala, destination wedding Dharamshala, hotels in Dharamshala');
    $defaultOgImage = asset(\App\Models\SeoSetting::getValue('og_image', 'images/DSC09631-scaled.jpg'));
    $googleVerify = \App\Models\SeoSetting::getValue('google_verification');
    $gaId = \App\Models\SeoSetting::getValue('ga_measurement_id');
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', $siteTitle)</title>
    <meta name="description" content="@yield('meta_description', $siteDesc)">
    <meta name="keywords" content="@yield('meta_keywords', $siteKeywords)">
    <meta name="robots" content="@yield('robots', 'index, follow, max-image-preview:large')">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="canonical" href="@yield('canonical', url()->current())">
    <link rel="icon" type="image/png" href="{{ asset('images/dhr_logo_icon.png') }}">

    @if($googleVerify)
        <meta name="google-site-verification" content="{{ $googleVerify }}">
    @endif

    {{-- Open Graph / Facebook --}}
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:site_name" content="{{ config('resort.name') }}">
    <meta property="og:title" content="@yield('title', $siteTitle)">
    <meta property="og:description" content="@yield('meta_description', $siteDesc)">
    <meta property="og:url" content="@yield('canonical', url()->current())">
    <meta property="og:image" content="@yield('og_image', $defaultOgImage)">
    <meta property="og:locale" content="en_IN">

    {{-- Twitter Card --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('title', $siteTitle)">
    <meta name="twitter:description" content="@yield('meta_description', $siteDesc)">
    <meta name="twitter:image" content="@yield('og_image', $defaultOgImage)">

    {{-- Geo Tags for Local Dharamshala SEO --}}
    <meta name="geo.region" content="IN-HP">
    <meta name="geo.placename" content="Dharamshala, Himachal Pradesh">
    <meta name="geo.position" content="{{ config('resort.geo.lat') }};{{ config('resort.geo.lng') }}">
    <meta name="ICBM" content="{{ config('resort.geo.lat') }}, {{ config('resort.geo.lng') }}">

    {{-- Resort Styles + Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,600;0,700;1,400&family=Lato:wght@300;400;700;900&family=Montserrat:wght@300;400;500;600;700&family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('style.css') }}">

    {{-- JSON-LD Structured Data (Local & Resort SEO) --}}
    <script type="application/ld+json">{!! json_encode(\App\Support\SeoHelper::resortSchema(), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @stack('schema')
    @stack('styles')

    @if($gaId)
        <script async src="https://www.googletagmanager.com/gtag/js?id={{ $gaId }}"></script>
        <script>
            window.dataLayer = window.dataLayer || [];
            function gtag(){dataLayer.push(arguments);}
            gtag('js', new Date());
            gtag('config', '{{ $gaId }}');
        </script>
    @endif
</head>
<body>
    <header class="site-header">
        <div class="top-info">
            <span id="weather"><i class="fa-solid fa-cloud-sun"></i> Dharamshala weather...</span>
            <div class="header-contact">
                <span><i class="fa-solid fa-phone"></i> <a href="tel:{{ preg_replace('/[^0-9+]/', '', config('resort.phone_primary')) }}" style="color:inherit;text-decoration:none;">{{ config('resort.phone_primary') }}</a></span>
                <span><i class="fa-solid fa-envelope"></i> <a href="mailto:{{ config('resort.email') }}" style="color:inherit;text-decoration:none;">{{ config('resort.email') }}</a></span>
            </div>
        </div>

        <nav class="navbar">
            <ul class="nav-left">
                <li><a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'is-active' : '' }}">THE RESORT</a></li>
                <li><a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'is-active' : '' }}">ABOUT</a></li>
                <li><a href="{{ route('rooms') }}" class="{{ request()->routeIs('rooms*') ? 'is-active' : '' }}">ROOMS</a></li>
            </ul>

            <div class="nav-logo">
                <a href="{{ route('home') }}" aria-label="{{ config('resort.name') }} Home">
                    <img src="{{ asset('images/dhr_logo_full_white_720.png') }}" alt="{{ config('resort.name') }} Logo">
                </a>
            </div>

            <ul class="nav-right">
                <li class="nav-dropdown">
                    <a href="#">EVENTS <i class="fa-solid fa-chevron-down"></i></a>
                    <ul class="nav-dropdown-menu">
                        <li>
                            <a href="{{ route('destination-wedding') }}">
                                <i class="fa-solid fa-heart"></i> Destination Wedding
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('events') }}">
                                <i class="fa-solid fa-champagne-glasses"></i> Event Venues
                            </a>
                        </li>
                    </ul>
                </li>
                <li><a href="{{ route('blog.index') }}" class="{{ request()->routeIs('blog*') ? 'is-active' : '' }}">BLOG</a></li>
                <li><a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'is-active' : '' }}">CONTACT</a></li>
            </ul>

            <div class="menu-btn" id="menuOpen" aria-label="Open menu">
                <i class="fa-solid fa-bars"></i>
            </div>
        </nav>
    </header>

    <div class="overlay-menu" id="overlayMenu">
        <div class="overlay-right">
            <span class="close-btn" id="menuClose" aria-label="Close menu"><i class="fa-solid fa-xmark"></i></span>
            <ul class="overlay-links">
                <li><a href="{{ route('home') }}">THE RESORT</a></li>
                <li><a href="{{ route('about') }}">ABOUT</a></li>
                <li><a href="{{ route('rooms') }}">ROOMS</a></li>
                <li><a href="{{ route('destination-wedding') }}">DESTINATION WEDDING</a></li>
                <li><a href="{{ route('events') }}">EVENT VENUES</a></li>
                <li><a href="{{ route('gallery') }}">GALLERY</a></li>
                <li><a href="{{ route('blog.index') }}">BLOG</a></li>
                <li><a href="{{ route('contact') }}">CONTACT</a></li>
            </ul>
        </div>
    </div>

    <main>
        @yield('content')
    </main>

    <footer class="hf-footer">
        <div class="hf-main">
            <div class="hf-col hf-contact hf-overlay" data-aos="fade-up" data-aos-delay="0">
                <h3>CONTACT INFO</h3>
                <ul>
                    <li><i class="fas fa-phone"></i> {{ config('resort.phone_primary') }}<br>{{ config('resort.phone_secondary') }}</li>
                    <li><i class="fas fa-envelope"></i> reservation@dhauladhar<br>heightsresort.com</li>
                    <li><i class="fas fa-map-marker-alt"></i> Dhauladhar Heights Resort, Tea Garden Road, Kunal Pathri, Dharamshala, Himachal Pradesh 176217</li>
                </ul>
                <div class="hf-social">
                    <a href="{{ config('resort.social.facebook') }}" target="_blank" rel="noopener noreferrer" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                    <a href="{{ config('resort.social.instagram') }}" target="_blank" rel="noopener noreferrer" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                    <a href="{{ config('resort.social.youtube') }}" target="_blank" rel="noopener noreferrer" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                    <a href="{{ config('resort.social.linkedin') }}" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>

            <div class="hf-col hf-links" data-aos="fade-up" data-aos-delay="100">
                <h3>USEFUL LINKS</h3>
                <ul>
                    <li><a href="{{ route('about') }}">About</a></li>
                    <li><a href="{{ route('rooms') }}">Rooms &amp; Suites</a></li>
                    <li><a href="{{ route('destination-wedding') }}">Destination Wedding</a></li>
                    <li><a href="{{ route('events') }}">Event Venues</a></li>
                    <li><a href="{{ route('blog.index') }}">News &amp; Blogs</a></li>
                    <li><a href="{{ route('contact') }}">Contact Us</a></li>
                    <li><a href="{{ route('privacy-policy') }}">Privacy Policy</a></li>
                </ul>
            </div>

            <div class="hf-col hf-gallery" data-aos="zoom-in" data-aos-delay="200">
                <h3>GALLERY</h3>
                <a href="{{ route('gallery') }}">
                    <div class="hf-gallery-grid">
                        <img src="{{ asset('images/DSC09149-scaled.jpg') }}" alt="Dining at Dhauladhar Heights" loading="lazy">
                        <img src="{{ asset('images/sangeet1.jpg') }}" alt="Wedding Sangeet" loading="lazy">
                        <img src="{{ asset('images/PHOTO-2024-01-20-20-04-52.jpg') }}" alt="Resort Interiors" loading="lazy">
                        <img src="{{ asset('images/DSC09631-scaled.jpg') }}" alt="Resort Exterior" loading="lazy">
                        <img src="{{ asset('images/aboutbanner - Copy.jpg') }}" alt="Dharamshala Hills" loading="lazy">
                        <img src="{{ asset('images/PHOTO-2024-01-20-20-04-47-2.jpg') }}" alt="Resort Hospitality" loading="lazy">
                    </div>
                </a>
            </div>

            <div class="hf-col hf-newsletter" data-aos="fade-left" data-aos-delay="300">
                <h3>NEWSLETTER</h3>
                <p>Subscribe our Newsletter</p>
                <form action="{{ route('newsletter.subscribe') }}" method="POST" id="newsletterForm">
                    @csrf
                    <input type="email" name="email" placeholder="Enter Email" required>
                    <button type="submit">SUBSCRIBE NOW</button>
                </form>
                @if(session('newsletter_success'))
                    <p style="margin-top:10px;color:#cf9a2c;font-size:13px;">{{ session('newsletter_success') }}</p>
                @endif
            </div>
        </div>

        <div class="hf-bottom">
            © {{ date('Y') }}, Dhauladhar Heights Resort. All Rights Reserved.<br>
            <small>A Unit of NASV Warehouses &amp; Constructions Pvt. Ltd.</small>
        </div>
    </footer>

    {{-- FLOATING BUTTONS (WhatsApp, Call & Live Weather) --}}
    <div class="floating-btns">
        <a href="https://wa.me/{{ config('resort.whatsapp') }}?text=Hello%20I%20want%20to%20book%20a%20room" target="_blank" rel="noopener" class="float-btn whatsapp-btn" aria-label="WhatsApp Chat">
            <i class="fa-brands fa-whatsapp"></i>
        </a>
        <a href="tel:{{ preg_replace('/[^0-9+]/', '', config('resort.phone_secondary')) }}" class="float-btn call-btn" aria-label="Call Resort">
            <i class="fa-solid fa-phone"></i>
        </a>
        <a id="weather4phone" class="float-btn weather-btn" href="#" aria-label="Dharamshala Weather">
            <i class="fa-solid fa-cloud-sun"></i>
            <span class="weather-text" id="weatherText">Loading...</span>
        </a>
        <div id="weatherPopup" class="weather-popup" aria-hidden="true">
            <div class="weather-popup-header">
                <i class="fa-solid fa-cloud-sun"></i> Current weather
            </div>
            <div id="weatherPopupContent" class="weather-popup-content">Loading...</div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
    @stack('vendor-scripts')
    <script src="{{ asset('script.js') }}"></script>
    @if(file_exists(public_path('build/manifest.json')))
        @vite(['resources/js/app.js'])
    @endif
    @stack('scripts')
</body>
</html>
