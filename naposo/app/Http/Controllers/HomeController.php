<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\BoardMember;
use App\Models\Setting;

class HomeController extends Controller
{
    public function index()
    {
        $featuredActivities = Activity::where('is_featured', true)
            ->orderBy('date')
            ->take(4)
            ->get();

        $nextActivity = Activity::where('date', '>=', now())
            ->orderBy('date')
            ->first();

        return view('home', compact('featuredActivities', 'nextActivity'));
    }

    public function about()
    {
        $boardMembers = BoardMember::where('period', '2026-2028')
            ->orderBy('sort_order')
            ->get();

        return view('about', compact('boardMembers'));
    }

    public function activities()
    {
        $activities = Activity::orderBy('date', 'desc')->paginate(12);

        return view('activities', compact('activities'));
    }
}
