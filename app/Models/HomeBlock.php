<?php

namespace App\Models;

use App\Enums\HomeBlockSection;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HomeBlock extends Model
{
    use HasFactory;

    protected $fillable = [
        'section',
        'title',
        'description',
        'sort_order',
        'is_visible',
    ];

    protected function casts(): array
    {
        return [
            'section' => HomeBlockSection::class,
            'is_visible' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function scopeVisible(Builder $query): Builder
    {
        return $query->where('is_visible', true);
    }

    public function scopeOfSection(Builder $query, HomeBlockSection $section): Builder
    {
        return $query->where('section', $section->value);
    }
}
