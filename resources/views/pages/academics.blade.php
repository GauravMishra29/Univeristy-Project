@extends('layouts.app')
@section('title', 'Academics - State University')
@section('content')

<section class="page-hero">
    <div class="container page-hero-content">
        <h1>Academic Programs</h1>
        <div class="breadcrumb">
            <a href="{{ route('home') }}">Home</a>
            <i class="fas fa-chevron-right"></i>
            <span class="current">Academics</span>
        </div>
    </div>
</section>

<!-- Program Filters -->
<section class="section section-bg" style="padding:40px 0;">
    <div class="container">
        <div style="display:flex; gap:12px; flex-wrap:wrap; justify-content:center;">
            @foreach(['All Programs','Undergraduate','Graduate','Doctoral','Online'] as $filter)
            <a href="#" class="program-filter {{ $loop->first ? 'active' : '' }}" style="padding:8px 22px; font-size:13px; font-weight:700; letter-spacing:0.5px; border:2px solid {{ $loop->first ? 'var(--red)' : 'var(--gray-light)' }}; color:{{ $loop->first ? 'white' : 'var(--text)' }}; background:{{ $loop->first ? 'var(--red)' : 'white' }}; cursor:pointer; transition:var(--transition);">{{ $filter }}</a>
            @endforeach
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <!-- Schools/Colleges -->
        @foreach($colleges as $college)
        <div style="margin-bottom:60px;">
            <div style="display:flex; align-items:center; gap:16px; margin-bottom:30px; padding-bottom:16px; border-bottom:2px solid var(--gray-light);">
                <div style="width:50px;height:50px;background:var(--red);display:flex;align-items:center;justify-content:center;font-size:22px;color:white;flex-shrink:0;">{{ $college['icon'] }}</div>
                <div>
                    <h2 style="font-family:var(--font-display);font-size:26px;color:var(--dark);">{{ $college['name'] }}</h2>
                    <p style="font-size:13px;color:var(--text-light);">{{ count($college['programs']) }} programs available</p>
                </div>
            </div>
            <div class="programs-grid">
                @foreach($college['programs'] as $program)
                <div class="program-card">
                    <div class="program-card-img">
                        <div class="program-img-placeholder">{{ $program['icon'] }}</div>
                        <span class="program-category">{{ $program['level'] }}</span>
                    </div>
                    <div class="program-card-body">
                        <h3>{{ $program['name'] }}</h3>
                        <p>{{ $program['description'] }}</p>
                        <div class="program-meta">
                            <span><i class="fas fa-clock"></i> {{ $program['duration'] }}</span>
                            <span><i class="fas fa-users"></i> {{ $program['seats'] }} seats</span>
                        </div>
                        <a href="{{ route('admissions') }}" class="program-link">Apply Now <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endforeach
    </div>
</section>

<section class="cta-section">
    <div class="container">
        <h2>Find Your Perfect Program</h2>
        <p>Not sure which program fits your goals? Our academic advisors are here to help.</p>
        <div class="cta-buttons">
            <a href="{{ route('contact') }}" class="btn-white">Talk to an Advisor</a>
            <a href="{{ route('apply') }}" class="btn-white-outline">Apply Now</a>
        </div>
    </div>
</section>

<button id="backToTop"><i class="fas fa-chevron-up"></i></button>
@endsection