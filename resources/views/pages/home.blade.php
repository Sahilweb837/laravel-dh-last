@extends('layouts.app')

@section('title', 'Dhauladhar Heights Resort | Best Luxury Resort in Dharamshala Himachal Pradesh')
@section('meta_description', 'Discover luxury at Dhauladhar Heights Resort, a premier mountain retreat in Dharamshala offering elegant stays, panoramic Himalayan views, swimming pool, fine dining, and unforgettable experiences.')

@section('content')
    {{-- Hero Slider --}}
    <section class="luxury-slider" data-aos="fade-up" data-aos-duration="1000" data-aos-easing="ease-in-out">
        <div class="slider-track">
            <div class="slider-item is-active" style="background-image:url('{{ asset('images/heromainslide.jpg') }}')">
                <div class="slider-overlay"></div>
                <div class="slider-content">
                    <p>Luxury mountain retreat surrounded by the beauty of Dharamshala</p>
                    <h1>Dhauladhar Heights Resort – Premium Stay in Dharamshala</h1>
                </div>
            </div>
            <div class="slider-item" style="background-image:url('{{ asset('images/heromainslide2.jpg') }}')">
                <div class="slider-overlay"></div>
                <div class="slider-content">
                    <p>Wake up to breathtaking Himalayan views and peaceful nature</p>
                    <h1>Experience Comfort &amp; Scenic Beauty at Dhauladhar Heights Resort</h1>
                </div>
            </div>
            <div class="slider-item" style="background-image:url('{{ asset('images/DJI_0158-1-scaled3.jpg') }}')">
                <div class="slider-overlay"></div>
                <div class="slider-content">
                    <p>Elegant rooms, modern amenities, and unforgettable mountain hospitality</p>
                    <h1>Dhauladhar Heights Resort – Luxury Resort in Dharamshala</h1>
                </div>
            </div>
        </div>
    </section>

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

    {{-- Rooms Section --}}
    <div class="common-container">
        <section class="rooms-section">
            <section class="title-section">
                <div class="title-wrapper">
                    <span class="line" data-aos="fade-up" data-aos-duration="2000"></span>

                    <div class="logo-circle" data-aos="fade-up" data-aos-duration="2000">
                        <img src="{{ asset('images/dhr_logo_icon.png') }}" alt="logo">
                    </div>

                    <span class="line" data-aos="fade-up" data-aos-duration="2000"></span>
                </div>

                <h2 data-aos="fade-up" data-aos-duration="3000">Our Luxurious Rooms</h2>
                <p class="utilitesp" data-aos="fade-up" data-aos-duration="2000">
                    Discover luxury at Dhauladhar Heights Resort, a premium mountain retreat in Dharamshala offering elegant stays, panoramic Himalayan views, world-class hospitality, and unforgettable experiences for couples, families, and luxury travelers in Himachal Pradesh.
                </p>
            </section>

            {{-- Rooms Card Grid --}}
            <div class="roomCardGrid">
                {{-- Presidential Suite CARD 1 --}}
                <div class="roomCard" data-aos="fade-left" data-aos-delay="100">
                    <div class="roomCardImage">
                        <img src="{{ asset('images/presidentialmain.jpg') }}" alt="Presidential Suite">
                        <a href="{{ route('rooms.show', 'presidential-suite') }}" class="roomViewBtn">
                            View Details <i class="fa fa-arrow-right" aria-hidden="true"></i>
                        </a>
                    </div>
                    <div class="roomCardBody">
                        <h2 class="roomTitle">Presidential Suite</h2>
                        <p class="roomSize">Experience the finest luxury in Dharamshala with our Presidential Suite...</p>
                    </div>
                </div>

                {{-- Executive Suite CARD 2 --}}
                <div class="roomCard" data-aos="zoom-in" data-aos-delay="100">
                    <div class="roomCardImage">
                        <img src="{{ asset('images/executivesuite.jpg') }}" alt="Executive Suite">
                        <a href="{{ route('rooms.show', 'executive-suite') }}" class="roomViewBtn">
                            View Details <i class="fa fa-arrow-right" aria-hidden="true"></i>
                        </a>
                    </div>
                    <div class="roomCardBody">
                        <h2 class="roomTitle">Executive Suite</h2>
                        <p class="roomSize">Designed for those who prefer extra space and luxury, the Executive Suite...</p>
                    </div>
                </div>

                {{-- Executive Room CARD 3 --}}
                <div class="roomCard" data-aos="fade-right" data-aos-delay="100">
                    <div class="roomCardImage">
                        <img src="{{ asset('images/DSC00963.jpg') }}" alt="Executive Room">
                        <a href="{{ route('rooms.show', 'executive-room') }}" class="roomViewBtn">
                            View Details <i class="fa fa-arrow-right" aria-hidden="true"></i>
                        </a>
                    </div>
                    <div class="roomCardBody">
                        <h2 class="roomTitle">Executive Room</h2>
                        <p class="roomSize">A perfect blend of comfort and functionality, our Executive Rooms ....</p>
                    </div>
                </div>
            </div>
        </section>
    </div>

    {{-- Split Section 1 --}}
    <div class="common-container">
        <section class="split-section" data-aos="fade-up">
            <div class="split-wrapper">
                <div class="split-image">
                    <span class="gold-strip"></span>
                    <img src="{{ asset('images/DSC00213-scaled.jpg') }}" alt="Luxury Room">
                </div>

                <div class="split-content">
                    <span class="tag">Experience Luxury &amp; Serenity at Dhauladhar Heights Resort</span>

                    <h2 class="title">
                        Best Luxury Resort in Dharamshala<br>
                    </h2>

                    <p class="description">
                        Discover timeless luxury at Dhauladhar Heights Resort, a premier mountain retreat surrounded by the breathtaking Dhauladhar Hills. Renowned for its elegant accommodations, panoramic valley views, exceptional hospitality, and world-class comfort, the resort offers an unforgettable stay experience for couples, families, and luxury travelers seeking the finest resort in Dharamshala and Himachal Pradesh.
                    </p>

                    <div class="stats">
                        <div class="stat-item">
                            <h3 id="counter">74+</h3>
                            <p>Premium Rooms &amp; Suites</p>
                        </div>
                    </div>

                    <a href="{{ route('about') }}" class="hero-btn" style="display:inline-block;">MORE ABOUT</a>
                </div>
            </div>
        </section>
    </div>

    {{-- Resort Amenities --}}
    <div class="Resort-Utilities" data-aos="fade-up">
        <section class="title-section">
            <div class="title-wrapper">
                <span class="line" data-aos="fade-up" data-aos-duration="2000"></span>

                <div class="logo-circle" data-aos="fade-up" data-aos-duration="2000">
                    <img src="{{ asset('images/dhr_logo_icon.png') }}" alt="logo">
                </div>

                <span class="line" data-aos="fade-up" data-aos-duration="2000"></span>
            </div>

            <h2 data-aos="fade-up" data-aos-duration="2000">Premium Amenities at Dhauladhar Heights Resort</h2>
            <p class="utilitesp" data-aos="fade-up" data-aos-duration="2000">
                Enjoy world-class amenities at Dhauladhar Heights Resort including luxury rooms, high-speed Wi-Fi, swimming pool, landscaped gardens, fine dining, event spaces, secure parking, and personalized hospitality — everything you need for a memorable luxury stay in Dharamshala.
            </p>
        </section>

        <section class="amenities-section">
            <div class="amenities-grid">
                <div class="amenity-box">
                    <i class="fa-solid fa-wifi"></i>
                    <h3>Free Wi-Fi</h3>
                    <p>Seamless high-speed internet throughout rooms and public spaces.</p>
                </div>

                <div class="amenity-box">
                    <i class="fa-solid fa-tree"></i>
                    <h3>Garden &amp; Lawn</h3>
                    <p>Peaceful green spaces perfect for relaxation and evening walks.</p>
                </div>

                <div class="amenity-box">
                    <i class="fa-solid fa-person-swimming"></i>
                    <h3>Swimming Pool</h3>
                    <p>Refresh yourself in our scenic pool with mountain views.</p>
                </div>

                <div class="amenity-box">
                    <i class="fa-solid fa-square-parking"></i>
                    <h3>Free Parking</h3>
                    <p>Secure and spacious parking area for all our valued guests.</p>
                </div>
            </div>
        </section>
    </div>

    {{-- Split Section 2 --}}
    <section class="split-section two" data-aos="fade-up" data-aos-duration="3000">
        <div class="split-wrapper">
            <div class="split-image">
                <span class="gold-strip"></span>
                <img src="{{ asset('images/DSC00173-Edit-scaled.jpg') }}" alt="Luxury Room">
            </div>

            <div class="split-content">
                <span class="tag">Luxury Stay in Dharamshala</span>

                <h2 class="title">
                    Dhauladhar Heights Resort – Himalayan Luxury Redefined
                </h2>

                <p class="description">
                    Perfect for family vacations, romantic escapes, destination weddings, and corporate retreats, Dhauladhar Heights Resort offers spacious luxury rooms, fine dining experiences, scenic event venues, and exceptional service in the heart of Himachal Pradesh.
                </p>
                <p class="description">
                    Located close to Dharamshala’s top attractions, Dhauladhar Heights Resort combines scenic beauty with convenience, making it an ideal choice for couples, families, and leisure travelers seeking a refined stay in the Himalayas.
                </p>

                <div class="stats">
                    <div class="stat-item"></div>
                    <div class="stat-item"></div>
                </div>
            </div>
        </div>
    </section>

    {{-- Facilities Section --}}
    <div class="facilitytitle" data-aos="zoom-out-right">
        <div>
            <span class="tag">facilities</span>
            <h2>Enjoy Complete &amp; Best Quality facilities</h2>
        </div>
    </div>

    <div class="facility-card" data-aos="fade-right" data-aos-offset="300" data-aos-easing="ease-in-sine">
        <div class="facility-image">
            <img src="{{ asset('images/DSC00681-HDR-Edit-scaled.jpg') }}" alt="Luxury Multi-Cuisine Dining Experience">
        </div>
        <div class="facility-content">
            <span class="facility-number">01</span>
            <h4 class="tag">Dining</h4>
            <h2 class="facility-title">Luxury Multi-Cuisine Dining Experience</h2>
            <p class="facility-desc">
                Enjoy a delightful dining experience at our in-house restaurant, serving carefully curated local and multi-cuisine dishes. Fresh ingredients, hygienic preparation, and warm hospitality define every meal.
            </p>
        </div>
    </div>

    <div class="facility-card rowreverse" data-aos="fade-left" data-aos-offset="300" data-aos-easing="ease-in-sine">
        <div class="facility-image">
            <img src="{{ asset('images/DJI_0175-scaled.jpg') }}" alt="Infinity Style Swimming Pool">
        </div>
        <div class="facility-content">
            <span class="facility-number">02</span>
            <h4 class="tag">Wellness</h4>
            <h2 class="facility-title">Infinity Style Swimming Pool with Mountain Views</h2>
            <p class="facility-desc">
                Relax and refresh in our beautifully designed swimming pool, offering a peaceful atmosphere with scenic surroundings. Perfect for leisure swims, family time, and unwinding after a long day of travel.
            </p>
        </div>
    </div>

    <div class="facility-card" data-aos="fade-left" data-aos-offset="300" data-aos-easing="ease-in-sine">
        <div class="facility-image">
            <img src="{{ asset('images/deluxemain1.jpg') }}" alt="Luxury Hospitality & Personalized Guest Services">
        </div>
        <div class="facility-content">
            <span class="facility-number">03</span>
            <h4 class="tag">Experience</h4>
            <h2 class="facility-title">Luxury Hospitality &amp; Personalized Guest Services</h2>
            <p class="facility-desc">
                Experience thoughtful hospitality with premium services focused on relaxation and convenience. From serene surroundings to personalized care, every detail is designed to enhance your stay.
            </p>
        </div>
    </div>

    <div class="facility-card rowreverse" data-aos="fade-left" data-aos-offset="300" data-aos-easing="ease-in-sine">
        <div class="facility-image">
            <img src="{{ asset('images/Kidszone.png') }}" alt="Kids Zone at Dhauladhar Heights Resort Dharamshala">
        </div>
        <div class="facility-content">
            <span class="facility-number">04</span>
            <h4 class="tag">Family Entertainment</h4>
            <h2 class="facility-title">Fun-Filled Kids Zone</h2>
            <p class="facility-desc">
                Enjoy a family-friendly vacation at Dhauladhar Heights Resort with our dedicated Kids Zone designed for fun, creativity, and entertainment. A safe and engaging play area where children can enjoy memorable moments while parents relax amidst the peaceful beauty of Dharamshala.
            </p>
        </div>
    </div>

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
            @forelse($latestBlogs as $blog)
                <article class="blog-card" data-aos="fade-up">
                    <div class="img-container">
                        <a href="{{ $blog->url }}" aria-label="Read {{ $blog->title }}">
                            <img src="{{ $blog->image_url }}"
                                 alt="{{ $blog->title }}"
                                 loading="lazy"
                                 onerror="this.onerror=null; this.src='{{ asset('images/DSC09631-scaled.jpg') }}';">
                        </a>
                    </div>
                    <div class="card-content">
                        <span class="category">{{ $blog->category ?: 'General' }}</span>
                        <h3 class="post-title">
                            <a href="{{ $blog->url }}">{{ $blog->title }}</a>
                        </h3>
                        <div class="post-meta">
                            <span class="date"><i class="fa-regular fa-calendar"></i> {{ ($blog->published_at ?: $blog->created_at)?->format('F d, Y') }}</span>
                        </div>
                    </div>
                </article>
            @empty
                <article class="blog-card" data-aos="fade-up">
                    <div class="img-container">
                        <a href="{{ route('blog.index') }}">
                            <img src="{{ asset('images/DSC09810.jpg') }}" alt="Dharamshala Travel Guide">
                        </a>
                    </div>
                    <div class="card-content">
                        <span class="category">TRAVEL GUIDE</span>
                        <h3 class="post-title">
                            <a href="{{ route('blog.index') }}">Top 10 Hidden Gems to Visit in Dharamshala in 2026</a>
                        </h3>
                        <div class="post-meta">
                            <span class="date"><i class="fa-regular fa-calendar"></i> April 21, 2026</span>
                        </div>
                    </div>
                </article>

                <article class="blog-card" data-aos="fade-up" data-aos-delay="100">
                    <div class="img-container">
                        <a href="{{ route('blog.index') }}">
                            <img src="{{ asset('images/DSC00496-HDR-Enhanced-NR-Edit.jpg') }}" alt="Tea Garden Luxury Stay">
                        </a>
                    </div>
                    <div class="card-content">
                        <span class="category">EXPERIENCES</span>
                        <h3 class="post-title">
                            <a href="{{ route('blog.index') }}">Why Staying Amidst Tea Gardens is the Ultimate Mountain Retreat</a>
                        </h3>
                        <div class="post-meta">
                            <span class="date"><i class="fa-regular fa-calendar"></i> May 12, 2026</span>
                        </div>
                    </div>
                </article>

                <article class="blog-card" data-aos="fade-up" data-aos-delay="200">
                    <div class="img-container">
                        <a href="{{ route('blog.index') }}">
                            <img src="{{ asset('images/hs.jpg') }}" alt="Destination Wedding in Kangra">
                        </a>
                    </div>
                    <div class="card-content">
                        <span class="category">WEDDINGS</span>
                        <h3 class="post-title">
                            <a href="{{ route('blog.index') }}">Planning a Dream Himalayan Destination Wedding at Dhauladhar</a>
                        </h3>
                        <div class="post-meta">
                            <span class="date"><i class="fa-regular fa-calendar"></i> June 08, 2026</span>
                        </div>
                    </div>
                </article>
            @endforelse
        </div>

        <div class="view-all-btn" data-aos="fade-up">
            <a href="{{ route('blog.index') }}" class="theme-btn">View All Blogs <i class="fas fa-arrow-right"></i></a>
        </div>
    </section>

    {{-- FAQ Section --}}
    @php
        $homeFaqs = [
            ['question' => 'Where is Dharamshala Heights & Resort located?', 'answer' => 'Dharamshala Heights & Resort is located in Dharamshala, Himachal Pradesh, surrounded by scenic mountain views.'],
            ['question' => 'Is the resort near McLeod Ganj?', 'answer' => 'Yes, the resort is conveniently located near McLeod Ganj and major tourist attractions.'],
            ['question' => 'Is Dharamshala Heights & Resort family friendly?', 'answer' => 'Yes, the resort is suitable for families, couples, and group stays.'],
        ];
    @endphp
    <section class="faq-section">
        <h2>Frequently Asked Questions</h2>
        @foreach($homeFaqs as $faq)
        <div class="faq-item">
            <button type="button" class="faq-question">{{ $faq['question'] }}<span>+</span></button>
            <div class="faq-answer">
                <p>{{ $faq['answer'] }}</p>
            </div>
        </div>
        @endforeach
    </section>
    @push('schema')
    <script type="application/ld+json">{!! json_encode(\App\Support\SeoHelper::faqSchema($homeFaqs), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @endpush
@endsection
