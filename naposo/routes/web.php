<?php

use Illuminate\Support\Facades\Route;

// Public Routes
Route::get('/', function () {
    $activities = \App\Models\Activity::orderBy('date', 'asc')->get();
    $calendarEvents = $activities->map(function ($act) {
        $meta = $act->category_meta;
        return [
            'id' => $act->id,
            'title' => $act->title,
            'slug' => $act->slug,
            'date' => $act->date->format('Y-m-d'),
            'day' => (int) $act->date->format('j'),
            'month' => (int) $act->date->format('n') - 1,
            'year' => (int) $act->date->format('Y'),
            'time' => $act->time ?? '19:00 WIB',
            'location' => $act->location,
            'category' => $act->category ?? 'ibadah',
            'category_label' => $meta['label'],
            'color' => $act->color ?? $meta['color'],
            'description' => $act->description ?? '',
            'is_featured' => (bool) $act->is_featured,
            'poster_url' => $act->poster_path ? \Storage::url($act->poster_path) : null,
        ];
    });
    $birthdays = \App\Models\BirthdayMember::query()
        ->whereMonth('birth_date', now()->month)
        ->get()
        ->sortBy(fn ($member) => $member->birth_date->format('d-m'))
        ->values();
    $prayerRequests = \App\Models\PrayerRequest::where('is_approved', true)
        ->latest()
        ->get();

    return view('home', compact('activities', 'calendarEvents', 'birthdays', 'prayerRequests'));
})->name('home');

Route::get('/api/kegiatan-kalender', function () {
    $activities = \App\Models\Activity::orderBy('date', 'asc')->get()->map(function ($act) {
        $meta = $act->category_meta;
        return [
            'id' => $act->id,
            'title' => $act->title,
            'slug' => $act->slug,
            'date' => $act->date->format('Y-m-d'),
            'day' => (int) $act->date->format('j'),
            'month' => (int) $act->date->format('n'),
            'year' => (int) $act->date->format('Y'),
            'time' => $act->time ?? '19:00 WIB',
            'location' => $act->location,
            'category' => $act->category ?? 'ibadah',
            'category_label' => $meta['label'],
            'color' => $act->color ?? $meta['color'],
            'description' => $act->description ?? '',
            'is_featured' => (bool) $act->is_featured,
            'poster_url' => $act->poster_path ? \Storage::url($act->poster_path) : null,
        ];
    });
    return response()->json($activities);
})->name('api.activities.calendar');

Route::get('/tentang-kami', function () {
    return view('about');
})->name('about');

// BPH Detail Route
Route::get('/pengurus/{slug}', function ($slug) {
    $member = \App\Models\BoardMember::where('slug', $slug)->firstOrFail();
    return view('board-member-detail', compact('member'));
})->name('board.detail');

Route::get('/kegiatan', function () {
    $activities = \App\Models\Activity::withCount(['registrations as confirmed_registrations_count' => function ($query) {
        $query->where('status', 'confirmed');
    }])->orderBy('date', 'desc')->get();
    
    // Nearest upcoming activity or featured activity for top showcase banner
    $today = now()->format('Y-m-d');
    $featuredActivity = \App\Models\Activity::where('date', '>=', $today)
        ->withCount(['registrations as confirmed_registrations_count' => function ($query) {
            $query->where('status', 'confirmed');
        }])
        ->orderBy('is_featured', 'desc')
        ->orderBy('date', 'asc')
        ->first();
        
    if (!$featuredActivity) {
        $featuredActivity = \App\Models\Activity::withCount(['registrations as confirmed_registrations_count' => function ($query) {
            $query->where('status', 'confirmed');
        }])->orderBy('date', 'desc')->first();
    }
    
    $categories = \App\Models\Activity::getCategoryOptions();
    $categoryCounts = [];
    foreach ($categories as $key => $meta) {
        $categoryCounts[$key] = \App\Models\Activity::where('category', $key)->count();
    }
    $totalActivities = $activities->count();
    $upcomingCount = \App\Models\Activity::where('date', '>=', $today)->count();
    $pastCount = \App\Models\Activity::where('date', '<', $today)->count();

    $itemsForFilter = $activities->map(function ($a) {
        return [
            'id' => $a->id,
            'category' => $a->category ?? 'ibadah',
            'status' => $a->status,
            'text' => strtolower($a->title . ' ' . ($a->description ?? '') . ' ' . ($a->location ?? '')),
        ];
    });

    return view('activities', compact(
        'activities',
        'featuredActivity',
        'categories',
        'categoryCounts',
        'totalActivities',
        'upcomingCount',
        'pastCount',
        'itemsForFilter'
    ));
})->name('activities');

// Activity Detail Route
Route::get('/kegiatan/{slug}', function ($slug) {
    $activity = \App\Models\Activity::with('galleryPhotos')
        ->withCount(['registrations as confirmed_registrations_count' => function ($query) {
            $query->where('status', 'confirmed');
        }])
        ->where('slug', $slug)
        ->firstOrFail();

    $activity->increment('view_count');
    
    $relatedActivities = \App\Models\Activity::where('id', '!=', $activity->id)
        ->where(function ($q) use ($activity) {
            $q->where('category', $activity->category)
              ->orWhere('date', '>=', now()->format('Y-m-d'));
        })
        ->orderBy('date', 'asc')
        ->take(3)
        ->get();

    if ($relatedActivities->count() < 3) {
        $extra = \App\Models\Activity::where('id', '!=', $activity->id)
            ->whereNotIn('id', $relatedActivities->pluck('id'))
            ->orderBy('date', 'desc')
            ->take(3 - $relatedActivities->count())
            ->get();
        $relatedActivities = $relatedActivities->concat($extra);
    }

    return view('activity-detail', compact('activity', 'relatedActivities'));
})->name('activity.show');

Route::post('/pokok-doa', function (\Illuminate\Http\Request $request) {
    $validated = $request->validate([
        'body' => 'required|string|min:5|max:2000',
        'name' => 'nullable|required_unless:is_anonymous,1|string|max:100',
        'is_anonymous' => 'nullable|boolean',
    ]);

    \App\Models\PrayerRequest::create([
        'body' => $validated['body'],
        'name' => $request->boolean('is_anonymous') ? null : ($validated['name'] ?? null),
        'is_anonymous' => $request->boolean('is_anonymous'),
    ]);

    return redirect()->to(route('home') . '#dinding-doa')
        ->with('success', 'Pokok doa terkirim dan menunggu persetujuan pengurus.');
})->middleware('throttle:5,1')->name('prayers.store');

Route::post('/pokok-doa/{prayerRequest}/doakan', function (\App\Models\PrayerRequest $prayerRequest, \Illuminate\Http\Request $request) {
    abort_unless($prayerRequest->is_approved, 404);

    $prayedIds = $request->session()->get('prayed_request_ids', []);
    if (!in_array($prayerRequest->id, $prayedIds, true)) {
        $prayerRequest->increment('prayed_count');
        $prayedIds[] = $prayerRequest->id;
        $request->session()->put('prayed_request_ids', $prayedIds);
    }

    return redirect()->to(route('home') . '#dinding-doa')
        ->with('success', 'Terima kasih sudah mendoakan.');
})->name('prayers.pray');

Route::get('/gabung', function () {
    \Illuminate\Support\Facades\DB::table('join_clicks')->insert([
        'clicked_at' => now(),
    ]);

    return redirect()->to(route('contact') . '#join');
})->name('join.click');

Route::post('/kegiatan/{activity}/daftar', [\App\Http\Controllers\ActivityRegistrationController::class, 'store'])
    ->name('activity.register');

Route::get('/galeri', function () {
    return view('gallery');
})->name('gallery');

Route::get('/kontak', function () {
    return view('contact');
})->name('contact');

Route::post('/kontak', function () {
    $validated = request()->validate([
        'name' => 'required|string|max:255',
        'whatsapp' => 'required|string|max:20',
        'body' => 'nullable|string|max:1000',
    ]);
    
    \App\Models\Message::create($validated);
    
    return back()->with('success', 'Pesan Anda telah terkirim!');
})->name('contact.store');
