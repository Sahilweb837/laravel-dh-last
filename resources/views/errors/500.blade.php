@extends('layouts.app')
@section('title', 'Server Error | Dhauladhar Heights Resort')
@section('robots', 'noindex, nofollow')
@section('content')
<div class="common-hero" style="min-height:60vh;display:flex;flex-direction:column;justify-content:center;align-items:center;text-align:center;">
    <h1 style="font-size:64px;margin-bottom:12px;">500</h1>
    <p style="color:#e2e8f0;font-size:18px;max-width:520px;margin-bottom:28px;">Something went wrong on our side. Please try again in a moment or call our reservation desk at {{ config('resort.phone_primary') }}.</p>
    <a href="{{ route('home') }}" class="discover-button rect-btn">Return Home <i class="fas fa-arrow-right"></i></a>
</div>
@endsection
