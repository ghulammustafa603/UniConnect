<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Shortlist extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'shortlistable_id',
        'shortlistable_type',
    ];

    /**
     * Get the parent shortlistable model (University, Scholarship, or Post).
     */
    public function shortlistable()
    {
        return $this->morphTo();
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }
}
