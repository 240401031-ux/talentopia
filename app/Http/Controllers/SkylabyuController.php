<?php

namespace App\Http\Controllers;

use App\Models\SkylabyuProfile;
use Illuminate\Support\Str;
use Illuminate\View\View;

class SkylabyuController extends Controller
{
    /**
     * Display the Skylabyu community trust center profile page.
     */
    public function index(): View
    {
        $portfolios = SkylabyuProfile::query()
            ->where('section_type', 'portfolio')
            ->orderByDesc('is_featured')
            ->latest('id')
            ->get()
            ->map(function (SkylabyuProfile $item): SkylabyuProfile {
                $category = $item->subtitle
                    ? trim((string) Str::before($item->subtitle, '•'))
                    : 'Umum';

                $item->setAttribute('filter_category', $category !== '' ? $category : 'Umum');

                return $item;
            });

        $portfolioCategories = $portfolios
            ->pluck('filter_category')
            ->filter()
            ->unique()
            ->values();

        $mentors = SkylabyuProfile::query()
            ->where('section_type', 'mentor')
            ->orderByDesc('is_featured')
            ->latest('id')
            ->get();

        $events = SkylabyuProfile::query()
            ->where('section_type', 'event')
            ->orderBy('event_date')
            ->get();

        return view('skylabyu.index', compact(
            'portfolios',
            'portfolioCategories',
            'mentors',
            'events',
        ));
    }
}
