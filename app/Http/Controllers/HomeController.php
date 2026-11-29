<?php

namespace App\Http\Controllers;

use App\Models\CourseEvent;
use App\Models\Service;
use App\Models\SkylabyuProfile;
use App\Models\User;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Display the main Talentopia landing page.
     */
    public function index(): View
    {
        $highlights = SkylabyuProfile::query()
            ->whereIn('section_type', ['portfolio', 'mentor'])
            ->where('is_featured', true)
            ->orderByRaw("CASE section_type WHEN 'portfolio' THEN 1 WHEN 'mentor' THEN 2 ELSE 3 END")
            ->take(3)
            ->get();

        if ($highlights->count() < 3) {
            $highlights = SkylabyuProfile::query()
                ->whereIn('section_type', ['portfolio', 'mentor'])
                ->latest('id')
                ->take(3)
                ->get();
        }

        $stats = [
            'services_count' => Service::where('is_active', true)->count(),
            'talents_count' => User::whereIn('role', ['worker', 'booster'])->where('is_verified', true)->count(),
            'courses_count' => CourseEvent::where('is_open', true)->count(),
        ];

        return view('home', compact('highlights', 'stats'));
    }
}
