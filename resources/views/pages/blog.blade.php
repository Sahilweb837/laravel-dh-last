@extends('layouts.app')

@php
    $heroTitle = 'Our Blog';
    if (!empty($activeCategory)) {
        $heroTitle = 'Category: ' . ucwords(str_replace('-', ' ', $activeCategory));
    } elseif (!empty($author)) {
        $heroTitle = 'Author: ' . ucwords(str_replace('-', ' ', $author));
    } elseif (!empty($search)) {
        $heroTitle = 'Search: ' . $search;
    }
@endphp

@section('title', $heroTitle . ' | Dhauladhar Heights Resort Dharamshala')
@section('meta_description', 'Stories, travel guides, destination wedding tips & Himalayan experiences from Dhauladhar Heights Resort in Dharamshala.')

@section('content')
{{-- Hero Section --}}
<div class="common-hero blog">
    <h1 data-aos="fade-down">{{ $heroTitle }}</h1>
    <div class="hero-links" data-aos="fade-up">
        <a href="{{ route('home') }}">Home</a>
        <a href="{{ route('blog.index') }}">/ Blog</a>
        @if(!empty($activeCategory))
            <a href="#">/ Category</a>
        @elseif(!empty($author))
            <a href="#">/ Author</a>
        @elseif(!empty($search))
            <a href="#">/ Search</a>
        @endif
    </div>
</div>

{{-- BLOG HEADER --}}
<div class="blog-header" data-aos="fade-up">
    <span class="sub-title">DHAULADHAR HEIGHTS RESORT BLOG</span>
    <h2 class="main-title">
        @if(!empty($activeCategory))
            Category: {{ ucwords(str_replace('-', ' ', $activeCategory)) }}
        @elseif(!empty($search))
            Search: {{ $search }}
        @else
            Stories, Travel Guides &amp; Himalayan Experiences
        @endif
    </h2>
</div>

<section class="blog-cards">
    <div class="blog-wrapper">
        {{-- MAIN BLOG GRID --}}
        <div>
            @if($blogs->isEmpty())
                <div class="no-posts" style="text-align: center; padding: 60px 20px; background: white; border-radius: 14px; box-shadow: 0 10px 30px rgba(29,40,92,0.06);">
                    <i class="fas fa-blog" style="font-size: 54px; color: var(--secondary-color, #5DC5E3); margin-bottom: 20px; display:block;"></i>
                    <h3 style="font-family:'Cormorant Garamond',serif; font-size:26px; color:var(--primary-color, #1D285C); margin-bottom:10px;">No blog posts found</h3>
                    <p style="color:#718096; margin-bottom:20px;">Check back soon or try another category or search keyword!</p>
                    <a href="{{ route('blog.index') }}" style="display: inline-block; padding: 10px 24px; background: var(--primary-color, #1D285C); color: white; border-radius: 6px; text-decoration: none; font-weight:600; font-size:14px;">View All Posts</a>
                </div>
            @else
                <div class="blog-grid" id="mainBlogGrid">
                    @foreach($blogs as $blog)
                        @php
                            $catName = $blog->category ?: 'General';
                            $catSlug = \Illuminate\Support\Str::slug($catName);
                            $formattedDate = ($blog->published_at ?: $blog->created_at)?->format('F d, Y') ?? now()->format('F d, Y');
                        @endphp
                        <article class="blog-card" data-aos="fade-up" data-title="{{ strtolower($blog->title) }}" data-category="{{ strtolower($catName) }}">
                            <div class="img-container">
                                <a href="{{ $blog->url }}" aria-label="Read {{ $blog->title }}">
                                    <img src="{{ $blog->image_url }}"
                                         alt="{{ $blog->title }}"
                                         loading="lazy"
                                         onerror="this.onerror=null; this.src='{{ asset('images/DSC09631-scaled.jpg') }}';">
                                </a>
                            </div>

                            <div class="card-content">
                                <span class="category"><a href="{{ route('blog.category', $catSlug) }}">{{ $catName }}</a></span>

                                <h3 class="post-title">
                                    <a href="{{ $blog->url }}">{{ $blog->title }}</a>
                                </h3>

                                <div class="blog-excerpt">
                                    {{ $blog->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($blog->content), 130) }}
                                </div>

                                <div class="post-meta">
                                    <span class="date"><i class="fa-regular fa-calendar"></i> {{ $formattedDate }}</span>
                                    <a href="{{ $blog->url }}" class="read-more-btn">Read Story <i class="fa-solid fa-arrow-right"></i></a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                <div id="noMatchMessage" style="display:none; text-align:center; padding:50px 20px; background:white; border-radius:14px; box-shadow:0 10px 30px rgba(29,40,92,0.06); color:#777;">
                    <i class="fas fa-search" style="font-size:32px; margin-bottom:12px; color:var(--secondary-color, #5DC5E3); display:block;"></i>
                    <h4 style="font-family:'Cormorant Garamond',serif; font-size:24px; color:var(--primary-color, #1D285C); margin-bottom:8px;">No matching blog articles found</h4>
                    <p style="font-size:14px; color:#718096;">Try searching for another keyword or browse our room and wedding guides.</p>
                </div>

                {{-- Pagination --}}
                @if($blogs->hasPages())
                    <div class="pagination">
                        @if(!$blogs->onFirstPage())
                            <a href="{{ $blogs->previousPageUrl() }}"><i class="fas fa-chevron-left"></i> Previous</a>
                        @endif

                        @foreach($blogs->getUrlRange(1, $blogs->lastPage()) as $p => $url)
                            <a href="{{ $url }}" class="{{ $p == $blogs->currentPage() ? 'active' : '' }}">{{ $p }}</a>
                        @endforeach

                        @if($blogs->hasMorePages())
                            <a href="{{ $blogs->nextPageUrl() }}">Next <i class="fas fa-chevron-right"></i></a>
                        @endif
                    </div>
                @endif
            @endif
        </div>

        {{-- SIDEBAR --}}
        <aside class="sidebar">
            {{-- SEARCH WIDGET --}}
            <div class="widget search-box">
                <h2>Search</h2>
                <form action="{{ route('blog.index') }}" method="GET" style="position: relative; width: 100%;">
                    <input type="text" name="search" id="blogSearchInput" placeholder="Search blog topics..." value="{{ $search }}" onkeyup="filterBlogCards(this.value)">
                    <button type="submit" style="position: absolute; right: 14px; top: 50%; transform: translateY(-50%); background: none; border: none; cursor: pointer; color: var(--secondary-color, #5DC5E3); font-size: 15px;"><i class="fa fa-search"></i></button>
                </form>
            </div>

            {{-- RECENT POSTS WIDGET --}}
            <div class="widget">
                <h2>Recent Posts</h2>
                @if($popularBlogs->isNotEmpty())
                    <ul class="recent-posts">
                        @foreach($popularBlogs as $popular)
                            <li class="recent-post-item">
                                <a href="{{ $popular->url }}" class="recent-post-link">
                                    <img src="{{ $popular->image_url }}"
                                         alt="{{ $popular->title }}"
                                         loading="lazy"
                                         onerror="this.onerror=null; this.src='{{ asset('images/DSC09631-scaled.jpg') }}';">
                                    <div class="recent-post-info">
                                        <span class="recent-post-title">{{ $popular->title }}</span>
                                        <span class="recent-post-date"><i class="fa-regular fa-calendar"></i> {{ ($popular->published_at ?: $popular->created_at)?->format('M d, Y') }}</span>
                                    </div>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p style="color:#718096; font-size:14px;">No posts available yet.</p>
                @endif
            </div>

            {{-- ROOM CATEGORIES WIDGET --}}
            <div class="widget">
                <h2><i class="fa-solid fa-bed" style="color:var(--secondary-color, #5DC5E3); margin-right:6px;"></i> Room Categories</h2>
                <div class="room-category-list">
                    <a href="{{ route('rooms.show', 'executive-room') }}" class="room-category-item">
                        <div class="room-cat-info">
                            <span class="room-name">Executive Room</span>
                            <span class="room-sub">Modern Comforts &amp; Mountain View</span>
                        </div>
                        <span class="room-count">24 Rooms</span>
                    </a>
                    <a href="{{ route('rooms.show', 'executive-suite') }}" class="room-category-item">
                        <div class="room-cat-info">
                            <span class="room-name">Executive Suite</span>
                            <span class="room-sub">Spacious Living &amp; Private Balcony</span>
                        </div>
                        <span class="room-count">40 Suites</span>
                    </a>
                    <a href="{{ route('rooms.show', 'presidential-suite') }}" class="room-category-item">
                        <div class="room-cat-info">
                            <span class="room-name">Presidential Suite</span>
                            <span class="room-sub">Penthouse Luxury &amp; Panoramic Vista</span>
                        </div>
                        <span class="room-count">02 Suites</span>
                    </a>
                    <a href="{{ route('rooms.show', 'twin-bed') }}" class="room-category-item">
                        <div class="room-cat-info">
                            <span class="room-name">Twin Bedded Room</span>
                            <span class="room-sub">Shared Stay &amp; Premium Amenities</span>
                        </div>
                        <span class="room-count">04 Rooms</span>
                    </a>
                    <a href="{{ route('rooms.show', 'deluxe-room') }}" class="room-category-item">
                        <div class="room-cat-info">
                            <span class="room-name">Deluxe Room</span>
                            <span class="room-sub">Cozy Retreat &amp; Elegant Interior</span>
                        </div>
                        <span class="room-count">03 Rooms</span>
                    </a>
                </div>
            </div>

            {{-- PLAN YOUR EVENT / STAY WIDGET --}}
            <div class="widget blog-contact-widget">
                <h2>Plan Your Event / Stay</h2>
                <p>Planning a holiday, corporate retreat, or dream destination wedding in Dharamshala?</p>
                <div class="contact-widget-buttons">
                    <a href="tel:{{ preg_replace('/[^0-9+]/', '', config('resort.phone_secondary')) }}" class="widget-btn call-btn"><i class="fa-solid fa-phone"></i> Call {{ config('resort.phone_secondary') }}</a>
                    <a href="https://wa.me/{{ config('resort.whatsapp') }}?text=Hello%20Dhauladhar%20Heights%20Resort,%20I%20would%20like%20to%20know%20more%20about%20room%20and%20wedding%20booking." target="_blank" rel="noopener" class="widget-btn whatsapp-btn"><i class="fa-brands fa-whatsapp"></i> WhatsApp Enquiry</a>
                </div>
            </div>
        </aside>
    </div>
</section>
@endsection

@push('scripts')
<script>
    function filterBlogCards(query) {
        var q = query.toLowerCase().trim();
        var cards = document.querySelectorAll('#mainBlogGrid .blog-card');
        var visibleCount = 0;
        cards.forEach(function(card) {
            var title = card.getAttribute('data-title') || '';
            var cat = card.getAttribute('data-category') || '';
            if (title.indexOf(q) > -1 || cat.indexOf(q) > -1) {
                card.style.display = '';
                visibleCount++;
            } else {
                card.style.display = 'none';
            }
        });
        var msg = document.getElementById('noMatchMessage');
        if (msg) {
            msg.style.display = visibleCount === 0 ? 'block' : 'none';
        }
    }
</script>
@endpush
