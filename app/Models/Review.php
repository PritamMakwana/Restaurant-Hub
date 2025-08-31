<?php

namespace App\Models;

use App\Models\Restaurant;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;
    protected $guarded = [];

    /**
     * Get Restaurant
     */

    public function restaurant()
    {
        return $this->belongsTo(Restaurant::class);
    }

    /**
     * Get User
     */

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Review Replies
     */

    public function reviewReply()
    {
        return $this->hasMany(ReviewReply::class);
    }

    /**
     * Review Reaction
     */

    public function reviewReaction()
    {
        return $this->hasMany(ReviewReaction::class);
    }
}
