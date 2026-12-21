<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class BoardMember extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'position',
        'photo_path',
        'sort_order',
        'period',
        'unit',
        'favorite_quote',
        'vision',
        'mission',
        'programs',
    ];

    protected $casts = [
        'sort_order' => 'integer',
    ];

    protected static function boot()
    {
        parent::boot();

        // Auto-generate slug when creating
        static::creating(function ($member) {
            if (empty($member->slug)) {
                $member->slug = Str::slug($member->name);
                
                // Ensure unique slug
                $count = 1;
                $originalSlug = $member->slug;
                while (static::where('slug', $member->slug)->exists()) {
                    $member->slug = $originalSlug . '-' . $count;
                    $count++;
                }
            }
        });

        // Update slug when name changes
        static::updating(function ($member) {
            if ($member->isDirty('name')) {
                $member->slug = Str::slug($member->name);
                
                // Ensure unique slug
                $count = 1;
                $originalSlug = $member->slug;
                while (static::where('slug', $member->slug)->where('id', '!=', $member->id)->exists()) {
                    $member->slug = $originalSlug . '-' . $count;
                    $count++;
                }
            }
        });
    }
}
