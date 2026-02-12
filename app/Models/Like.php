<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Like extends Model
{
    protected $fillable = ['user_id', 'post_id'];
    public function likes() { return $this->hasMany(Like::class); }
    public function user()
{
    return $this->belongsTo(User::class);
}
}
