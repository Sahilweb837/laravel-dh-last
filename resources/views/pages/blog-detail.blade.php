@extends('layouts.app')

@section('title', $blog->meta_title ?: ($blog->title . ' | Dhauladhar Heights Resort'))
@section('meta_description', $blog->meta_description ?: \Illuminate\Support\Str::limit(strip_tags($blog->excerpt ?: $blog->content), 160))
@section('meta_keywords', $blog->meta_keywords ?: ($blog->category . ', Dharamshala resort, Dhauladhar Heights Resort'))
@section('canonical', $blog->canonical_url ?: $blog->url)
@section('og_type', 'article')
@section('og_image', $blog->image_url)

@php
    $faqSchemaItems = [];
    if ($blog->content_format === 'sections' && is_array($blog->sections)) {
        foreach ($blog->sections as $sec) {
            if (($sec['type'] ?? '') === 'faq' && !empty($sec['items']) && is_array($sec['items'])) {
                foreach ($sec['items'] as $item) {
                    if (!empty($item['question']) && !empty($item['answer'])) {
                        $faqSchemaItems[] = $item;
                    }
                }
            }
        }
    }
    $authorName = $blog->author ?: 'Dhauladhar Heights Resort';
    $authorInitials = collect(explode(' ', trim($authorName)))->filter()->take(2)->map(fn($w) => strtoupper(substr($w, 0, 1)))->implode('') ?: 'DH';
    $shareUrl = urlencode($blog->url);
    $shareTitle = urlencode($blog->title);
@endphp

@push('schema')
<script type="application/ld+json">{!! json_encode(\App\Support\SeoHelper::blogSchema($blog), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
<script type="application/ld+json">{!! json_encode(\App\Support\SeoHelper::breadcrumbSchema(['Home' => route('home'), 'Blog' => route('blog.index'), $blog->category => route('blog.category', $blog->category_slug), $blog->title => $blog->url]), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@if(!empty($faqSchemaItems))
<script type="application/ld+json">{!! json_encode(\App\Support\SeoHelper::faqSchema($faqSchemaItems), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endif
@endpush

@push('styles')
<style>
    .editorial-blog-page {
        background: #ffffff;
        padding-top: 120px;
        color: #1e293b;
        font-family: 'Montserrat', 'Lato', sans-serif;
    }
    .ed-wrap {
        max-width: 1180px;
        margin: 0 auto;
        padding: 0 24px;
    }
    .ed-breadcrumb {
        font-size: 13px;
        color: #64748b;
        margin-bottom: 26px;
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        align-items: center;
    }
    .ed-breadcrumb a {
        color: #64748b;
        text-decoration: none;
    }
    .ed-breadcrumb a:hover {
        color: #1D285C;
    }
    .ed-hero-head {
        max-width: 780px;
        margin-bottom: 28px;
    }
    .ed-category-label {
        display: inline-block;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        color: #1D285C;
        margin-bottom: 12px;
        text-decoration: none;
    }
    .ed-title {
        font-family: 'Cormorant Garamond', Georgia, serif;
        font-size: clamp(32px, 4.4vw, 52px);
        line-height: 1.12;
        font-weight: 700;
        color: #0B162C;
        margin: 0 0 16px;
    }
    .ed-excerpt {
        font-size: 17px;
        line-height: 1.65;
        color: #475569;
        margin: 0 0 22px;
    }
    .ed-author-row {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .ed-author-avatar {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        background: #1D285C;
        color: #5DC5E3;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        font-weight: 700;
        flex-shrink: 0;
    }
    .ed-author-meta strong {
        display: block;
        font-size: 14px;
        color: #0B162C;
    }
    .ed-author-meta span {
        font-size: 12.5px;
        color: #64748b;
    }
    .ed-featured-image {
        margin: 0 0 42px;
        border-radius: 14px;
        overflow: hidden;
        box-shadow: 0 14px 38px rgba(29, 40, 92, 0.08);
        max-height: 520px;
    }
    .ed-featured-image img {
        width: 100%;
        height: 100%;
        max-height: 520px;
        object-fit: cover;
        display: block;
    }
    .ed-layout {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 340px;
        gap: 48px;
        align-items: start;
        padding-bottom: 64px;
    }
    .ed-share-bar {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
        padding-bottom: 22px;
        margin-bottom: 28px;
        border-bottom: 1px solid #e2e8f0;
    }
    .ed-share-bar.bottom {
        border-bottom: none;
        border-top: 1px solid #e2e8f0;
        padding-top: 24px;
        margin-top: 40px;
        padding-bottom: 10px;
    }
    .ed-share-label {
        font-size: 12.5px;
        font-weight: 700;
        color: #0B162C;
        margin-right: 4px;
    }
    .ed-share-btn {
        width: 34px;
        height: 34px;
        border-radius: 6px;
        border: 1px solid #cbd5e1;
        background: #fff;
        color: #1D285C;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        text-decoration: none;
        cursor: pointer;
        transition: all .2s ease;
    }
    .ed-share-btn:hover {
        background: #1D285C;
        border-color: #1D285C;
        color: #fff;
    }
    .ed-article {
        font-size: 16px;
        line-height: 1.85;
        color: #334155;
    }
    .ed-article h2 {
        font-family: 'Cormorant Garamond', Georgia, serif;
        font-size: 30px;
        line-height: 1.25;
        color: #0B162C;
        margin: 34px 0 12px;
        font-weight: 700;
    }
    .ed-article h3 {
        font-size: 20px;
        color: #0B162C;
        margin: 26px 0 10px;
        font-weight: 700;
    }
    .ed-article p {
        margin: 0 0 16px;
        font-size: 15.5px;
        line-height: 1.85;
    }
    .ed-faq-box {
        margin: 38px 0;
        padding: 28px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
    }
    .ed-faq-box h3 {
        margin: 0 0 18px;
        font-family: 'Cormorant Garamond', Georgia, serif;
        font-size: 28px;
        color: #1D285C;
    }
    .ed-faq-item {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        margin-bottom: 12px;
        overflow: hidden;
    }
    .ed-faq-item:last-child {
        margin-bottom: 0;
    }
    .ed-faq-q {
        width: 100%;
        background: none;
        border: none;
        text-align: left;
        padding: 16px 18px;
        font-size: 15px;
        font-weight: 600;
        color: #0B162C;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        cursor: pointer;
        font-family: inherit;
    }
    .ed-faq-q i {
        color: #5DC5E3;
        transition: transform .25s ease;
    }
    .ed-faq-item.open .ed-faq-q i {
        transform: rotate(45deg);
    }
    .ed-faq-a {
        display: none;
        padding: 0 18px 16px;
        font-size: 14.5px;
        line-height: 1.75;
        color: #475569;
    }
    .ed-faq-item.open .ed-faq-a {
        display: block;
    }
    /* Sticky Right Sidebar Card */
    .ed-sidebar {
        position: sticky;
        top: 112px;
    }
    .ed-sticky-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 26px 24px;
        box-shadow: 0 16px 40px rgba(29, 40, 92, 0.08);
    }
    .ed-sticky-card h3 {
        font-family: 'Cormorant Garamond', Georgia, serif;
        font-size: 26px;
        color: #0B162C;
        margin: 0 0 6px;
        line-height: 1.2;
    }
    .ed-sticky-card .ed-card-sub {
        font-size: 13px;
        color: #64748b;
        margin: 0 0 18px;
        line-height: 1.5;
    }
    .ed-sticky-card label {
        display: block;
        font-size: 12px;
        font-weight: 600;
        color: #1D285C;
        margin-bottom: 5px;
    }
    .ed-sticky-card input,
    .ed-sticky-card textarea {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid #cbd5e1;
        border-radius: 7px;
        font-size: 13.5px;
        margin-bottom: 12px;
        font-family: inherit;
        box-sizing: border-box;
    }
    .ed-sticky-card input:focus,
    .ed-sticky-card textarea:focus {
        outline: none;
        border-color: #5DC5E3;
    }
    .ed-sticky-submit {
        width: 100%;
        padding: 12px 16px;
        border: none;
        border-radius: 7px;
        background: #1D285C;
        color: #fff;
        font-size: 13.5px;
        font-weight: 700;
        letter-spacing: 0.4px;
        cursor: pointer;
        transition: all .25s ease;
    }
    .ed-sticky-submit:hover {
        background: #5DC5E3;
        color: #0B162C;
    }
    .ed-sticky-note {
        font-size: 11.5px;
        color: #64748b;
        margin-top: 10px;
        line-height: 1.5;
        text-align: center;
    }
    .ed-quick-links {
        margin-top: 16px;
        padding-top: 14px;
        border-top: 1px solid #e2e8f0;
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 8px;
    }
    .ed-quick-links a {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 9px 10px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
    }
    .ed-ql-call { background: #f1f5f9; color: #1D285C; }
    .ed-ql-wa { background: #25d366; color: #fff; }
    /* Keep Reading Section */
    .ed-related {
        background: #f8fafc;
        border-top: 1px solid #e2e8f0;
        padding: 64px 0;
    }
    .ed-related h2 {
        font-family: 'Cormorant Garamond', Georgia, serif;
        font-size: 36px;
        color: #0B162C;
        margin: 0 0 28px;
    }
    .ed-related-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 24px;
    }
    .ed-rel-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        overflow: hidden;
        transition: transform .25s ease, box-shadow .25s ease;
    }
    .ed-rel-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 30px rgba(29, 40, 92, 0.08);
    }
    .ed-rel-card img {
        width: 100%;
        height: 185px;
        object-fit: cover;
        display: block;
    }
    .ed-rel-body {
        padding: 18px;
    }
    .ed-rel-cat {
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: #5DC5E3;
    }
    .ed-rel-body h3 {
        font-size: 16.5px;
        line-height: 1.35;
        margin: 6px 0 10px;
        color: #0B162C;
    }
    .ed-rel-body h3 a {
        color: inherit;
        text-decoration: none;
    }
    .ed-rel-meta {
        font-size: 12px;
        color: #64748b;
    }
    @media (max-width: 960px) {
        .ed-layout { grid-template-columns: 1fr; gap: 36px; }
        .ed-sidebar { position: static; }
        .ed-related-grid { grid-template-columns: 1fr; }
    }
    @media (max-width: 600px) {
        .editorial-blog-page { padding-top: 100px; }
    }
</style>
@endpush

@section('content')
<div class="editorial-blog-page">
    <div class="ed-wrap">
        {{-- Breadcrumb --}}
        <nav class="ed-breadcrumb" aria-label="Breadcrumb">
            <a href="{{ route('home') }}">Home</a>
            <span>/</span>
            <a href="{{ route('blog.index') }}">Blog</a>
            <span>/</span>
            <a href="{{ route('blog.category', $blog->category_slug) }}">{{ $blog->category }}</a>
        </nav>

        {{-- Article Hero Header --}}
        <div class="ed-hero-head">
            <a href="{{ route('blog.category', $blog->category_slug) }}" class="ed-category-label">{{ $blog->category }}</a>
            <h1 class="ed-title">{{ $blog->title }}</h1>
            @if($blog->excerpt)
                <p class="ed-excerpt">{{ $blog->excerpt }}</p>
            @endif
            <div class="ed-author-row">
                <div class="ed-author-avatar">{{ $authorInitials }}</div>
                <div class="ed-author-meta">
                    <strong>{{ $authorName }}</strong>
                    <span>{{ ($blog->published_at ?: $blog->created_at)?->format('d F Y') }} &nbsp;·&nbsp; {{ $blog->reading_time }} min read &nbsp;·&nbsp; {{ number_format($blog->views) }} views</span>
                </div>
            </div>
        </div>

        {{-- Featured Wide Image --}}
        <figure class="ed-featured-image">
            <img src="{{ $blog->image_url }}" alt="{{ $blog->title }}">
        </figure>

        {{-- 2-Column Editorial Layout (Left: Article | Right: Sticky Inquiry Card) --}}
        <div class="ed-layout">
            <main class="ed-article">
                {{-- Top Share Bar --}}
                <div class="ed-share-bar">
                    <span class="ed-share-label">Share this article</span>
                    <a class="ed-share-btn" href="https://wa.me/?text={{ $shareTitle }}%20{{ $shareUrl }}" target="_blank" rel="noopener" title="Share on WhatsApp"><i class="fa-brands fa-whatsapp"></i></a>
                    <a class="ed-share-btn" href="https://www.facebook.com/sharer/sharer.php?u={{ $shareUrl }}" target="_blank" rel="noopener" title="Share on Facebook"><i class="fa-brands fa-facebook-f"></i></a>
                    <a class="ed-share-btn" href="https://twitter.com/intent/tweet?text={{ $shareTitle }}&url={{ $shareUrl }}" target="_blank" rel="noopener" title="Share on X"><i class="fa-brands fa-x-twitter"></i></a>
                    <a class="ed-share-btn" href="https://www.linkedin.com/sharing/share-offsite/?url={{ $shareUrl }}" target="_blank" rel="noopener" title="Share on LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
                    <button type="button" class="ed-share-btn" onclick="copyArticleLink(this)" title="Copy link"><i class="fa-solid fa-link"></i></button>
                </div>

                {{-- Article Body (Supports Dynamic Builder Sections + Classic HTML) --}}
                @if($blog->content_format === 'sections' && !empty($blog->sections))
                    @foreach($blog->sections as $section)
                        @php $type = $section['type'] ?? 'text'; @endphp

                        @if($type === 'text')
                            <section>
                                @if(!empty($section['heading']))
                                    <h2>{{ $section['heading'] }}</h2>
                                @endif
                                <div style="white-space:pre-line;">{{ $section['content'] ?? '' }}</div>
                            </section>

                        @elseif($type === 'image')
                            <figure style="margin:28px 0;">
                                <img src="{{ \Illuminate\Support\Str::startsWith($section['image_url'] ?? '', ['http://','https://']) ? $section['image_url'] : asset(ltrim($section['image_url'] ?? 'images/DSC09631-scaled.jpg', '/')) }}"
                                     alt="{{ $section['caption'] ?? $blog->title }}"
                                     style="width:100%; border-radius:12px; display:block;">
                                @if(!empty($section['caption']))
                                    <figcaption style="text-align:center; font-size:13px; color:#64748b; margin-top:8px; font-style:italic;">{{ $section['caption'] }}</figcaption>
                                @endif
                            </figure>

                        @elseif($type === 'gallery_2col')
                            <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(240px,1fr)); gap:18px; margin:28px 0;">
                                @foreach([1, 2] as $n)
                                    @if(!empty($section["image_{$n}"]))
                                    <figure style="margin:0;">
                                        <img src="{{ \Illuminate\Support\Str::startsWith($section["image_{$n}"], ['http://','https://']) ? $section["image_{$n}"] : asset(ltrim($section["image_{$n}"], '/')) }}"
                                             alt="{{ $section["caption_{$n}"] ?? $blog->title }}"
                                             style="width:100%; height:240px; object-fit:cover; border-radius:10px; display:block;">
                                        @if(!empty($section["caption_{$n}"]))
                                            <figcaption style="font-size:12.5px; color:#64748b; margin-top:6px;">{{ $section["caption_{$n}"] }}</figcaption>
                                        @endif
                                    </figure>
                                    @endif
                                @endforeach
                            </div>

                        @elseif($type === 'quote')
                            <blockquote style="margin:30px 0; padding:22px 26px; background:#f8fafc; border-left:4px solid #5DC5E3; border-radius:0 10px 10px 0; font-family:'Cormorant Garamond',serif; font-size:23px; color:#0B162C; font-style:italic;">
                                “{{ $section['quote'] ?? '' }}”
                                @if(!empty($section['author']))
                                    <footer style="margin-top:8px; font-family:'Montserrat',sans-serif; font-size:12.5px; font-style:normal; color:#64748b; font-weight:600;">— {{ $section['author'] }}</footer>
                                @endif
                            </blockquote>

                        @elseif($type === 'features')
                            <div style="margin:30px 0; padding:24px; background:#f8fafc; border-radius:12px; border:1px solid #e2e8f0;">
                                @if(!empty($section['heading']))
                                    <h3 style="margin-top:0; color:#1D285C;">{{ $section['heading'] }}</h3>
                                @endif
                                <ul style="list-style:none; padding:0; margin:0; display:grid; gap:10px;">
                                    @foreach(($section['items'] ?? []) as $item)
                                        @if(trim((string) $item) !== '')
                                            <li style="display:flex; gap:10px; align-items:flex-start; font-size:15px;">
                                                <i class="fa-solid fa-circle-check" style="color:#5DC5E3; margin-top:5px;"></i>
                                                <span>{{ $item }}</span>
                                            </li>
                                        @endif
                                    @endforeach
                                </ul>
                            </div>

                        @elseif($type === 'faq' && !empty($section['items']))
                            <div class="ed-faq-box">
                                <h3>{{ $section['heading'] ?? 'Frequently Asked Questions' }}</h3>
                                @foreach($section['items'] as $faqIdx => $faq)
                                    @if(!empty($faq['question']) || !empty($faq['answer']))
                                    <div class="ed-faq-item {{ $faqIdx === 0 ? 'open' : '' }}">
                                        <button type="button" class="ed-faq-q" onclick="this.closest('.ed-faq-item').classList.toggle('open')">
                                            <span>{{ $faq['question'] ?? '' }}</span>
                                            <i class="fa-solid fa-plus"></i>
                                        </button>
                                        <div class="ed-faq-a">{{ $faq['answer'] ?? '' }}</div>
                                    </div>
                                    @endif
                                @endforeach
                            </div>

                        @elseif($type === 'cta')
                            <div style="margin:36px 0; padding:28px; background:#1D285C; color:#fff; border-radius:12px; text-align:center; border-bottom:4px solid #5DC5E3;">
                                <h3 style="font-family:'Cormorant Garamond',serif; font-size:28px; margin:0 0 8px; color:#fff;">{{ $section['heading'] ?? 'Plan Your Stay in Dharamshala' }}</h3>
                                <p style="color:#e2e8f0; margin:0 0 18px; font-size:14.5px;">{{ $section['body'] ?? 'Contact our hospitality desk for exclusive direct-booking packages.' }}</p>
                                <div style="display:flex; gap:12px; justify-content:center; flex-wrap:wrap;">
                                    <a href="tel:{{ $section['phone'] ?? config('resort.phone_primary') }}" style="background:#5DC5E3; color:#0B162C; padding:11px 22px; border-radius:6px; text-decoration:none; font-weight:700; font-size:13.5px;"><i class="fa-solid fa-phone"></i> Call Now</a>
                                    <a href="https://wa.me/{{ $section['whatsapp'] ?? config('resort.whatsapp') }}" target="_blank" rel="noopener" style="background:#25d366; color:#fff; padding:11px 22px; border-radius:6px; text-decoration:none; font-weight:700; font-size:13.5px;"><i class="fa-brands fa-whatsapp"></i> WhatsApp Us</a>
                                </div>
                            </div>
                        @endif
                    @endforeach
                @else
                    <div>{!! $blog->content !!}</div>
                @endif

                {{-- Bottom Share Bar --}}
                <div class="ed-share-bar bottom">
                    <span class="ed-share-label">Found this useful? Share it</span>
                    <a class="ed-share-btn" href="https://wa.me/?text={{ $shareTitle }}%20{{ $shareUrl }}" target="_blank" rel="noopener"><i class="fa-brands fa-whatsapp"></i></a>
                    <a class="ed-share-btn" href="https://www.facebook.com/sharer/sharer.php?u={{ $shareUrl }}" target="_blank" rel="noopener"><i class="fa-brands fa-facebook-f"></i></a>
                    <a class="ed-share-btn" href="https://twitter.com/intent/tweet?text={{ $shareTitle }}&url={{ $shareUrl }}" target="_blank" rel="noopener"><i class="fa-brands fa-x-twitter"></i></a>
                    <a class="ed-share-btn" href="https://www.linkedin.com/sharing/share-offsite/?url={{ $shareUrl }}" target="_blank" rel="noopener"><i class="fa-brands fa-linkedin-in"></i></a>
                    <button type="button" class="ed-share-btn" onclick="copyArticleLink(this)"><i class="fa-solid fa-link"></i></button>
                </div>
                <p style="font-size:12.5px; color:#64748b; margin-top:4px;">
                    Written by <strong>{{ $authorName }}</strong> at Dhauladhar Heights Resort, Dharamshala. Questions about your stay? <a href="{{ route('contact') }}" style="color:#1D285C; font-weight:700; text-decoration:underline;">Ask us</a>.
                </p>
            </main>

            {{-- Right Sticky Inquiry Card --}}
            <aside class="ed-sidebar">
                <div class="ed-sticky-card">
                    <h3>Plan your Dharamshala stay</h3>
                    <p class="ed-card-sub">Direct rates for luxury rooms, family packages &amp; destination weddings.</p>

                    @if(session('success'))
                        <div style="background:#dcfce7; color:#166534; padding:10px 12px; border-radius:7px; font-size:12.5px; margin-bottom:12px;">
                            <i class="fa-solid fa-check-circle"></i> {{ session('success') }}
                        </div>
                    @endif

                    <form action="{{ route('inquiry.submit') }}" method="POST">
                        @csrf
                        <input type="hidden" name="type" value="booking">
                        <input type="hidden" name="subject" value="Blog Inquiry: {{ $blog->title }}">

                        <label for="side_name">Your Name</label>
                        <input id="side_name" type="text" name="name" placeholder="Full name" required>

                        <label for="side_phone">Phone Number</label>
                        <input id="side_phone" type="tel" name="phone" placeholder="+91 98765 43210" required>

                        <label for="side_email">Work / Personal Email</label>
                        <input id="side_email" type="email" name="email" placeholder="you@example.com" required>

                        <label for="side_msg">Travel Dates / Message</label>
                        <textarea id="side_msg" name="message" rows="2" placeholder="Dates, guests, or wedding query..." required></textarea>

                        <button type="submit" class="ed-sticky-submit">Get best direct rate →</button>
                    </form>

                    <p class="ed-sticky-note"><i class="fa-solid fa-lock" style="color:#5DC5E3;"></i> No spam. Our reservation team replies promptly.</p>

                    <div class="ed-quick-links">
                        <a href="tel:{{ preg_replace('/[^0-9+]/', '', config('resort.phone_secondary')) }}" class="ed-ql-call"><i class="fa-solid fa-phone"></i> Call Now</a>
                        <a href="https://wa.me/{{ config('resort.whatsapp') }}?text=Hello%20I%20read%20your%20blog%20and%20want%20to%20inquire%20about%20booking." target="_blank" rel="noopener" class="ed-ql-wa"><i class="fa-brands fa-whatsapp"></i> WhatsApp</a>
                    </div>
                </div>
            </aside>
        </div>
    </div>

    {{-- Keep Reading Related Articles --}}
    @if($relatedBlogs->isNotEmpty())
    <section class="ed-related">
        <div class="ed-wrap">
            <h2>Keep reading</h2>
            <div class="ed-related-grid">
                @foreach($relatedBlogs as $rel)
                <article class="ed-rel-card">
                    <a href="{{ $rel->url }}">
                        <img src="{{ $rel->image_url }}" alt="{{ $rel->title }}" loading="lazy">
                    </a>
                    <div class="ed-rel-body">
                        <span class="ed-rel-cat">{{ $rel->category }}</span>
                        <h3><a href="{{ $rel->url }}">{{ $rel->title }}</a></h3>
                        <div class="ed-rel-meta">{{ $rel->author }} · {{ ($rel->published_at ?: $rel->created_at)?->format('d M Y') }} · {{ $rel->reading_time }} min read</div>
                    </div>
                </article>
                @endforeach
            </div>
        </div>
    </section>
    @endif
</div>
@endsection

@push('scripts')
<script>
function copyArticleLink(btn) {
    navigator.clipboard?.writeText(window.location.href).then(() => {
        const orig = btn.innerHTML;
        btn.innerHTML = '<i class="fa-solid fa-check"></i>';
        setTimeout(() => { btn.innerHTML = orig; }, 1600);
    });
}
</script>
@endpush
