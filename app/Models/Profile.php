<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Profile extends Model
{
    use HasFactory;

    protected $fillable = [
        'full_name',
        'headline',
        'bio',
        'location',
        'availability',
        'photo_media_id',
        'cv_media_id',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
        ];
    }

    public static function current(): ?self
    {
        return static::query()->with(['photo', 'cv'])->first();
    }

    public function photo(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'photo_media_id');
    }

    public function cv(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'cv_media_id');
    }

    public function experiences(): HasMany
    {
        return $this->hasMany(Experience::class)->orderByDesc('started_on')->orderByDesc('id');
    }

    public function education(): HasMany
    {
        return $this->hasMany(Education::class)
            ->orderByRaw('COALESCE(ended_on, started_on) DESC')
            ->orderBy('sort_order');
    }

    public function certifications(): HasMany
    {
        return $this->hasMany(Certification::class)
            ->orderByDesc('issued_on')
            ->orderBy('sort_order');
    }

    public function skills(): HasMany
    {
        return $this->hasMany(Skill::class)->orderBy('sort_order')->orderBy('name');
    }

    public function isPubliclyVisible(): bool
    {
        return $this->is_published
            && filled($this->full_name)
            && (filled($this->headline) || filled($this->bio));
    }
}
