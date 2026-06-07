@extends('layouts.app')
@section('title', 'Campus Life - State University')
@section('content')

<section class="page-hero">
    <div class="container page-hero-content">
        <h1>Campus Life</h1>
        <div class="breadcrumb">
            <a href="{{ route('home') }}">Home</a>
            <i class="fas fa-chevron-right"></i>
            <span class="current">Campus Life</span>
        </div>
    </div>
</section>

<!-- Highlights -->
<section class="section section-bg">
    <div class="container">
        <div class="section-header">
            <span class="section-tag">Experience</span>
            <h2>Life Beyond the Classroom</h2>
            <p>From sports to arts, clubs to dining — there's always something happening at State University.</p>
            <div class="section-divider"></div>
        </div>
        <div style="display:grid; grid-template-columns:repeat(3,1fr); gap:24px; margin-top:40px;">
            @foreach([['Student Clubs','200+','Join one of our 200+ student organizations.','🎭'],['Sports Teams','32','NCAA Division I athletics with 32 varsity teams.','⚽'],['Dining Venues','12','Multiple dining halls and cafes on campus.','🍽'],['Residence Halls','18','Modern on-campus housing for all students.','🏠'],['Research Centers','45','World-class labs and research facilities.','🔬'],['Study Abroad','50+','Exchange programs in 50+ countries.','✈️']] as $item)
            <div style="background:white;padding:30px;box-shadow:var(--shadow);text-align:center;border-bottom:3px solid var(--red);transition:var(--transition);">
                <div style="font-size:48px;margin-bottom:12px;">{{ $item[3] }}</div>
                <div style="font-family:var(--font-display);font-size:36px;font-weight:700;color:var(--red);margin-bottom:8px;">{{ $item[1] }}</div>
                <h4 style="font-size:16px;font-weight:700;color:var(--dark);margin-bottom:8px;">{{ $item[0] }}</h4>
                <p style="font-size:13px;color:var(--text-light);">{{ $item[2] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Gallery -->
<section class="section">
    <div class="container">
        <div class="section-header">
            <span class="section-tag">Gallery</span>
            <h2>Campus Gallery</h2>
            <div class="section-divider"></div>
        </div>
        <div class="gallery-grid">
            @foreach(['🏛','📚','🔬','⚽','🎭','🌿','🏊','🎓'] as $icon)
            <div class="gallery-item">
                <div class="gallery-item-placeholder">{{ $icon }}</div>
                <div class="gallery-overlay"><i class="fas fa-expand"></i></div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Housing -->
<section class="section section-bg">
    <div class="container">
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:50px; align-items:center;">
            <div>
                <span class="section-tag">Housing</span>
                <h2 style="font-family:var(--font-display);font-size:32px;color:var(--dark);margin:14px 0 20px;">On-Campus Housing</h2>
                <p style="color:var(--text-light);margin-bottom:16px;">We offer a range of living options to suit every lifestyle and budget. All residence halls include high-speed internet, laundry facilities, and 24/7 security.</p>
                @foreach([['Traditional Halls','Shared rooms, communal bathrooms.','$800/month'],['Suite Style','2–4 bedroom suites with shared living area.','$1,100/month'],['Apartment Style','Full kitchen and private bedrooms.','$1,400/month'],['Graduate Housing','Private apartments for graduate students.','$1,600/month']] as $housing)
                <div style="display:flex;justify-content:space-between;align-items:center;padding:12px 0;border-bottom:1px solid var(--gray-light);">
                    <div>
                        <strong style="font-size:14px;color:var(--dark);display:block;">{{ $housing[0] }}</strong>
                        <span style="font-size:12px;color:var(--gray);">{{ $housing[1] }}</span>
                    </div>
                    <span style="font-size:14px;font-weight:700;color:var(--red);">{{ $housing[2] }}</span>
                </div>
                @endforeach
                <a href="{{ route('contact') }}" class="btn-primary" style="margin-top:24px;display:inline-flex;">Apply for Housing <i class="fas fa-arrow-right"></i></a>
            </div>
            <div style="height:400px;background:linear-gradient(135deg,#1a1a1a,#2c0a0a);display:flex;align-items:center;justify-content:center;font-size:100px;color:rgba(255,255,255,0.15);">🏠</div>
        </div>
    </div>
</section>

<section class="cta-section">
    <div class="container">
        <h2>Start Your Campus Journey</h2>
        <p>Apply today and become part of the State University family.</p>
        <div class="cta-buttons">
            <a href="{{ route('apply') }}" class="btn-white">Apply Now</a>
            <a href="{{ route('contact') }}" class="btn-white-outline">Schedule a Tour</a>
        </div>
    </div>
</section>

<button id="backToTop"><i class="fas fa-chevron-up"></i></button>
@endsection