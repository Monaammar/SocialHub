<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Laravel\Jetstream\HasProfilePhoto;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens;

    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory;
    use HasProfilePhoto;
    use Notifiable;
    use TwoFactorAuthenticatable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'bio',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_recovery_codes',
        'two_factor_secret',
    ];

    /**
     * The accessors to append to the model's array form.
     *
     * @var array<int, string>
     */
    protected $appends = [
        'profile_photo_url',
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
    public function posts()
    {
        return $this->hasMany(Post::class);
    }

    // تعريف علاقة المستخدم بالإعجابات التي قام بها
    public function likes()
    {
        return $this->hasMany(Like::class);
    }
    /**
 * Get all accepted friends of the user.
 */
public function friends()
{
    // Get connections where user is the sender
    $friendsOfUser = \App\Models\Connection::where('user_id', $this->id)
        ->where('status', 'accepted')
        ->pluck('friend_id');

    // Get connections where user is the receiver
    $friendsOfFriend = \App\Models\Connection::where('friend_id', $this->id)
        ->where('status', 'accepted')
        ->pluck('user_id');

    // Merge IDs and get user records
    $allFriendIds = $friendsOfUser->merge($friendsOfFriend);

    return \App\Models\User::whereIn('id', $allFriendIds)->get();
}
}
