<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Submission extends Model
{
    use HasFactory;

    protected $table = 'submission';

    protected $fillable = [
        'majelis_id',
        'submission_type_id',
        'workprogram_id',
        'title',
        'description',
        'requested_amount',
        'status',
        'approved_by',
        'rejected_by',
        'accepted_at',
        'rejected_at',
    ];

    protected $casts = [
        'requested_amount' => 'double',
        'accepted_at' => 'datetime',
        'rejected_at' => 'datetime',
    ];

    /**
     * Get the majelis that owns this submission
     */
    public function majelis(): BelongsTo
    {
        return $this->belongsTo(Majelis::class);
    }

    /**
     * Get the submission type
     */
    public function submissionType(): BelongsTo
    {
        return $this->belongsTo(SubmissionType::class);
    }

    /**
     * Get the workprogram associated with this submission
     */
    public function workprogram(): BelongsTo
    {
        return $this->belongsTo(Workprogram::class);
    }

    /**
     * Get the user who approved this submission
     */
    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    /**
     * Get the user who rejected this submission
     */
    public function rejecter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'rejected_by');
    }

    /**
     * Get all details of this submission
     */
    public function details(): HasMany
    {
        return $this->hasMany(SubmissionDetail::class);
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
