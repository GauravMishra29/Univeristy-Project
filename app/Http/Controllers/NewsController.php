<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NewsController extends Controller
{
    private function getAllNews()
    {
        return [
            ['title' => 'University Ranks in Top 50 Nationally', 'icon' => '🏆', 'date' => 'Apr 20, 2025', 'excerpt' => 'State University has climbed to the 47th position in the latest US News & World Report rankings.', 'body' => 'State University has achieved a significant milestone, climbing to the 47th position in the latest US News & World Report Best National Universities rankings. This marks the 5th consecutive year of improvement, with particularly strong scores in graduation rates, faculty resources, and research output. President Dr. James Mitchell called the recognition "a testament to the dedication of our faculty, staff, and students."'],
            ['title' => 'New $80M Science Building Opens This Fall', 'icon' => '🏛', 'date' => 'Apr 15, 2025', 'excerpt' => 'The Advanced Science Center will open in September, featuring 45 new research labs.', 'body' => 'Construction is nearing completion on the new Advanced Science Center, a $80 million facility that will open its doors to students and researchers this September. The building features 45 specialized research laboratories, a 300-seat lecture hall, rooftop solar panels, and a public science museum on the ground floor.'],
            ['title' => 'Students Win International Robotics Competition', 'icon' => '🤖', 'date' => 'Apr 10, 2025', 'excerpt' => 'Our engineering team took first place at the International Robotics Challenge in Tokyo.', 'body' => 'A team of six undergraduate engineering students brought home the gold at the International Robotics Challenge held in Tokyo, Japan. The team\'s autonomous delivery robot outperformed 47 teams from 32 countries over three days of competition.'],
            ['title' => 'Record Enrollment for Fall 2025', 'icon' => '📈', 'date' => 'Apr 5, 2025', 'excerpt' => 'Applications are up 22% with the highest number of international students in university history.', 'body' => 'The Office of Admissions has announced record-breaking application numbers for the upcoming Fall 2025 semester. Total applications are up 22% compared to last year, with international applications showing a 35% increase representing students from 85 different countries.'],
            ['title' => 'Professor Chen Receives NSF Grant', 'icon' => '🔬', 'date' => 'Mar 28, 2025', 'excerpt' => 'Dr. Lisa Chen awarded $2.4M NSF grant for cancer immunotherapy research.', 'body' => 'Dr. Lisa Chen of the Biomedical Engineering Department has been awarded a $2.4 million National Science Foundation grant to fund her lab\'s groundbreaking research into targeted cancer immunotherapy. The five-year grant will support four PhD students and two postdoctoral researchers.'],
            ['title' => 'New Online MBA Program Launches', 'icon' => '💻', 'date' => 'Mar 20, 2025', 'excerpt' => 'The Business School launches a fully accredited online MBA program starting Fall 2025.', 'body' => 'The School of Business has announced the launch of a fully accredited online MBA program, offering working professionals the flexibility to earn a world-class business degree on their own schedule. The 18-month program features live virtual classes, mentoring from industry leaders, and global networking opportunities.'],
        ];
    }

    private function getEvents()
    {
        return [
            ['day' => '28', 'month' => 'Apr', 'title' => 'Spring Open Day', 'description' => 'Tour campus and meet faculty', 'location' => 'Main Campus', 'time' => '10:00 AM'],
            ['day' => '05', 'month' => 'May', 'title' => 'Annual Research Symposium', 'description' => 'Student research presentations', 'location' => 'Science Hall', 'time' => '9:00 AM'],
            ['day' => '15', 'month' => 'May', 'title' => 'Graduation Ceremony 2025', 'description' => 'Commencement for Class of 2025', 'location' => 'Stadium', 'time' => '2:00 PM'],
            ['day' => '20', 'month' => 'May', 'title' => 'International Cultural Festival', 'description' => 'Celebrate campus diversity', 'location' => 'Central Plaza', 'time' => '12:00 PM'],
            ['day' => '01', 'month' => 'Jun', 'title' => 'Alumni Weekend', 'description' => 'Annual gathering of alumni', 'location' => 'Campus-wide', 'time' => 'All Day'],
            ['day' => '10', 'month' => 'Jun', 'title' => 'Summer Orientation', 'description' => 'Orientation for new Fall students', 'location' => 'Student Union', 'time' => '8:00 AM'],
        ];
    }

    public function index()
    {
        $news   = $this->getAllNews();
        $events = $this->getEvents();
        return view('pages.news', compact('news', 'events'));
    }

    public function show($slug)
    {
        $news = $this->getAllNews();
        return view('pages.news', compact('news'));
    }
}