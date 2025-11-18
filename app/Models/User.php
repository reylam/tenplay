<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $guarded = [];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function game_matchs()
    {
        return $this->hasMany(GameMatch::class);
    }

    public function profile()
    {
        return $this->hasOne(Profile::class);
    }

    // add_id -> accept_id ('status accepted')
    public function friends()
    {
        return $this->belongsToMany(User::class, 'friends', 'add_id', 'accept_id')
            ->wherePivot('status', 'accepted')
            ->withTimestamps();
    }

    // Pengirim request friend
    public function sentRequests()
    {
        return $this->belongsToMany(User::class, 'friends', 'add_id', 'accept_id')
            ->wherePivot('status', 'requested')
            ->withTimestamps();
    }

    // Get all the pending friend requests that the user has received
    public function receivedRequests()
    {
        return $this->belongsToMany(User::class, 'friends', 'accept_id', 'add_id')
            ->wherePivot('status', 'requested')
            ->withTimestamps();
    }

    public function isFriendWith(User $user)
    {
        return $this->friends()->where('accept_id', $user->id)->exists() ||
        $this->friends()->where('add_id', $user->id)->exists();
    }

    public function hasSentRequest(User $user)
    {
        return $this->sentRequests()->where('accept_id', $user->id)->exists();
    }

    public function hasReceivedRequest(User $user)
    {
        return $this->receivedRequests()->where('add_id', $user->id)->exists();
    }
}
