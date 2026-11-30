<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Enrollment extends Model
{
    use HasFactory;

    protected $fillable = [
        'enrollment_no',
        'student_id',
        'course_id',
        'status',
        'total_fee',
        'admin_remarks',
        'test_date',
        'test_result',
        'test_remarks',
        'licence_number',
        'licence_issue_date',
        'licence_status',
    ];

    protected function casts(): array
    {
        return [
            'total_fee' => 'decimal:2',
            'test_date' => 'date',
            'licence_issue_date' => 'date',
        ];
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function lessons(): HasMany
    {
        return $this->hasMany(Lesson::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function getAmountPaidAttribute(): float
    {
        return (float) $this->payments()->sum('amount');
    }

    public function getBalanceAttribute(): float
    {
        return max(0, round((float) $this->total_fee - $this->amount_paid, 2));
    }

    public function isClosed(): bool
    {
        return in_array($this->status, ['Completed', 'Cancelled'], true);
    }

    public function allowedNextStatuses(): array
    {
        return match ($this->status) {
            'Pending' => ['Pending', 'In Training', 'Cancelled'],
            'In Training' => ['In Training', 'Test Scheduled', 'Cancelled'],
            'Test Scheduled' => ['Test Scheduled', 'Completed', 'In Training', 'Cancelled'],
            default => [$this->status],
        };
    }
}
