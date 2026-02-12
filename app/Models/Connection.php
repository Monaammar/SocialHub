<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Connection extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'friend_id', 'status'];

    // Relationship with the user who sent the request
    public function sender()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relationship with the user who received the request
    public function receiver()
    {
        return $this->belongsTo(User::class, 'friend_id');
    }
    /**
     * Define the inverse relationship to the User model.
     * Links the 'user_id' in the connections table to the 'id' in the users table.
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
