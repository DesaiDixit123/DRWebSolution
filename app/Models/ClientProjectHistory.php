<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class ClientProjectHistory extends Model
{
    protected $fillable = [
        'client_id',
        'project_name',
        'project_description',
        'start_date',
        'end_date',
        'status',
        'budget',
        'amount_received',
        'assigned_team',
        'technologies_used', // if you switch to a foreign key, adjust accordingly
        'feedback'
    ];

    /**
     * Relationships
     */
    public function client()
    {
        return $this->belongsTo(Client::class, 'client_id');
    }

    // If you have a separate technologies table and FK like technology_id in this model:
    public function technology()
    {
        return $this->belongsTo(Technology::class, 'technology_id');
    }

    public function payments()
    {
        return $this->hasMany(ProjectPayment::class, 'project_id');
    }

    public function updates()
    {
        return $this->hasMany(ProjectUpdate::class, 'project_id');
    }

    /**
     * Query scope to include financial aggregates
     */
    public function scopeWithFinancials($query)
    {
        return $query->withSum('payments as payments_sum_amount', 'amount');
    }

    /**
     * Accessors
     */
    public function getPendingAmountAttribute(): float
    {
        $budget   = (float) ($this->budget ?? 0);
        $received = (float) ($this->payments_sum_amount ?? 0);
        return max($budget - $received, 0);
    }

    public function getProgressPercentAttribute(): int
    {
        $last = $this->updates()->latest()->first();
        if ($this->status === 'Completed') {
            return 100;
        }
        return $last?->progress_percent ?? 0;
    }

    public function getDaysLeftAttribute(): ?int
    {
        if (!$this->end_date) {
            return null;
        }
        return Carbon::now()->diffInDays(Carbon::parse($this->end_date), false);
    }

    public function getIsOverdueAttribute(): bool
    {
        return $this->end_date && now()->gt(Carbon::parse($this->end_date)) && $this->status !== 'Completed';
    }
}
