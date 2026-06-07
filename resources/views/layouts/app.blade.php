<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'University - Excellence in Education')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700;900&family=Source+Sans+3:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    @yield('styles')
    
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <!-- Top Bar -->
    <div class="topbar">
        <div class="container">
            <div class="topbar-left">
                <span><i class="fas fa-phone"></i> +1 (800) 123-4567</span>
                <span><i class="fas fa-envelope"></i> info@university.edu</span>
            </div>
            <div class="topbar-right">
                <a href="#"><i class="fab fa-facebook-f"></i></a>
                <a href="#"><i class="fab fa-twitter"></i></a>
                <a href="#"><i class="fab fa-youtube"></i></a>
                <a href="#"><i class="fab fa-instagram"></i></a>
                <a href="{{ route('login') }}" class="btn-login"><i class="fas fa-user"></i> Student Login</a>
                <a href="{{ route('apply') }}" class="btn-apply">Apply Now</a>
            </div>
        </div>
    </div>

    <!-- Main Navigation -->
    <header class="header" id="mainHeader">
        <div class="container">
            <div class="header-inner">
                <div class="logo">
                    <a href="{{ route('home') }}">
                        <div class="logo-icon">
                            <svg width="50" height="50" viewBox="0 0 50 50">
                                <polygon points="25,2 48,40 2,40" fill="#c0392b" stroke="#8B0000" stroke-width="1"/>
                                <text x="25" y="38" text-anchor="middle" fill="white" font-size="14" font-weight="bold">U</text>
                            </svg>
                        </div>
                        <div class="logo-text">
                            <span class="logo-name">STATE UNIVERSITY</span>
                            <span class="logo-tagline">Excellence · Innovation · Legacy</span>
                        </div>
                    </a>
                </div>

                <nav class="main-nav" id="mainNav">
                    <ul>
                        <li class="{{ request()->routeIs('home') ? 'active' : '' }}">
                            <a href="{{ route('home') }}">Home</a>
                        </li>
                        <li class="has-dropdown {{ request()->routeIs('about*') ? 'active' : '' }}">
                            <a href="{{ route('about') }}">About Us <i class="fas fa-chevron-down"></i></a>
                            <ul class="dropdown">
                                <li><a href="{{ route('about') }}">Overview</a></li>
                                <li><a href="{{ route('about.history') }}">History</a></li>
                                <li><a href="{{ route('about.leadership') }}">Leadership</a></li>
                                <li><a href="{{ route('about.campus') }}">Campus</a></li>
                            </ul>
                        </li>
                        <li class="has-dropdown {{ request()->routeIs('academics*') ? 'active' : '' }}">
                            <a href="{{ route('academics') }}">Academics <i class="fas fa-chevron-down"></i></a>
                            <ul class="dropdown">
                                <li><a href="{{ route('academics') }}">Programs</a></li>
                                <li><a href="{{ route('academics.undergraduate') }}">Undergraduate</a></li>
                                <li><a href="{{ route('academics.graduate') }}">Graduate</a></li>
                                <li><a href="{{ route('academics.research') }}">Research</a></li>
                            </ul>
                        </li>
                        <li class="has-dropdown {{ request()->routeIs('admissions*') ? 'active' : '' }}">
                            <a href="{{ route('admissions') }}">Admissions <i class="fas fa-chevron-down"></i></a>
                            <ul class="dropdown">
                                <li><a href="{{ route('admissions') }}">How to Apply</a></li>
                                <li><a href="{{ route('admissions.requirements') }}">Requirements</a></li>
                                <li><a href="{{ route('admissions.tuition') }}">Tuition & Fees</a></li>
                                <li><a href="{{ route('admissions.scholarships') }}">Scholarships</a></li>
                            </ul>
                        </li>
                        <li class="{{ request()->routeIs('campus*') ? 'active' : '' }}">
                            <a href="{{ route('campus') }}">Campus Life</a>
                        </li>
                        <li class="{{ request()->routeIs('news*') ? 'active' : '' }}">
                            <a href="{{ route('news') }}">News & Events</a>
                        </li>
                        <li class="{{ request()->routeIs('contact*') ? 'active' : '' }}">
                            <a href="{{ route('contact') }}">Contact</a>
                        </li>
                    </ul>
                </nav>

                <button class="nav-toggle" id="navToggle">
                    <span></span><span></span><span></span>
                </button>
            </div>
        </div>
    </header>

    <!-- Page Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-top">
            <div class="container">
                <div class="footer-grid">
                    <div class="footer-col">
                        <div class="footer-logo">
                            <svg width="40" height="40" viewBox="0 0 50 50">
                                <polygon points="25,2 48,40 2,40" fill="#c0392b"/>
                                <text x="25" y="38" text-anchor="middle" fill="white" font-size="14" font-weight="bold">U</text>
                            </svg>
                            <span>STATE UNIVERSITY</span>
                        </div>
                        <p>Committed to academic excellence, groundbreaking research, and shaping tomorrow's leaders since 1892.</p>
                        <div class="footer-social">
                            <a href="#"><i class="fab fa-facebook-f"></i></a>
                            <a href="#"><i class="fab fa-twitter"></i></a>
                            <a href="#"><i class="fab fa-youtube"></i></a>
                            <a href="#"><i class="fab fa-linkedin-in"></i></a>
                            <a href="#"><i class="fab fa-instagram"></i></a>
                        </div>
                    </div>
                    <div class="footer-col">
                        <h4>Quick Links</h4>
                        <ul>
                            <li><a href="{{ route('home') }}">Home</a></li>
                            <li><a href="{{ route('about') }}">About Us</a></li>
                            <li><a href="{{ route('academics') }}">Academics</a></li>
                            <li><a href="{{ route('admissions') }}">Admissions</a></li>
                            <li><a href="{{ route('campus') }}">Campus Life</a></li>
                            <li><a href="{{ route('news') }}">News & Events</a></li>
                        </ul>
                    </div>
                    <div class="footer-col">
                        <h4>Academics</h4>
                        <ul>
                            <li><a href="{{ route('academics.undergraduate') }}">Undergraduate Programs</a></li>
                            <li><a href="{{ route('academics.graduate') }}">Graduate Programs</a></li>
                            <li><a href="{{ route('academics.research') }}">Research Centers</a></li>
                            <li><a href="#">Online Learning</a></li>
                            <li><a href="#">Library</a></li>
                            <li><a href="#">Academic Calendar</a></li>
                        </ul>
                    </div>
                    <div class="footer-col">
                        <h4>Contact Info</h4>
                        <ul class="contact-list">
                            <li><i class="fas fa-map-marker-alt"></i> 123 University Ave, City, State 12345</li>
                            <li><i class="fas fa-phone"></i> +1 (800) 123-4567</li>
                            <li><i class="fas fa-envelope"></i> info@university.edu</li>
                            <li><i class="fas fa-clock"></i> Mon–Fri: 8am – 5pm</li>
                        </ul>
                        <div class="footer-newsletter">
                            <h5>Newsletter</h5>
                            <form action="{{ route('newsletter.subscribe') }}" method="POST" class="newsletter-form">
                                @csrf
                                <input type="email" name="email" placeholder="Your email address" required>
                                <button type="submit"><i class="fas fa-arrow-right"></i></button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <div class="container">
                <p>&copy; {{ date('Y') }} State University. All Rights Reserved.</p>
                <div class="footer-links">
                    <a href="#">Privacy Policy</a>
                    <a href="#">Terms of Use</a>
                    <a href="#">Accessibility</a>
                    <a href="#">Sitemap</a>
                </div>
            </div>
        </div>
    </footer>

    @yield('scripts')
</body>
</html>