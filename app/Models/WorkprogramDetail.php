<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WorkprogramDetail extends Model
{
    use HasFactory;

    protected $table = 'workprogram_detail';

    protected $fillable = [
        'workprogram_id',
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
     * Get the workprogram that owns this detail
     */
    public function workprogram(): BelongsTo
    {
        return $this->belongsTo(Workprogram::class);
    }

    /**
     * Get total price (calculated)
     */
    public function getTotalPriceAttribute()
    {
        return $this->quantity * $this->unit_price;
    }
}
