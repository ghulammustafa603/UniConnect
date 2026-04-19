<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $primaryKey = 'user_id';

    protected $fillable = [
        'name',
        'email',
        'password_hash',
        'role',
        'country',
        'program_interest',
        'degree_level',
        'cgpa',
        'family_income',
        'university_id',
        'bio',
    ];

    protected $hidden = [
        'password_hash',
    ];

    public function getAuthPassword()
    {
        return $this->password_hash;
    }

    public function applications()
    {
        return $this->hasMany(Application::class, 'user_id', 'user_id');
    }

    public function posts()
    {
        return $this->hasMany(Post::class, 'user_id', 'user_id');
    }

    public function replies()
    {
        return $this->hasMany(Reply::class, 'user_id', 'user_id');
    }

    public function chatbotLogs()
    {
        return $this->hasMany(ChatbotLog::class, 'user_id', 'user_id');
    }

    public function shortlists()
    {
        return $this->hasMany(Shortlist::class, 'user_id', 'user_id');
    }

    public function hasShortlisted($model)
    {
        return $this->shortlists()
            ->where('shortlistable_id', $model->getKey())
            ->where('shortlistable_type', get_class($model))
            ->exists();
    }

    public function university()
    {
        return $this->belongsTo(University::class, 'university_id', 'university_id');
    }
}
