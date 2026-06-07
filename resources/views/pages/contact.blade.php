@extends('layouts.app')
@section('title', 'Contact Us - State University')
@section('content')

<section class="page-hero">
    <div class="container page-hero-content">
        <h1>Contact Us</h1>
        <div class="breadcrumb">
            <a href="{{ route('home') }}">Home</a>
            <i class="fas fa-chevron-right"></i>
            <span class="current">Contact</span>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        @if(session('success'))
        <div class="alert alert-success"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>
        @endif
        <div class="contact-grid">
            <div>
                <div class="contact-info-card">
                    <h3>Get In Touch</h3>
                    <div class="contact-detail">
                        <div class="contact-icon"><i class="fas fa-map-marker-alt"></i></div>
                        <div class="contact-detail-text">
                            <strong>Address</strong>
                            <span>123 University Avenue<br>City, State 12345, USA</span>
                        </div>
                    </div>
                    <div class="contact-detail">
                        <div class="contact-icon"><i class="fas fa-phone"></i></div>
                        <div class="contact-detail-text">
                            <strong>Phone</strong>
                            <span>+1 (800) 123-4567<br>+1 (800) 765-4321</span>
                        </div>
                    </div>
                    <div class="contact-detail">
                        <div class="contact-icon"><i class="fas fa-envelope"></i></div>
                        <div class="contact-detail-text">
                            <strong>Email</strong>
                            <span>info@university.edu<br>admissions@university.edu</span>
                        </div>
                    </div>
                    <div class="contact-detail">
                        <div class="contact-icon"><i class="fas fa-clock"></i></div>
                        <div class="contact-detail-text">
                            <strong>Office Hours</strong>
                            <span>Monday – Friday: 8:00 AM – 5:00 PM<br>Saturday: 9:00 AM – 1:00 PM</span>
                        </div>
                    </div>
                    <!-- Map Placeholder -->
                    <div class="map-placeholder">
                        <i class="fas fa-map"></i>
                    </div>
                </div>
            </div>
            <div>
                <span class="section-tag">Message Us</span>
                <h2 style="font-family:var(--font-display);font-size:30px;color:var(--dark);margin:14px 0 8px;">Send Us a Message</h2>
                <p style="color:var(--text-light);margin-bottom:30px;">Have questions? We'd love to hear from you. Fill in the form and we'll respond within 1–2 business days.</p>
                <form action="{{ route('contact.submit') }}" method="POST" data-validate>
                    @csrf
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Your Name <span>*</span></label>
                            <input type="text" name="name" value="{{ old('name') }}" required>
                            @error('name')<div class="input-error">{{ $message }}</div>@enderror
                        </div>
                        <div class="form-group">
                            <label>Email Address <span>*</span></label>
                            <input type="email" name="email" value="{{ old('email') }}" required>
                            @error('email')<div class="input-error">{{ $message }}</div>@enderror
                        </div>
                        <div class="form-group">
                            <label>Phone Number</label>
                            <input type="tel" name="phone" value="{{ old('phone') }}">
                        </div>
                        <div class="form-group">
                            <label>Subject <span>*</span></label>
                            <select name="subject" required>
                                <option value="">-- Select Subject --</option>
                                <option>Admissions Inquiry</option>
                                <option>Academic Programs</option>
                                <option>Financial Aid</option>
                                <option>Campus Tour</option>
                                <option>International Students</option>
                                <option>Other</option>
                            </select>
                        </div>
                        <div class="form-group full">
                            <label>Message <span>*</span></label>
                            <textarea name="message" rows="6" placeholder="Write your message here..." required>{{ old('message') }}</textarea>
                            @error('message')<div class="input-error">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <button type="submit" class="btn-primary" style="margin-top:20px;"><i class="fas fa-paper-plane"></i> Send Message</button>
                </form>

                <!-- Departments -->
                <div style="margin-top:40px; display:grid; grid-template-columns:1fr 1fr; gap:16px;">
                    @foreach([['Admissions Office','admissions@university.edu','📋'],['Financial Aid','finaid@university.edu','💰'],['Registrar','registrar@university.edu','📂'],['International Office','international@university.edu','🌍']] as $dept)
                    <div style="background:var(--off-white);padding:16px;border-left:3px solid var(--red);">
                        <div style="font-size:24px;margin-bottom:8px;">{{ $dept[2] }}</div>
                        <strong style="font-size:13px;color:var(--dark);display:block;margin-bottom:4px;">{{ $dept[0] }}</strong>
                        <a href="mailto:{{ $dept[1] }}" style="font-size:12px;color:var(--red);">{{ $dept[1] }}</a>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

<button id="backToTop"><i class="fas fa-chevron-up"></i></button>
@endsection