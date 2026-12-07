<?php

namespace App\Models;

use App\Enums\ApplicationStatus;
use App\Enums\PaymentMethod;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Application extends Model
{
    protected $fillable = [
        'course_id',
        'start_date',
        'payment_method',
        'status',
        'review',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'payment_method' => PaymentMethod::class,
            'status' => ApplicationStatus::class,
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function canBeReviewed(): bool
    {
        return $this->status === ApplicationStatus::Completed && $this->review === null;
    }
}
