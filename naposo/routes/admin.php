<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;

$adminPath = env('ADMIN_PATH', 'panel-naposo2026');

// Login Routes (No Auth Required)
Route::prefix($adminPath)->group(function () {
    Route::get('/login', function () {
        if (auth()->check()) {
            return redirect()->route('admin.dashboard');
        }
        return view('admin.login');
    })->name('admin.login');

    Route::post('/login', function (Request $request) {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Throttle login attempts
        $key = 'login_attempts_' . $request->ip();
        $attempts = cache()->get($key, 0);
        
        if ($attempts >= 5) {
            return back()->withErrors([
                'email' => 'Terlalu banyak percobaan login. Coba lagi dalam 1 menit.',
            ])->withInput();
        }

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials, $request->filled('remember'))) {
            $request->session()->regenerate();
            cache()->forget($key);
            return redirect()->intended(route('admin.dashboard'));
        }

        // Increment failed attempts
        cache()->put($key, $attempts + 1, now()->addMinute());

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->withInput();
    })->name('admin.login.post');

    Route::post('/logout', function (Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home');
    })->name('admin.logout');
});

// Protected Admin Routes
Route::prefix($adminPath)->middleware(['admin.auth'])->group(function () {
    // Dashboard
    Route::get('/', function () {
        $visitorsToday = \Illuminate\Support\Facades\DB::table('visitor_logs')
            ->whereDate('visit_date', today())
            ->count();
        $visitorsTotal = \Illuminate\Support\Facades\DB::table('visitor_logs')->count();
        $joinClicks = \Illuminate\Support\Facades\DB::table('join_clicks')->count();
        $topActivities = \App\Models\Activity::where('view_count', '>', 0)
            ->orderByDesc('view_count')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('visitorsToday', 'visitorsTotal', 'joinClicks', 'topActivities'));
    })->name('admin.dashboard');

    Route::get('/dinding-doa', function () {
        $prayerRequests = \App\Models\PrayerRequest::latest()->paginate(20);
        return view('admin.prayers.index', compact('prayerRequests'));
    })->name('admin.prayers.index');

    Route::patch('/dinding-doa/{prayerRequest}/setujui', function (\App\Models\PrayerRequest $prayerRequest) {
        $prayerRequest->update(['is_approved' => true]);
        return back()->with('success', 'Pokok doa disetujui dan ditampilkan.');
    })->name('admin.prayers.approve');

    Route::delete('/dinding-doa/{prayerRequest}', function (\App\Models\PrayerRequest $prayerRequest) {
        $prayerRequest->delete();
        return back()->with('success', 'Pokok doa dihapus.');
    })->name('admin.prayers.destroy');

    Route::get('/ulang-tahun', function () {
        $birthdayMembers = \App\Models\BirthdayMember::orderBy('birth_date')->paginate(20);
        return view('admin.birthdays.index', compact('birthdayMembers'));
    })->name('admin.birthdays.index');

    Route::post('/ulang-tahun', function (Request $request) {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'birth_date' => 'required|date|before_or_equal:today',
        ]);
        \App\Models\BirthdayMember::create($validated);

        return back()->with('success', 'Data ulang tahun berhasil ditambahkan.');
    })->name('admin.birthdays.store');

    Route::patch('/ulang-tahun/{birthdayMember}', function (Request $request, \App\Models\BirthdayMember $birthdayMember) {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'birth_date' => 'required|date|before_or_equal:today',
        ]);
        $birthdayMember->update($validated);

        return back()->with('success', 'Data ulang tahun berhasil diperbarui.');
    })->name('admin.birthdays.update');

    Route::delete('/ulang-tahun/{birthdayMember}', function (\App\Models\BirthdayMember $birthdayMember) {
        $birthdayMember->delete();
        return back()->with('success', 'Data ulang tahun berhasil dihapus.');
    })->name('admin.birthdays.destroy');

    // Gallery Routes (Priority - Full CRUD)
    Route::get('/galeri', function () {
        $photos = \App\Models\GalleryPhoto::with('activity')
            ->orderBy('taken_at', 'desc')
            ->paginate(12);
        return view('admin.gallery.index', compact('photos'));
    })->name('admin.gallery.index');

    Route::get('/galeri/create', function () {
        $activities = \App\Models\Activity::orderBy('date', 'desc')->get();
        return view('admin.gallery.create', compact('activities'));
    })->name('admin.gallery.create');

    Route::post('/galeri', function (\App\Http\Requests\StoreGalleryPhotoRequest $request) {
        $validated = $request->validated();
        
        // Upload image
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $filename = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            $path = $image->storeAs('gallery', $filename, 'public');
            $validated['image_path'] = $path;
        }
        
        \App\Models\GalleryPhoto::create($validated);
        
        return redirect()->route('admin.gallery.index')
            ->with('success', 'Foto berhasil ditambahkan ke galeri!');
    })->name('admin.gallery.store');

    Route::delete('/galeri/{photo}', function (\App\Models\GalleryPhoto $photo) {
        // Delete physical file
        if ($photo->image_path && \Storage::disk('public')->exists($photo->image_path)) {
            \Storage::disk('public')->delete($photo->image_path);
        }
        
        $photo->delete();
        
        return redirect()->route('admin.gallery.index')
            ->with('success', 'Foto berhasil dihapus dari galeri!');
    })->name('admin.gallery.destroy');

    // Calendar Management Route (Tandai & Kelola Kegiatan Kalender)
    Route::get('/kalender', function () {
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
        return view('admin.calendar.index', compact('activities', 'calendarEvents'));
    })->name('admin.calendar.index');

    // Activities Routes (Full CRUD)
    Route::get('/kegiatan', function () {
        $activities = \App\Models\Activity::withCount(['registrations as confirmed_registrations_count' => function ($query) {
            $query->where('status', 'confirmed');
        }])->orderBy('date', 'desc')->paginate(10);
        return view('admin.activities.index', compact('activities'));
    })->name('admin.activities.index');

    Route::get('/kegiatan/{activity}/peserta', function (\App\Models\Activity $activity) {
        $registrations = $activity->registrations()
            ->where('status', 'confirmed')
            ->orderBy('created_at')
            ->paginate(20);

        return view('admin.activities.registrations', compact('activity', 'registrations'));
    })->name('admin.activities.registrations');

    Route::get('/kegiatan/create', function () {
        return view('admin.activities.create');
    })->name('admin.activities.create');

    Route::post('/kegiatan', function (\App\Http\Requests\StoreActivityRequest $request) {
        $validated = $request->validated();
        
        if ($request->hasFile('poster')) {
            $poster = $request->file('poster');
            $filename = time() . '_' . uniqid() . '.' . $poster->getClientOriginalExtension();
            $path = $poster->storeAs('posters', $filename, 'public');
            $validated['poster_path'] = $path;
        }
        
        $validated['is_featured'] = $request->has('is_featured');

        // Set default category and color if not provided
        $validated['category'] = $validated['category'] ?? 'ibadah';
        if (empty($validated['color'])) {
            $catOptions = \App\Models\Activity::getCategoryOptions();
            $validated['color'] = $catOptions[$validated['category']]['color'] ?? '#1E6BFF';
        }
        
        \App\Models\Activity::create($validated);

        if ($request->input('redirect_to') === 'calendar') {
            return redirect()->route('admin.calendar.index')
                ->with('success', 'Kegiatan berhasil ditandai di kalender!');
        }
        
        return redirect()->route('admin.activities.index')
            ->with('success', 'Kegiatan berhasil ditambahkan!');
    })->name('admin.activities.store');

    Route::get('/kegiatan/{activity}/edit', function (\App\Models\Activity $activity) {
        return view('admin.activities.edit', compact('activity'));
    })->name('admin.activities.edit');

    Route::put('/kegiatan/{activity}', function (\App\Http\Requests\StoreActivityRequest $request, \App\Models\Activity $activity) {
        $validated = $request->validated();
        
        if ($request->hasFile('poster')) {
            if ($activity->poster_path && \Storage::disk('public')->exists($activity->poster_path)) {
                \Storage::disk('public')->delete($activity->poster_path);
            }
            $poster = $request->file('poster');
            $filename = time() . '_' . uniqid() . '.' . $poster->getClientOriginalExtension();
            $path = $poster->storeAs('posters', $filename, 'public');
            $validated['poster_path'] = $path;
        }
        
        $validated['is_featured'] = $request->has('is_featured');

        $validated['category'] = $validated['category'] ?? $activity->category ?? 'ibadah';
        if (empty($validated['color'])) {
            $catOptions = \App\Models\Activity::getCategoryOptions();
            $validated['color'] = $catOptions[$validated['category']]['color'] ?? '#1E6BFF';
        }
        
        $activity->update($validated);

        if ($request->input('redirect_to') === 'calendar') {
            return redirect()->route('admin.calendar.index')
                ->with('success', 'Kegiatan di kalender berhasil diperbarui!');
        }
        
        return redirect()->route('admin.activities.index')
            ->with('success', 'Kegiatan berhasil diupdate!');
    })->name('admin.activities.update');

    Route::delete('/kegiatan/{activity}', function (\Illuminate\Http\Request $request, \App\Models\Activity $activity) {
        if ($activity->poster_path && \Storage::disk('public')->exists($activity->poster_path)) {
            \Storage::disk('public')->delete($activity->poster_path);
        }
        $activity->delete();

        if ($request->input('redirect_to') === 'calendar') {
            return redirect()->route('admin.calendar.index')
                ->with('success', 'Kegiatan berhasil dihapus dari kalender!');
        }
        
        return redirect()->route('admin.activities.index')
            ->with('success', 'Kegiatan berhasil dihapus!');
    })->name('admin.activities.destroy');

    // Board Members Routes (Full CRUD)
    Route::get('/pengurus', function () {
        $members = \App\Models\BoardMember::orderBy('sort_order')->get();
        return view('admin.board.index', compact('members'));
    })->name('admin.board.index');

    Route::get('/pengurus/create', function () {
        return view('admin.board.create');
    })->name('admin.board.create');

    Route::post('/pengurus', function (\App\Http\Requests\StoreBoardMemberRequest $request) {
        $validated = $request->validated();
        
        if ($request->hasFile('photo')) {
            $photo = $request->file('photo');
            $filename = time() . '_' . uniqid() . '.' . $photo->getClientOriginalExtension();
            $path = $photo->storeAs('board', $filename, 'public');
            $validated['photo_path'] = $path;
        }
        
        \App\Models\BoardMember::create($validated);
        
        return redirect()->route('admin.board.index')
            ->with('success', 'Pengurus berhasil ditambahkan!');
    })->name('admin.board.store');

    Route::get('/pengurus/{member}/edit', function (\App\Models\BoardMember $member) {
        return view('admin.board.edit', compact('member'));
    })->name('admin.board.edit');

    Route::put('/pengurus/{member}', function (\App\Http\Requests\StoreBoardMemberRequest $request, \App\Models\BoardMember $member) {
        $validated = $request->validated();
        
        if ($request->hasFile('photo')) {
            if ($member->photo_path && \Storage::disk('public')->exists($member->photo_path)) {
                \Storage::disk('public')->delete($member->photo_path);
            }
            $photo = $request->file('photo');
            $filename = time() . '_' . uniqid() . '.' . $photo->getClientOriginalExtension();
            $path = $photo->storeAs('board', $filename, 'public');
            $validated['photo_path'] = $path;
        }
        
        $member->update($validated);
        
        return redirect()->route('admin.board.index')
            ->with('success', 'Data pengurus berhasil diupdate!');
    })->name('admin.board.update');

    Route::delete('/pengurus/{member}', function (\App\Models\BoardMember $member) {
        if ($member->photo_path && \Storage::disk('public')->exists($member->photo_path)) {
            \Storage::disk('public')->delete($member->photo_path);
        }
        $member->delete();
        
        return redirect()->route('admin.board.index')
            ->with('success', 'Pengurus berhasil dihapus!');
    })->name('admin.board.destroy');

    // Messages Routes (View & Delete)
    Route::get('/pesan', function () {
        $messages = \App\Models\Message::orderBy('created_at', 'desc')->paginate(20);
        return view('admin.messages.index', compact('messages'));
    })->name('admin.messages.index');

    Route::post('/pesan/{message}/read', function (\App\Models\Message $message) {
        $message->update(['is_read' => true]);
        return back()->with('success', 'Pesan ditandai sudah dibaca.');
    })->name('admin.messages.read');

    Route::delete('/pesan/{message}', function (\App\Models\Message $message) {
        $message->delete();
        return redirect()->route('admin.messages.index')
            ->with('success', 'Pesan berhasil dihapus!');
    })->name('admin.messages.destroy');

    // Settings Routes (Edit only, no create/delete)
    Route::get('/pengaturan', function () {
        $settings = \App\Models\Setting::pluck('value', 'key')->toArray();
        return view('admin.settings.index', compact('settings'));
    })->name('admin.settings.index');

    Route::put('/pengaturan', function (Request $request) {
        $validated = $request->validate([
            'alamat' => 'required|string|max:500',
            'jadwal_ibadah' => 'required|string|max:100',
            'instagram' => 'required|string|max:100',
            'whatsapp' => 'required|string|max:20',
            'tagline' => 'required|string|max:255',
        ]);

        foreach ($validated as $key => $value) {
            \App\Models\Setting::set($key, $value);
        }

        \Cache::forget('settings');

        return back()->with('success', 'Pengaturan berhasil diupdate!');
    })->name('admin.settings.update');
});
