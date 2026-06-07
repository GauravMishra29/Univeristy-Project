@extends('layouts.app')
@section('title', 'Admissions - State University')
@section('content')

<section class="page-hero">
    <div class="container page-hero-content">
        <h1>Admissions</h1>
        <div class="breadcrumb">
            <a href="{{ route('home') }}">Home</a>
            <i class="fas fa-chevron-right"></i>
            <span class="current">Admissions</span>
        </div>
    </div>
</section>

<!-- Steps -->
<section class="section section-bg" style="padding:60px 0;">
    <div class="container">
        <div class="section-header">
            <span class="section-tag">Process</span>
            <h2>How to Apply</h2>
            <p>Follow these simple steps to begin your journey at State University.</p>
            <div class="section-divider"></div>
        </div>
        <div style="display:grid; grid-template-columns:repeat(4,1fr); gap:0; margin-top:40px; position:relative;">
            <div style="position:absolute; top:35px; left:12.5%; right:12.5%; height:2px; background:var(--red); z-index:0;"></div>
            @foreach([['1','Create Account','Register online with your email.','👤'],['2','Fill Application','Complete the online application form.','📝'],['3','Submit Documents','Upload required documents.','📄'],['4','Get Decision','Receive your admission decision.','🎓']] as $step)
            <div style="text-align:center; padding:0 20px; position:relative; z-index:1;">
                <div style="width:70px;height:70px;background:var(--red);color:white;border-radius:50%;display:flex;align-items:center;justify-content:center;font-family:var(--font-display);font-size:28px;font-weight:700;margin:0 auto 20px;border:4px solid white;box-shadow:0 4px 16px rgba(192,57,43,0.3);">{{ $step[0] }}</div>
                <div style="font-size:32px; margin-bottom:12px;">{{ $step[3] }}</div>
                <h4 style="font-size:16px;font-weight:700;color:var(--dark);margin-bottom:8px;">{{ $step[1] }}</h4>
                <p style="font-size:13px;color:var(--text-light);">{{ $step[2] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Requirements & Tuition -->
<section class="section">
    <div class="container">
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:50px;">
            <div>
                <span class="section-tag">Requirements</span>
                <h2 style="font-family:var(--font-display);font-size:30px;color:var(--dark);margin:14px 0 24px;">Admission Requirements</h2>
                @foreach([['Undergraduate','📋','High school diploma/GED, Minimum GPA 2.5, SAT/ACT scores, 2 letters of recommendation, Personal statement'],['Graduate','🎓','Bachelor\'s degree (min GPA 3.0), GRE/GMAT scores, 3 letters of recommendation, Statement of purpose, Resume/CV'],['International','🌍','TOEFL score 80+ / IELTS 6.5+, Certified transcripts, Financial documentation, Passport copy']] as $req)
                <div style="background:var(--off-white); padding:20px; margin-bottom:16px; border-left:4px solid var(--red);">
                    <h4 style="font-size:16px;font-weight:700;color:var(--dark);margin-bottom:10px;">{{ $req[1] }} {{ $req[0] }}</h4>
                    <p style="font-size:13px;color:var(--text-light);">{{ $req[2] }}</p>
                </div>
                @endforeach
            </div>
            <div>
                <span class="section-tag">Tuition</span>
                <h2 style="font-family:var(--font-display);font-size:30px;color:var(--dark);margin:14px 0 24px;">Tuition &amp; Fees</h2>
                <div style="background:white; box-shadow:var(--shadow); overflow:hidden;">
                    <table style="width:100%; border-collapse:collapse;">
                        <thead>
                            <tr style="background:var(--red);color:white;">
                                <th style="padding:14px 16px; text-align:left; font-size:13px;">Program</th>
                                <th style="padding:14px 16px; text-align:right; font-size:13px;">Per Year</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach([['In-State Undergraduate','$12,500'],['Out-of-State Undergraduate','$28,000'],['Graduate Programs','$18,000–$32,000'],['Online Programs','$9,500–$15,000'],['International Students','$32,000–$45,000']] as $i => $fee)
                            <tr style="background:{{ $i % 2 === 0 ? 'var(--off-white)' : 'white' }}; border-bottom:1px solid var(--gray-light);">
                                <td style="padding:12px 16px; font-size:14px;">{{ $fee[0] }}</td>
                                <td style="padding:12px 16px; font-size:14px; text-align:right; font-weight:700; color:var(--red);">{{ $fee[1] }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <p style="font-size:12px;color:var(--gray);margin-top:12px;"><i class="fas fa-info-circle"></i> Fees are for the 2024–25 academic year. Financial aid available.</p>
            </div>
        </div>
    </div>
</section>

<!-- Apply Form -->
<section class="section section-bg">
    <div class="container">
        <div class="section-header">
            <span class="section-tag">Apply</span>
            <h2>Submit Your Application</h2>
            <div class="section-divider"></div>
        </div>
        @if(session('success'))
        <div class="alert alert-success"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>
        @endif
        <div class="form-card">
            <h2>Application Form</h2>
            <p>Please fill out all required fields. We'll contact you within 5–7 business days.</p>
            <form action="{{ route('apply.submit') }}" method="POST" data-validate>
                @csrf
                <div class="form-grid">
                    <div class="form-group">
                        <label>First Name <span>*</span></label>
                        <input type="text" name="first_name" value="{{ old('first_name') }}" required>
                        @error('first_name')<div class="input-error">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label>Last Name <span>*</span></label>
                        <input type="text" name="last_name" value="{{ old('last_name') }}" required>
                        @error('last_name')<div class="input-error">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label>Email Address <span>*</span></label>
                        <input type="email" name="email" value="{{ old('email') }}" required>
                        @error('email')<div class="input-error">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label>Phone Number <span>*</span></label>
                        <input type="tel" name="phone" value="{{ old('phone') }}" required>
                        @error('phone')<div class="input-error">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label>Date of Birth <span>*</span></label>
                        <input type="date" name="dob" value="{{ old('dob') }}" required>
                    </div>
                    <div class="form-group">
                        <label>Nationality <span>*</span></label>
                        <input type="text" name="nationality" value="{{ old('nationality') }}" required>
                    </div>
                    <div class="form-group">
                        <label>Program Level <span>*</span></label>
                        <select name="program_level" required>
                            <option value="">-- Select --</option>
                            <option value="undergraduate" {{ old('program_level') == 'undergraduate' ? 'selected' : '' }}>Undergraduate</option>
                            <option value="graduate" {{ old('program_level') == 'graduate' ? 'selected' : '' }}>Graduate</option>
                            <option value="doctoral" {{ old('program_level') == 'doctoral' ? 'selected' : '' }}>Doctoral</option>
                            <option value="online" {{ old('program_level') == 'online' ? 'selected' : '' }}>Online</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Desired Program <span>*</span></label>
                        <select name="program" required>
                            <option value="">-- Select --</option>
                            <optgroup label="Arts & Sciences">
                                <option>Computer Science</option>
                                <option>Biology</option>
                                <option>Psychology</option>
                            </optgroup>
                            <optgroup label="Business">
                                <option>Business Administration</option>
                                <option>Finance</option>
                                <option>Marketing</option>
                            </optgroup>
                            <optgroup label="Engineering">
                                <option>Civil Engineering</option>
                                <option>Electrical Engineering</option>
                                <option>Mechanical Engineering</option>
                            </optgroup>
                        </select>
                    </div>
                    <div class="form-group full">
                        <label>Mailing Address</label>
                        <input type="text" name="address" value="{{ old('address') }}" placeholder="Street, City, State, ZIP">
                    </div>
                    <div class="form-group full">
                        <label>Personal Statement / Message</label>
                        <textarea name="statement" placeholder="Tell us about yourself, your goals, and why you want to attend State University...">{{ old('statement') }}</textarea>
                    </div>
                    <div class="form-group full" style="display:flex; align-items:center; gap:10px;">
                        <input type="checkbox" id="agree" name="agree" required style="width:auto;">
                        <label for="agree" style="font-size:13px; cursor:pointer;">I agree to the <a href="#" style="color:var(--red);">Terms &amp; Conditions</a> and confirm that all information provided is accurate. <span style="color:var(--red);">*</span></label>
                    </div>
                </div>
                <div class="form-submit">
                    <button type="submit" class="btn-primary"><i class="fas fa-paper-plane"></i> Submit Application</button>
                </div>
            </form>
        </div>
    </div>
</section>

<button id="backToTop"><i class="fas fa-chevron-up"></i></button>
@endsection