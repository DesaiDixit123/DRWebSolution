<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Carbon\Carbon;

class Project extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'client_id',
        'service_id',
        'name',
        'description',
        'status',
        'start_date',
        'end_date',
        'budget',
        'file_path',
        'notes',
        'technologies',
        'feedback',
        'created_by',
        'updated_by'
    ];

    // Relationships
    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function service()
    {
        return $this->belongsTo(Services::class, 'service_id');
    }

    public function payments()
    {
        return $this->hasMany(ProjectPayment::class);
    }

    // Accessors & Scopes
    public function getPendingAmountAttribute(): float
    {
        $budget = (float) ($this->budget ?? 0);
        $received = (float) $this->payments()->sum('amount');
        return max($budget - $received, 0);
    }

    public function getReceivedAmountAttribute(): float
    {
        return (float) $this->payments()->sum('amount');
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
