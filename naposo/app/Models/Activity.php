<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Activity extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'date',
        'time',
        'category',
        'color',
        'location',
        'description',
        'poster_path',
        'is_featured',
        'requires_registration',
        'max_participants',
        'registration_deadline',
    ];

    protected $casts = [
        'date' => 'date',
        'is_featured' => 'boolean',
        'requires_registration' => 'boolean',
        'registration_deadline' => 'datetime',
    ];

    public static function getCategoryOptions(): array
    {
        return [
            'ibadah' => ['label' => 'Ibadah', 'color' => '#1E6BFF', 'bg' => 'bg-blue-600', 'text' => 'text-blue-600', 'badge' => 'bg-blue-100 text-blue-800'],
            'latihan' => ['label' => 'Latihan', 'color' => '#10B981', 'bg' => 'bg-emerald-600', 'text' => 'text-emerald-600', 'badge' => 'bg-emerald-100 text-emerald-800'],
            'fellowship' => ['label' => 'Fellowship', 'color' => '#F59E0B', 'bg' => 'bg-amber-500', 'text' => 'text-amber-600', 'badge' => 'bg-amber-100 text-amber-800'],
            'pelayanan' => ['label' => 'Pelayanan', 'color' => '#8B5CF6', 'bg' => 'bg-purple-600', 'text' => 'text-purple-600', 'badge' => 'bg-purple-100 text-purple-800'],
            'rapat' => ['label' => 'Rapat', 'color' => '#EC4899', 'bg' => 'bg-pink-600', 'text' => 'text-pink-600', 'badge' => 'bg-pink-100 text-pink-800'],
            'khusus' => ['label' => 'Acara Khusus', 'color' => '#3CC8FF', 'bg' => 'bg-cyan-500', 'text' => 'text-cyan-600', 'badge' => 'bg-cyan-100 text-cyan-800'],
        ];
    }

    public function getCategoryMetaAttribute(): array
    {
        $options = self::getCategoryOptions();
        $key = strtolower($this->category ?? 'ibadah');
        return $options[$key] ?? ['label' => ucfirst($this->category ?? 'Kegiatan'), 'color' => '#1E6BFF', 'bg' => 'bg-blue-600', 'text' => 'text-blue-600', 'badge' => 'bg-blue-100 text-blue-800'];
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($activity) {
            if (empty($activity->slug)) {
                $activity->slug = static::uniqueSlug($activity);
            }
        });

        static::updating(function ($activity) {
            if ($activity->isDirty('title')) {
                $activity->slug = static::uniqueSlug($activity);
            }
        });
    }

    private static function uniqueSlug(self $activity): string
    {
        $originalSlug = Str::slug($activity->title) ?: 'activity';
        $slug = $originalSlug;
        $count = 1;

        while (static::where('slug', $slug)
            ->where('id', '!=', $activity->id ?? 0)
            ->exists()) {
            $slug = $originalSlug . '-' . $count++;
        }

        return $slug;
    }

    public function getFormattedDateAttribute(): string
    {
        return $this->date ? $this->date->locale('id')->isoFormat('dddd, D MMMM Y') : '-';
    }

    public function getShortDateAttribute(): string
    {
        return $this->date ? $this->date->locale('id')->isoFormat('D MMM Y') : '-';
    }

    public function getDayNumberAttribute(): string
    {
        return $this->date ? $this->date->format('d') : '01';
    }

    public function getMonthNameShortAttribute(): string
    {
        return $this->date ? strtoupper($this->date->locale('id')->isoFormat('MMM')) : 'BLN';
    }

    public function getMonthYearAttribute(): string
    {
        return $this->date ? $this->date->locale('id')->isoFormat('MMMM Y') : '';
    }

    public function getStatusAttribute(): string
    {
        if (!$this->date) return 'past';
        $today = now()->format('Y-m-d');
        $actDate = $this->date->format('Y-m-d');

        if ($actDate === $today) {
            return 'today';
        }
        return $actDate > $today ? 'upcoming' : 'past';
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'today' => 'Hari Ini',
            'upcoming' => 'Akan Datang',
            default => 'Selesai',
        };
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'today' => 'bg-emerald-500 text-white shadow-emerald-500/30',
            'upcoming' => 'bg-blue-600 text-white shadow-blue-600/30',
            default => 'bg-slate-600/80 text-white shadow-slate-600/20',
        };
    }

    public function getGoogleCalendarUrlAttribute(): string
    {
        $title = urlencode($this->title);
        $details = urlencode($this->description ?? $this->title);
        $location = urlencode($this->location ?? 'HKBP Ekklesia');

        $dateStr = $this->date ? $this->date->format('Ymd') : date('Ymd');
        $timeStr = '190000';
        if ($this->time && preg_match('/(\d{1,2})[:.](\d{2})/', $this->time, $m)) {
            $timeStr = sprintf('%02d%02d00', (int)$m[1], (int)$m[2]);
        }
        $start = $dateStr . 'T' . $timeStr;
        $hour = (int)substr($timeStr, 0, 2) + 2;
        $end = $dateStr . 'T' . sprintf('%02d%s', min(23, $hour), substr($timeStr, 2));

        return "https://calendar.google.com/calendar/render?action=TEMPLATE&text={$title}&dates={$start}/{$end}&details={$details}&location={$location}";
    }

    public function getGoogleMapsUrlAttribute(): string
    {
        return "https://www.google.com/maps/search/?api=1&query=" . urlencode($this->location ?? 'HKBP Ekklesia');
    }

    public function galleryPhotos(): HasMany
    {
        return $this->hasMany(GalleryPhoto::class);
    }

    public function registrations(): HasMany
    {
        return $this->hasMany(ActivityRegistration::class);
    }

    public function getRegistrationCountAttribute(): int
    {
        if (array_key_exists('confirmed_registrations_count', $this->attributes)) {
            return (int) $this->attributes['confirmed_registrations_count'];
        }

        return $this->registrations()->where('status', 'confirmed')->count();
    }

    public function getIsRegistrationOpenAttribute(): bool
    {
        if (!$this->requires_registration || ($this->date && $this->date->isBefore(today()))) {
            return false;
        }

        if ($this->registration_deadline && now()->greaterThanOrEqualTo($this->registration_deadline)) {
            return false;
        }

        if ($this->max_participants && $this->registration_count >= $this->max_participants) {
            return false;
        }

        return true;
    }
}
