@extends('layouts.app')
@section('title', 'News & Events - State University')
@section('content')

<section class="page-hero">
    <div class="container page-hero-content">
        <h1>News &amp; Events</h1>
        <div class="breadcrumb">
            <a href="{{ route('home') }}">Home</a>
            <i class="fas fa-chevron-right"></i>
            <span class="current">News &amp; Events</span>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div style="display:grid; grid-template-columns:2fr 1fr; gap:50px; align-items:start;">
            <!-- News -->
            <div>
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:30px;">
                    <h2 style="font-family:var(--font-display);font-size:28px;color:var(--dark);">Latest News</h2>
                    <div style="display:flex; gap:10px;">
                        @foreach(['All','Research','Campus','Sports','Academic'] as $cat)
                        <a href="#" style="font-size:12px;padding:5px 12px;border:1px solid {{ $loop->first ? 'var(--red)' : 'var(--gray-light)' }};color:{{ $loop->first ? 'white' : 'var(--text)' }};background:{{ $loop->first ? 'var(--red)' : 'white' }};font-weight:600;">{{ $cat }}</a>
                        @endforeach
                    </div>
                </div>
                <!-- Featured -->
                @if(count($news) > 0)
                <div style="background:white;box-shadow:var(--shadow);overflow:hidden;margin-bottom:24px;">
                    <div style="height:300px;background:linear-gradient(135deg,#8B0000,#c0392b);display:flex;align-items:center;justify-content:center;font-size:100px;color:rgba(255,255,255,0.2);">{{ $news[0]['icon'] }}</div>
                    <div style="padding:28px;">
                        <div class="news-date"><i class="fas fa-calendar"></i> {{ $news[0]['date'] }} &nbsp;|&nbsp; <span style="background:var(--red);color:white;padding:2px 8px;font-size:11px;">Featured</span></div>
                        <h3 style="font-family:var(--font-display);font-size:24px;color:var(--dark);margin:10px 0 12px;">{{ $news[0]['title'] }}</h3>
                        <p style="color:var(--text-light);line-height:1.8;">{{ $news[0]['body'] }}</p>
                        <a href="#" style="display:inline-flex;align-items:center;gap:6px;color:var(--red);font-weight:700;font-size:13px;margin-top:16px;">Read Full Story <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
                @endif
                <div class="news-grid">
                    @foreach(array_slice($news, 1) as $item)
                    <div class="news-card">
                        <div class="news-card-img"><div class="news-img-placeholder">{{ $item['icon'] }}</div></div>
                        <div class="news-card-body">
                            <div class="news-date"><i class="fas fa-calendar"></i> {{ $item['date'] }}</div>
                            <h3>{{ $item['title'] }}</h3>
                            <p>{{ $item['excerpt'] }}</p>
                            <a href="#" style="color:var(--red);font-size:13px;font-weight:700;display:inline-flex;align-items:center;gap:5px;margin-top:10px;">Read More <i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>
                    @endforeach
                </div>
                <!-- Pagination -->
                <div style="display:flex; justify-content:center; gap:8px; margin-top:40px;">
                    @for($p = 1; $p <= 5; $p++)
                    <a href="#" style="width:36px;height:36px;display:flex;align-items:center;justify-content:center;background:{{ $p === 1 ? 'var(--red)' : 'white' }};color:{{ $p === 1 ? 'white' : 'var(--text)' }};border:1px solid {{ $p === 1 ? 'var(--red)' : 'var(--gray-light)' }};font-size:13px;font-weight:700;">{{ $p }}</a>
                    @endfor
                </div>
            </div>

            <!-- Sidebar Events -->
            <div>
                <h2 style="font-family:var(--font-display);font-size:24px;color:var(--dark);margin-bottom:24px;padding-bottom:12px;border-bottom:2px solid var(--red);">Upcoming Events</h2>
                <div class="events-list">
                    @foreach($events as $event)
                    <div class="event-item">
                        <div class="event-date">
                            <span class="event-day">{{ $event['day'] }}</span>
                            <span class="event-month">{{ $event['month'] }}</span>
                        </div>
                        <div class="event-info">
                            <h4>{{ $event['title'] }}</h4>
                            <div class="event-meta">
                                <span><i class="fas fa-map-marker-alt"></i> {{ $event['location'] }}</span>
                                <span><i class="fas fa-clock"></i> {{ $event['time'] }}</span>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                <!-- Quick Links -->
                <div style="background:var(--off-white);padding:24px;margin-top:30px;">
                    <h4 style="font-size:15px;font-weight:700;margin-bottom:16px;color:var(--dark);">Quick Links</h4>
                    @foreach(['Academic Calendar','Campus Map','Parking Info','Campus Dining','Library Hours','IT Help Desk'] as $link)
                    <a href="#" style="display:flex;align-items:center;gap:8px;padding:8px 0;font-size:13px;color:var(--text);border-bottom:1px solid var(--gray-light);">
                        <i class="fas fa-chevron-right" style="color:var(--red);font-size:10px;"></i> {{ $link }}
                    </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

<button id="backToTop"><i class="fas fa-chevron-up"></i></button>
@endsection