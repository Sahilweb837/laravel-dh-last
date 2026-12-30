@extends('admin.layout')
@section('title', 'SEO Settings')
@section('header', 'SEO & Search Settings (Dharamshala)')

@section('content')
<div class="card">
    <form action="{{ route('admin.seo.update') }}" method="POST">
        @csrf
        @foreach($settings as $setting)
        <div class="form-group">
            <label for="seo_{{ $setting->key }}">{{ $setting->label ?: $setting->key }} <small style="color:#52607a;">({{ $setting->key }})</small></label>
            @if(str_contains($setting->key, 'description') || str_contains($setting->key, 'keywords'))
                <textarea id="seo_{{ $setting->key }}" name="settings[{{ $setting->key }}]" rows="3">{{ $setting->value }}</textarea>
            @else
                <input type="text" id="seo_{{ $setting->key }}" name="settings[{{ $setting->key }}]" value="{{ $setting->value }}">
            @endif
        </div>
        @endforeach
        <button type="submit" class="btn btn-gold"><i class="fas fa-save"></i> Save SEO Settings</button>
        <a href="{{ route('sitemap') }}" target="_blank" class="btn btn-sky"><i class="fas fa-sitemap"></i> View Live sitemap.xml</a>
        <a href="{{ route('robots') }}" target="_blank" class="btn btn-ghost"><i class="fas fa-robot"></i> View robots.txt</a>
    </form>
</div>
@endsection
