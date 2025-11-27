<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MajelisMember extends Model
{
    use HasFactory;

    protected $table = 'majelis_member';

    protected $fillable = [
        'user_id',
        'majelis_id',
        'position',
        'joined_at',
    ];

    protected $casts = [
        'joined_at' => 'date',
    ];

    /**
     * Get the user that owns this membership
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the majelis that owns this membership
     */
    public function majelis(): BelongsTo
    {
        return $this->belongsTo(Majelis::class);
    }
}
