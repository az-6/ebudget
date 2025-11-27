<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SubmissionDetail extends Model
{
    use HasFactory;

    protected $table = 'submission_detail';

    protected $fillable = [
        'submission_id',
        'item_name',
        'unit',
        'quantity',
        'unit_price',
        'notes',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'unit_price' => 'double',
    ];

    /**
     * Get the submission that owns this detail
     */
    public function submission(): BelongsTo
    {
        return $this->belongsTo(Submission::class);
    }

    /**
     * Get total price (calculated)
     */
    public function getTotalPriceAttribute()
    {
        return $this->quantity * $this->unit_price;
    }
}
