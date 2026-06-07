@extends('layouts.app')
@section('title', 'Student Login - State University')
@section('content')

<div class="login-wrapper">
    <div class="login-card">
        <div class="login-logo">
            <svg width="60" height="60" viewBox="0 0 50 50">
                <polygon points="25,2 48,40 2,40" fill="#c0392b"/>
                <text x="25" y="38" text-anchor="middle" fill="white" font-size="14" font-weight="bold">U</text>
            </svg>
            <h2>Student Portal</h2>
            <p>Sign in to access your account</p>
        </div>
        @if(session('error'))
        <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> {{ session('error') }}</div>
        @endif
        @if(session('success'))
        <div class="alert alert-success"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>
        @endif
        <form action="{{ route('login.submit') }}" method="POST" class="login-form" data-validate>
            @csrf
            <div class="form-group" style="margin-bottom:18px;">
                <label>Student ID or Email <span style="color:var(--red);">*</span></label>
                <input type="text" name="email" value="{{ old('email') }}" placeholder="student@university.edu" required>
                @error('email')<div class="input-error">{{ $message }}</div>@enderror
            </div>
            <div class="form-group" style="margin-bottom:18px;">
                <label>Password <span style="color:var(--red);">*</span></label>
                <div style="position:relative;">
                    <input type="password" name="password" id="passwordField" placeholder="Enter your password" required style="padding-right:44px;">
                    <button type="button" onclick="togglePassword()" style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:var(--gray);font-size:14px;">
                        <i class="fas fa-eye" id="eyeIcon"></i>
                    </button>
                </div>
                @error('password')<div class="input-error">{{ $message }}</div>@enderror
            </div>
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px;">
                <label style="display:flex;align-items:center;gap:8px;font-size:13px;cursor:pointer;">
                    <input type="checkbox" name="remember" style="width:auto;"> Remember me
                </label>
                <a href="{{ route('password.forgot') }}" style="font-size:13px;color:var(--red);">Forgot Password?</a>
            </div>
            <button type="submit" class="btn-primary" style="width:100%;justify-content:center;padding:14px;">
                <i class="fas fa-sign-in-alt"></i> Sign In
            </button>
        </form>
        <p style="text-align:center;font-size:13px;color:var(--text-light);margin-top:24px;">
            New student? <a href="{{ route('apply') }}" style="color:var(--red);font-weight:700;">Apply for Admission</a>
        </p>
        <p style="text-align:center;font-size:13px;color:var(--text-light);margin-top:10px;">
            <a href="{{ route('home') }}" style="color:var(--gray);">← Back to Website</a>
        </p>
    </div>
</div>

@endsection
@section('scripts')
<script>
function togglePassword() {
    const field = document.getElementById('passwordField');
    const icon  = document.getElementById('eyeIcon');
    if (field.type === 'password') { field.type = 'text'; icon.className = 'fas fa-eye-slash'; }
    else { field.type = 'password'; icon.className = 'fas fa-eye'; }
}
</script>
@endsection