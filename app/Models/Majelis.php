<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Workprogram;

class Majelis extends Model
{
    use HasFactory;

    protected $table = 'majelis';

    protected $fillable = [
        'name',
        'code',
        'description',
    ];

    /**
     * Get all members of this majelis
     */
    public function members(): HasMany
    {
        return $this->hasMany(MajelisMember::class);
    }

    /**
     * Get all work programs of this majelis
     */
    public function workprograms(): HasMany
    {
        return $this->hasMany(Workprogram::class);
    }

    /**
     * Get count of members
     */
    public function getMemberCountAttribute(): int
    {
        return $this->members()->count();
    }
}
