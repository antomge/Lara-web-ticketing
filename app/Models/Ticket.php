<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Ticket extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'priority',
        'status',
        'type',
        'estimated_hours',
        'spent_hours',
        'created_by',
        'assigned_to',
    ];

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function getRemainingHoursAttribute(): ?float
    {
        if ($this->estimated_hours === null) {
            return null;
        }

        return $this->estimated_hours - $this->spent_hours;
    }

    public function getBillableHoursAttribute(): float
    {
        return $this->type === 'facturable' ? $this->spent_hours : 0;
    }
}
