<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $programs = [
            ['name' => 'Computer Science', 'level' => 'Undergraduate', 'icon' => '💻', 'description' => 'Explore algorithms, AI, software engineering, and data science in our cutting-edge CS program.', 'duration' => '4 Years', 'seats' => 120],
            ['name' => 'Business Administration', 'level' => 'Undergraduate', 'icon' => '📊', 'description' => 'Build leadership, management, and entrepreneurial skills for the global business environment.', 'duration' => '4 Years', 'seats' => 200],
            ['name' => 'Biomedical Engineering', 'level' => 'Graduate', 'icon' => '🧬', 'description' => 'Combine engineering principles with medical sciences to develop life-saving technologies.', 'duration' => '2 Years', 'seats' => 60],
            ['name' => 'Law', 'level' => 'Doctoral', 'icon' => '⚖️', 'description' => 'Our Juris Doctor program prepares outstanding attorneys for practice in diverse legal fields.', 'duration' => '3 Years', 'seats' => 80],
            ['name' => 'Architecture', 'level' => 'Undergraduate', 'icon' => '🏗', 'description' => 'Design spaces that shape society through our accredited architecture program.', 'duration' => '5 Years', 'seats' => 70],
            ['name' => 'Data Science & AI', 'level' => 'Graduate', 'icon' => '🤖', 'description' => 'Master machine learning, big data analytics, and artificial intelligence applications.', 'duration' => '18 Months', 'seats' => 50],
        ];

        $news = [
            ['title' => 'University Ranks in Top 50 Nationally', 'icon' => '🏆', 'date' => 'Apr 20, 2025', 'excerpt' => 'State University has climbed to the 47th position in the latest US News & World Report rankings.'],
            ['title' => 'New Science Building Opens This Fall', 'icon' => '🏛', 'date' => 'Apr 15, 2025', 'excerpt' => 'The $80M Advanced Science Center will open in September, featuring state-of-the-art labs.'],
            ['title' => 'Students Win International Robotics Competition', 'icon' => '🤖', 'date' => 'Apr 10, 2025', 'excerpt' => 'Our engineering team took first place at the International Robotics Challenge in Tokyo.'],
            ['title' => 'Record Enrollment for Fall 2025 Semester', 'icon' => '📈', 'date' => 'Apr 5, 2025', 'excerpt' => 'Applications are up 22% with the highest number of international students in university history.'],
        ];

        $events = [
            ['day' => '28', 'month' => 'Apr', 'title' => 'Spring Open Day', 'description' => 'Tour campus and meet faculty', 'location' => 'Main Campus', 'time' => '10:00 AM'],
            ['day' => '05', 'month' => 'May', 'title' => 'Annual Research Symposium', 'description' => 'Student research presentations', 'location' => 'Science Hall', 'time' => '9:00 AM'],
            ['day' => '15', 'month' => 'May', 'title' => 'Graduation Ceremony 2025', 'description' => 'Commencement for Class of 2025', 'location' => 'Stadium', 'time' => '2:00 PM'],
            ['day' => '20', 'month' => 'May', 'title' => 'International Cultural Festival', 'description' => 'Celebrate diversity on campus', 'location' => 'Central Plaza', 'time' => '12:00 PM'],
        ];

        $testimonials = [
            ['quote' => 'State University gave me the foundation and confidence to launch my own tech startup. The professors genuinely cared about our success and opened doors I never imagined.', 'name' => 'Sarah Johnson', 'role' => 'CS Graduate, 2022 – Founder at TechNova', 'avatar' => '👩‍💼'],
            ['quote' => 'The research opportunities here are world-class. I co-authored two papers as an undergrad, which led directly to my PhD acceptance at MIT. I couldn\'t be more grateful.', 'name' => 'Marcus Williams', 'role' => 'Biology Graduate, 2023 – PhD Candidate, MIT', 'avatar' => '👨‍🔬'],
            ['quote' => 'As an international student, I was nervous about adjusting. The university community was incredibly welcoming and the support services made all the difference in my journey.', 'name' => 'Priya Sharma', 'role' => 'MBA Graduate, 2024 – Senior Manager, Deloitte', 'avatar' => '👩‍🎓'],
        ];

        return view('pages.home', compact('programs', 'news', 'events', 'testimonials'));
    }

    public function dashboard()
    {
        return view('portal.dashboard');
    }

    public function profile()
    {
        return view('portal.profile');
    }

    public function courses()
    {
        return view('portal.courses');
    }

    public function grades()
    {
        return view('portal.grades');
    }
}