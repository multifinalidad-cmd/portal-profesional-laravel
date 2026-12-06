<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Certification extends Model
{
    use HasFactory;

    protected $fillable = [
        'profile_id',
        'name',
        'issuer',
        'description',
        'issued_on',
        'expires_on',
        'credential_url',
        'sort_order',
        'is_visible',
        'is_featured',
    ];

    protected function casts(): array
    {
        return [
            'issued_on' => 'date',
            'expires_on' => 'date',
            'sort_order' => 'integer',
            'is_visible' => 'boolean',
            'is_featured' => 'boolean',
        ];
    }

    public function profile(): BelongsTo
    {
        return $this->belongsTo(Profile::class);
    }
}
