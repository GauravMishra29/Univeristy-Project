<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AcademicsController extends Controller
{
    private function getColleges()
    {
        return [
            [
                'name' => 'College of Arts & Sciences',
                'icon' => '🎨',
                'programs' => [
                    ['name' => 'Computer Science', 'level' => 'Undergraduate', 'icon' => '💻', 'description' => 'Algorithms, AI, software engineering, and systems design.', 'duration' => '4 Years', 'seats' => 120],
                    ['name' => 'Mathematics', 'level' => 'Undergraduate', 'icon' => '📐', 'description' => 'Pure and applied mathematics with research opportunities.', 'duration' => '4 Years', 'seats' => 80],
                    ['name' => 'Psychology', 'level' => 'Undergraduate', 'icon' => '🧠', 'description' => 'Behavior, cognition, and mental health sciences.', 'duration' => '4 Years', 'seats' => 100],
                ],
            ],
            [
                'name' => 'School of Business',
                'icon' => '📊',
                'programs' => [
                    ['name' => 'Business Administration', 'level' => 'Undergraduate', 'icon' => '📊', 'description' => 'Leadership, management, and global business strategy.', 'duration' => '4 Years', 'seats' => 200],
                    ['name' => 'MBA Program', 'level' => 'Graduate', 'icon' => '💼', 'description' => 'Advanced business leadership for experienced professionals.', 'duration' => '2 Years', 'seats' => 80],
                    ['name' => 'Finance & Economics', 'level' => 'Undergraduate', 'icon' => '💰', 'description' => 'Financial markets, investment, and economic analysis.', 'duration' => '4 Years', 'seats' => 150],
                ],
            ],
            [
                'name' => 'College of Engineering',
                'icon' => '⚙️',
                'programs' => [
                    ['name' => 'Civil Engineering', 'level' => 'Undergraduate', 'icon' => '🏗', 'description' => 'Infrastructure design, construction, and environmental systems.', 'duration' => '4 Years', 'seats' => 90],
                    ['name' => 'Electrical Engineering', 'level' => 'Undergraduate', 'icon' => '⚡', 'description' => 'Electronics, power systems, and telecommunications.', 'duration' => '4 Years', 'seats' => 100],
                    ['name' => 'Data Science & AI', 'level' => 'Graduate', 'icon' => '🤖', 'description' => 'Machine learning, big data, and artificial intelligence.', 'duration' => '18 Months', 'seats' => 50],
                ],
            ],
        ];
    }

    public function index()
    {
        $colleges = $this->getColleges();
        return view('pages.academics', compact('colleges'));
    }

    public function undergraduate()
    {
        $colleges = $this->getColleges();
        return view('pages.academics', compact('colleges'));
    }

    public function graduate()
    {
        $colleges = $this->getColleges();
        return view('pages.academics', compact('colleges'));
    }

    public function research()
    {
        $colleges = $this->getColleges();
        return view('pages.academics', compact('colleges'));
    }
}