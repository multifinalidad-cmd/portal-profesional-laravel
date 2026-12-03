<?php

namespace App\Models;

use App\Enums\ProjectType;
use App\Enums\QuoteStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuoteRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'company',
        'project_type',
        'budget',
        'message',
        'status',
        'internal_notes',
        'privacy_accepted_at',
    ];

    protected function casts(): array
    {
        return [
            'project_type' => ProjectType::class,
            'status' => QuoteStatus::class,
            'privacy_accepted_at' => 'datetime',
        ];
    }
}
