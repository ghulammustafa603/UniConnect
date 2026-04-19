<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Scholarship extends Model
{
    use HasFactory;

    protected $primaryKey = 'scholarship_id';
    const UPDATED_AT = null; // Only created_at is needed typically, but we can set default timestamps

    protected $fillable = [
        'university_id',
        'title',
        'amount',
        'degree_level',
        'eligibility_criteria',
        'deadline',
        'source',
    ];

    public function university()
    {
        return $this->belongsTo(University::class, 'university_id', 'university_id');
    }

    public function applications()
    {
        return $this->hasMany(Application::class, 'scholarship_id', 'scholarship_id');
    }

    public function shortlists()
    {
        return $this->morphMany(Shortlist::class, 'shortlistable', 'shortlistable_type', 'shortlistable_id', 'scholarship_id');
    }
}
