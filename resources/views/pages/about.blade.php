@extends('layouts.app')
@section('title', 'About Us - State University')
@section('content')

<section class="page-hero">
    <div class="container page-hero-content">
        <h1>About State University</h1>
        <div class="breadcrumb">
            <a href="{{ route('home') }}">Home</a>
            <i class="fas fa-chevron-right"></i>
            <span class="current">About Us</span>
        </div>
    </div>
</section>

<section class="section about-section">
    <div class="container">
        <div class="about-images">
            <div class="about-img-main" style="background:linear-gradient(135deg,#8B0000,#c0392b);display:flex;align-items:center;justify-content:center;font-size:100px;color:rgba(255,255,255,0.2);">🏛</div>
            <div class="about-badge-years"><span>132</span><span>Years</span></div>
        </div>
        <div class="about-content">
            <span class="section-tag">Our Story</span>
            <h2>Founded on <span>Excellence</span></h2>
            <p>State University was established in 1892 with a vision to provide world-class education accessible to all. Over 130 years, we have grown from a small college of 200 students to a comprehensive research university serving over 25,000 students from 80+ countries.</p>
            <p>Our commitment to academic rigor, community engagement, and innovative research has earned us consistent rankings among the nation's top public universities.</p>
            <p>We believe that education transforms lives — not just the students who walk our halls, but their families, communities, and the world at large.</p>
            <div class="about-features">
                <div class="about-feature"><i class="fas fa-award"></i> Top 50 National University</div>
                <div class="about-feature"><i class="fas fa-globe"></i> 80+ Countries Represented</div>
                <div class="about-feature"><i class="fas fa-user-tie"></i> 150,000+ Alumni Worldwide</div>
                <div class="about-feature"><i class="fas fa-flask"></i> $450M Annual Research</div>
            </div>
        </div>
    </div>
</section>

<!-- Mission & Values -->
<section class="section section-bg">
    <div class="container">
        <div class="section-header">
            <span class="section-tag">Our Foundation</span>
            <h2>Mission, Vision &amp; Values</h2>
            <div class="section-divider"></div>
        </div>
        <div style="display:grid; grid-template-columns:repeat(3,1fr); gap:30px; margin-top:40px;">
            <div style="background:white; padding:35px; box-shadow:var(--shadow); text-align:center; border-top:4px solid var(--red);">
                <div style="font-size:50px; margin-bottom:16px;">🎯</div>
                <h3 style="font-family:var(--font-display); font-size:22px; margin-bottom:14px; color:var(--dark);">Our Mission</h3>
                <p style="color:var(--text-light); font-size:14px; line-height:1.8;">To provide an exceptional educational environment that fosters intellectual growth, critical thinking, and lifelong learning for students from all backgrounds.</p>
            </div>
            <div style="background:white; padding:35px; box-shadow:var(--shadow); text-align:center; border-top:4px solid var(--red);">
                <div style="font-size:50px; margin-bottom:16px;">🔭</div>
                <h3 style="font-family:var(--font-display); font-size:22px; margin-bottom:14px; color:var(--dark);">Our Vision</h3>
                <p style="color:var(--text-light); font-size:14px; line-height:1.8;">To be a globally recognized institution known for transformative research, inclusive excellence, and graduates who lead with integrity and innovation.</p>
            </div>
            <div style="background:white; padding:35px; box-shadow:var(--shadow); text-align:center; border-top:4px solid var(--red);">
                <div style="font-size:50px; margin-bottom:16px;">⚡</div>
                <h3 style="font-family:var(--font-display); font-size:22px; margin-bottom:14px; color:var(--dark);">Our Values</h3>
                <p style="color:var(--text-light); font-size:14px; line-height:1.8;">Integrity, diversity, collaboration, innovation, and service to society guide everything we do — in classrooms, laboratories, and communities.</p>
            </div>
        </div>
    </div>
</section>

<!-- Leadership -->
<section class="section">
    <div class="container">
        <div class="section-header">
            <span class="section-tag">Leadership</span>
            <h2>University Leadership</h2>
            <div class="section-divider"></div>
        </div>
        <div style="display:grid; grid-template-columns:repeat(4,1fr); gap:24px; margin-top:40px;">
            @foreach([['Dr. James Mitchell','President','🧑‍💼'],['Dr. Sarah Chen','Provost','👩‍🏫'],['Dr. Robert Hayes','VP Research','👨‍🔬'],['Dr. Lisa Thompson','Dean of Students','👩‍💼']] as $leader)
            <div style="background:white;box-shadow:var(--shadow);overflow:hidden;text-align:center;transition:var(--transition);">
                <div style="height:180px;background:linear-gradient(135deg,#1a1a1a,#2c0a0a);display:flex;align-items:center;justify-content:center;font-size:70px;">{{ $leader[2] }}</div>
                <div style="padding:20px;">
                    <h4 style="font-family:var(--font-display);font-size:17px;color:var(--dark);margin-bottom:5px;">{{ $leader[0] }}</h4>
                    <span style="font-size:12px;color:var(--red);font-weight:700;letter-spacing:1px;text-transform:uppercase;">{{ $leader[1] }}</span>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<section class="cta-section">
    <div class="container">
        <h2>Come Visit Our Campus</h2>
        <p>Schedule a campus tour and see for yourself why State University is the right choice.</p>
        <div class="cta-buttons">
            <a href="{{ route('contact') }}" class="btn-white">Schedule a Tour</a>
            <a href="{{ route('apply') }}" class="btn-white-outline">Apply Now</a>
        </div>
    </div>
</section>

<button id="backToTop" title="Back to Top"><i class="fas fa-chevron-up"></i></button>
@endsection