<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Workprogram extends Model
{
    use HasFactory;

    protected $table = 'workprogram';

    protected $fillable = [
        'majelis_id',
        'code',
        'title',
        'description',
        'objective',
        'budget',
        'start_date',
        'end_date',
        'implementation_date',
        'status',
        'approved_by',
        'approved_at',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'implementation_date' => 'date',
        'budget' => 'double',
        'approved_at' => 'datetime',
    ];

    /**
     * Get the majelis that owns this workprogram
     */
    public function majelis(): BelongsTo
    {
        return $this->belongsTo(Majelis::class);
    }

    /**
     * Get all details of this workprogram
     */
    public function details(): HasMany
    {
        return $this->hasMany(WorkprogramDetail::class);
    }

    /**
     * Get all submissions for this workprogram
     */
    public function submissions(): HasMany
    {
        return $this->hasMany(Submission::class);
    }

    /**
     * Get all reports for this workprogram
     */
    public function reports(): HasMany
    {
        return $this->hasMany(Report::class);
    }

    /**
     * Scope untuk filter by status
     */
    public function scopeStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope untuk filter by majelis
     */
    public function scopeMajelis($query, $majelisId)
    {
        return $query->where('majelis_id', $majelisId);
    }
}
