<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ActivityRegistrationController extends Controller
{
    public function store(Request $request, Activity $activity): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'notes' => 'nullable|string|max:500',
        ], [
            'name.required' => 'Nama anggota wajib diisi.',
            'name.max' => 'Nama anggota maksimal 255 karakter.',
            'notes.max' => 'Catatan maksimal 500 karakter.',
        ]);

        DB::transaction(function () use ($activity, $validated): void {
            $lockedActivity = Activity::query()
                ->whereKey($activity->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            if (! $lockedActivity->is_registration_open) {
                throw ValidationException::withMessages([
                    'registration' => 'Pendaftaran kegiatan ini sudah ditutup atau kuotanya penuh.',
                ]);
            }

            $lockedActivity->registrations()->create($validated);
        });

        return redirect()
            ->route('activity.show', $activity->slug)
            ->with('registration_success', 'Pendaftaran berhasil! Sampai bertemu di kegiatan.');
    }
}
