<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SubmissionType extends Model
{
    use HasFactory;

    protected $table = 'submission_type';

    protected $fillable = [
        'name',
        'description',
    ];

    /**
     * Get all submissions of this type
     */
    public function submissions(): HasMany
    {
        return $this->hasMany(Submission::class);
    }
}
