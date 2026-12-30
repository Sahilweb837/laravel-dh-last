@extends('layouts.app')
@section('title', 'Page Not Found | Dhauladhar Heights Resort')
@section('robots', 'noindex, nofollow')
@section('content')
<div class="common-hero" style="min-height:60vh;display:flex;flex-direction:column;justify-content:center;align-items:center;text-align:center;">
    <h1 style="font-size:64px;margin-bottom:12px;">404</h1>
    <p style="color:#e2e8f0;font-size:18px;max-width:520px;margin-bottom:28px;">Sorry, the page you are looking for could not be found. Explore our luxury rooms and Dharamshala getaway guides.</p>
    <a href="{{ route('home') }}" class="discover-button rect-btn">Back to Home <i class="fas fa-arrow-right"></i></a>
</div>
@endsection
