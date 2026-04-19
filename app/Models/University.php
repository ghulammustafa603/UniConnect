<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class University extends Model
{
    use HasFactory;

    protected $primaryKey = 'university_id';
    public $timestamps = false;

    protected $fillable = [
        'name',
        'country',
        'ranking',
        'programs',
        'website',
    ];

    public function scholarships()
    {
        return $this->hasMany(Scholarship::class, 'university_id', 'university_id');
    }

    public function shortlists()
    {
        return $this->morphMany(Shortlist::class, 'shortlistable', 'shortlistable_type', 'shortlistable_id', 'university_id');
    }
}
