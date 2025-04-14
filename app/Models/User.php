<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Model;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'user_type', 'profile_picture', 'about', 'class_or_department',
    ];

    public function posts()
    {
        return $this->hasMany(Post::class);
    }
    public function hasRole($role)
    {
        return $this->user_type === $role;
    }

    public function bookmarks()
    {
        return $this->belongsToMany(Post::class, 'bookmarks', 'user_id', 'post_id')->withTimestamps();
    }

    public function likes()
    {
        return $this->belongsToMany(Post::class, 'likes');
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    public function receivedMessages()
    {
        return $this->hasMany(Message::class, 'receiver_id');
    }
}
