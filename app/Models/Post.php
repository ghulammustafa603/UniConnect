<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasFactory;

    protected $primaryKey = 'post_id';
    const UPDATED_AT = null;

    protected $fillable = [
        'user_id',
        'content',
        'category',
        'replies_count',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    public function replies()
    {
        return $this->hasMany(Reply::class, 'post_id', 'post_id');
    }

    public function shortlists()
    {
        return $this->morphMany(Shortlist::class, 'shortlistable', 'shortlistable_type', 'shortlistable_id', 'post_id');
    }
}
