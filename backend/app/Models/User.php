<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasApiTokens,SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'username',
        'birth',
        'role',
        'phone',
        'description',
    ];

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

    public function racelaps()
    {
        return $this->hasMany(Racelap::class);
    }

    public function cars()
    {
        return $this->hasMany(Car::class);
    }

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    public function image() {
        return $this->hasOne(ProfilePicture::class);
    }

    protected static function booted()
    {
        static::deleting(function ($user) {
            if (!$user->isForceDeleting()) {
                $user->cars()->each(fn($car) => $car->delete());
                $user->comments()->each(fn($comment) => $comment->delete());
                $user->racelaps()->each(fn($lap) => $lap->delete());
                $user->image?->delete();
            }
        });
    }
}
