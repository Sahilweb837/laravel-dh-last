@extends('layouts.app')

@section('title', 'Privacy Policy | Dhauladhar Heights Resort Dharamshala')
@section('meta_description', 'Read the privacy policy of Dhauladhar Heights Resort, Dharamshala regarding guest bookings, inquiries, and data protection.')

@section('content')
<div class="common-hero" style="background: linear-gradient(rgba(11,22,44,0.6), rgba(11,22,44,0.72)), url('{{ asset('images/aboutbanner - Copy.jpg') }}') center/cover no-repeat;">
    <h1>Privacy Policy</h1>
    <div class="hero-links">
        <a href="{{ route('home') }}">THE RESORT</a>
        <a href="{{ route('privacy-policy') }}">/ Privacy Policy</a>
    </div>
</div>

<section style="max-width:900px; margin:60px auto; padding:0 20px; color:#334155; line-height:1.85; font-size:15.5px;">
    <h2 style="color:#0b162c; font-family:'Cormorant Garamond',serif; font-size:32px; margin-bottom:16px;">Your Privacy Matters to Us</h2>
    <p>At Dhauladhar Heights Resort (A Unit of NASV Warehouses &amp; Constructions Pvt. Ltd.), we are committed to safeguarding your personal information when you visit our website, submit a reservation or wedding inquiry, or subscribe to our newsletter.</p>
    <h3 style="color:#0b162c; margin-top:28px;">Information We Collect</h3>
    <p>We collect contact information such as your name, email address, phone number, preferred stay or event dates, and message details solely to respond to your inquiries and improve our hospitality services.</p>
    <h3 style="color:#0b162c; margin-top:28px;">How We Protect Your Data</h3>
    <p>We use industry-standard encryption, CSRF protection, secure database storage, and strict access controls. We never sell or rent your personal information to third parties.</p>
    <h3 style="color:#0b162c; margin-top:28px;">Contact Us</h3>
    <p>If you have questions about this policy, email us at <a href="mailto:{{ config('resort.email') }}" style="color:#1d285c;">{{ config('resort.email') }}</a> or call {{ config('resort.phone_primary') }}.</p>
</section>
@endsection
