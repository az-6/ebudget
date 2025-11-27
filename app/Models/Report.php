<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Report extends Model
{
    use HasFactory;

    protected $table = 'report';

    protected $fillable = [
        'workprogram_id',
        'submission_id',
        'title',
        'description',
        'total_used',
        'report_date',
        'status',
        'approved_by',
        'approved_at',
    ];

    protected $casts = [
        'total_used' => 'double',
        'report_date' => 'date',
        'approved_at' => 'datetime',
    ];

    /**
     * Get the workprogram that owns this report
     */
    public function workprogram(): BelongsTo
    {
        return $this->belongsTo(Workprogram::class);
    }

    /**
     * Get the submission associated with this report
     */
    public function submission(): BelongsTo
    {
        return $this->belongsTo(Submission::class);
    }

    /**
     * Get the user who approved this report
     */
    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    /**
     * Scope untuk filter by status
     */
    public function scopeStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope untuk filter by workprogram
     */
    public function scopeWorkprogram($query, $workprogramId)
    {
        return $query->where('workprogram_id', $workprogramId);
    }
}
