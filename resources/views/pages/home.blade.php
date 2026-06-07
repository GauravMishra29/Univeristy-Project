@extends('layouts.app')

@section('title', 'State University - Excellence in Education')

@section('content')

<!-- ── HERO SLIDER ── -->
<section class="hero">
    <div class="hero-slider">
        <div class="hero-slide hero-slide-1 active">
            <div class="container">
                <div class="hero-content">
                    <div class="hero-text">
                        <span class="hero-badge">Welcome to State University</span>
                        <h1>Shape Your Future<br>With Us</h1>
                        <p>Join 25,000+ students discovering their potential through world-class education, research, and campus life.</p>
                        <div class="hero-buttons">
                            <a href="{{ route('apply') }}" class="btn-primary"><i class="fas fa-graduation-cap"></i> Apply Now</a>
                            <a href="{{ route('academics') }}" class="btn-outline">Explore Programs</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="hero-slide hero-slide-2">
            <div class="container">
                <div class="hero-content">
                    <div class="hero-text">
                        <span class="hero-badge">World-Class Research</span>
                        <h1>Innovate &amp;<br>Discover</h1>
                        <p>Our research centers lead breakthrough discoveries across science, technology, humanities, and medicine.</p>
                        <div class="hero-buttons">
                            <a href="{{ route('academics.research') }}" class="btn-primary"><i class="fas fa-flask"></i> Our Research</a>
                            <a href="{{ route('about') }}" class="btn-outline">Learn More</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="hero-slide hero-slide-3">
            <div class="container">
                <div class="hero-content">
                    <div class="hero-text">
                        <span class="hero-badge">Vibrant Campus Life</span>
                        <h1>Live, Learn<br>&amp; Grow</h1>
                        <p>Hundreds of clubs, sports teams, events, and a welcoming community make campus life unforgettable.</p>
                        <div class="hero-buttons">
                            <a href="{{ route('campus') }}" class="btn-primary"><i class="fas fa-star"></i> Campus Life</a>
                            <a href="{{ route('admissions') }}" class="btn-outline">Admissions</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Controls -->
    <div class="hero-arrows">
        <button class="hero-arrow" id="heroPrev"><i class="fas fa-chevron-left"></i></button>
        <button class="hero-arrow" id="heroNext"><i class="fas fa-chevron-right"></i></button>
    </div>
    <div class="hero-controls">
        <button class="hero-dot active" data-slide="0"></button>
        <button class="hero-dot" data-slide="1"></button>
        <button class="hero-dot" data-slide="2"></button>
    </div>
</section>

<!-- ── STATS BAR ── -->
<section class="stats-bar">
    <div class="container">
        <div class="stat-item">
            <span class="stat-number" data-count="25000" data-suffix="+">0</span>
            <span class="stat-label">Students Enrolled</span>
        </div>
        <div class="stat-item">
            <span class="stat-number" data-count="130" data-suffix="+">0</span>
            <span class="stat-label">Academic Programs</span>
        </div>
        <div class="stat-item">
            <span class="stat-number" data-count="98" data-suffix="%">0</span>
            <span class="stat-label">Employment Rate</span>
        </div>
        <div class="stat-item">
            <span class="stat-number" data-count="132">0</span>
            <span class="stat-label">Years of Excellence</span>
        </div>
    </div>
</section>

<!-- ── ABOUT / WELCOME ── -->
<section class="section about-section">
    <div class="container">
        <div class="about-images ">
            <div class="about-img-main" style="background: linear-gradient(135deg,#8B0000,#c0392b); display:flex; align-items:center; justify-content:center; font-size:80px; color:rgba(255,255,255,0.2);">
                <img src="/images/hero-1.jpg" alt="Hero Image">
            </div>
            <div class="about-img-secondary" style="display:flex; align-items:center; justify-content:center; font-size:36px;">
                <img src="/images/hero-2.jpg" alt="Hero Image">
            </div>
            <div class="about-badge-years">
                <span>132</span>
                <span>Years</span>
            </div>
        </div>
        <div class="about-content ">
            <span class="section-tag">About Us</span>
            <h2>A Legacy of <span>Excellence</span> Since 1892</h2>
            <p>State University has been at the forefront of higher education for over a century. We combine rigorous academics with transformative experiences to prepare graduates for leadership in a rapidly changing world.</p>
            <p>Our faculty includes Nobel laureates, Pulitzer Prize winners, and industry leaders who bring unparalleled expertise to the classroom and laboratory.</p>
            <div class="about-features">
                <div class="about-feature"><i class="fas fa-check-circle"></i> Accredited Programs</div>
                <div class="about-feature"><i class="fas fa-check-circle"></i> Global Alumni Network</div>
                <div class="about-feature"><i class="fas fa-check-circle"></i> State-of-the-Art Labs</div>
                <div class="about-feature"><i class="fas fa-check-circle"></i> Merit Scholarships</div>
                <div class="about-feature"><i class="fas fa-check-circle"></i> International Exchange</div>
                <div class="about-feature"><i class="fas fa-check-circle"></i> Career Placement</div>
            </div>
            <a href="{{ route('about') }}" class="btn-primary">Discover Our Story <i class="fas fa-arrow-right"></i></a>
        </div>
    </div>
</section>

<!-- ── PROGRAMS ── -->
<section class="section section-bg">
    <div class="container">
        <div class="section-header ">
            <span class="section-tag">Academics</span>
            <h2>Explore Our Programs</h2>
            <p>Choose from over 130 undergraduate and graduate programs designed to inspire, challenge, and prepare you for the future.</p>
            <div class="section-divider"></div>
        </div>
        <div class="programs-grid">
            @foreach($programs as $program)
            <div class="program-card ">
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
                    <a href="{{ route('academics') }}" class="program-link">Learn More <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
            @endforeach
        </div>
        <div style="text-align:center; margin-top:40px;">
            <a href="{{ route('academics') }}" class="btn-primary">View All Programs <i class="fas fa-arrow-right"></i></a>
        </div>
    </div>
</section>

<!-- ── NEWS & EVENTS ── -->
<section class="section">
    <div class="container">
        <div style="display:grid; grid-template-columns:2fr 1fr; gap:50px;">
            <!-- News -->
            <div>
                <div class="section-header" style="text-align:left; margin-bottom:30px;">
                    <span class="section-tag">Latest</span>
                    <h2>News &amp; Announcements</h2>
                </div>
                <div class="news-grid" style="grid-template-columns:1fr 1fr;">
                    @foreach($news as $item)
                    <div class="news-card ">
                        <div class="news-card-img">
                            <div class="news-img-placeholder">{{ $item['icon'] }}</div>
                        </div>
                        <div class="news-card-body">
                            <div class="news-date"><i class="fas fa-calendar"></i> {{ $item['date'] }}</div>
                            <h3><a href="{{ route('news') }}">{{ $item['title'] }}</a></h3>
                            <p>{{ $item['excerpt'] }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
                <div style="margin-top:24px;">
                    <a href="{{ route('news') }}" class="btn-primary">All News <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
            <!-- Events -->
            <div>
                <div class="section-header" style="text-align:left; margin-bottom:30px;">
                    <span class="section-tag">Upcoming</span>
                    <h2>Events</h2>
                </div>
                <div class="events-list">
                    @foreach($events as $event)
                    <div class="event-item ">
                        <div class="event-date">
                            <span class="event-day">{{ $event['day'] }}</span>
                            <span class="event-month">{{ $event['month'] }}</span>
                        </div>
                        <div class="event-info">
                            <h4>{{ $event['title'] }}</h4>
                            <p>{{ $event['description'] }}</p>
                            <div class="event-meta">
                                <span><i class="fas fa-map-marker-alt"></i> {{ $event['location'] }}</span>
                                <span><i class="fas fa-clock"></i> {{ $event['time'] }}</span>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ── CAMPUS GALLERY ── -->
<section class="section section-bg">
    <div class="container">
        <div class="section-header ">
            <span class="section-tag">Campus</span>
            <h2>Life at State University</h2>
            <p>Explore our beautiful campus, state-of-the-art facilities, and vibrant student community.</p>
            <div class="section-divider"></div>
        </div>
        <div class="gallery-grid">
            <div class="gallery-item">
                <div class="gallery-item-placeholder">🏛</div>
                <div class="gallery-overlay"><i class="fas fa-expand"></i></div>
            </div>
            <div class="gallery-item">
                <div class="gallery-item-placeholder">📚</div>
                <div class="gallery-overlay"><i class="fas fa-expand"></i></div>
            </div>
            <div class="gallery-item">
                <div class="gallery-item-placeholder">🔬</div>
                <div class="gallery-overlay"><i class="fas fa-expand"></i></div>
            </div>
            <div class="gallery-item">
                <div class="gallery-item-placeholder">⚽</div>
                <div class="gallery-overlay"><i class="fas fa-expand"></i></div>
            </div>
            <div class="gallery-item">
                <div class="gallery-item-placeholder">🎭</div>
                <div class="gallery-overlay"><i class="fas fa-expand"></i></div>
            </div>
            <div class="gallery-item">
                <div class="gallery-item-placeholder">🌿</div>
                <div class="gallery-overlay"><i class="fas fa-expand"></i></div>
            </div>
        </div>
    </div>
</section>

<!-- ── TESTIMONIALS ── -->
<section class="section section-dark">
    <div class="container">
        <div class="section-header ">
            <span class="section-tag">Alumni Voices</span>
            <h2>What Our Students Say</h2>
            <div class="section-divider"></div>
        </div>
        <div class="testimonials-slider">
            @foreach($testimonials as $t)
            <div class="testimonial-item {{ $loop->first ? 'active' : '' }}" style="{{ !$loop->first ? 'display:none;' : '' }}">
                <p class="testimonial-quote">{{ $t['quote'] }}</p>
                <div class="testimonial-author">
                    <div class="testimonial-avatar">{{ $t['avatar'] }}</div>
                    <span class="testimonial-name">{{ $t['name'] }}</span>
                    <span class="testimonial-role">{{ $t['role'] }}</span>
                </div>
            </div>
            @endforeach
        </div>
        <div style="display:flex; justify-content:center; gap:10px; margin-top:30px;">
            @foreach($testimonials as $i => $t)
            <button class="testimonial-dot hero-dot {{ $i === 0 ? 'active' : '' }}"></button>
            @endforeach
        </div>
    </div>
</section>

<!-- ── CALL TO ACTION ── -->
<section class="cta-section">
    <div class="container">
        <h2>Ready to Begin Your Journey?</h2>
        <p>Applications for the upcoming semester are now open. Join thousands of students who chose State University.</p>
        <div class="cta-buttons">
            <a href="{{ route('apply') }}" class="btn-white">Apply Now</a>
            <a href="{{ route('contact') }}" class="btn-white-outline">Request Information</a>
        </div>
    </div>
</section>

<!-- Back to top -->
<button id="backToTop" title="Back to Top"><i class="fas fa-chevron-up"></i></button>

@endsection

@section('styles')
<style>
.testimonial-item { display: none; }
.testimonial-item.active { display: block; }
.reveal { opacity: 0; transform: translateY(30px); transition: opacity 0.6s ease, transform 0.6s ease; }
.reveal.revealed { opacity: 1; transform: translateY(0); }
</style>
@endsection