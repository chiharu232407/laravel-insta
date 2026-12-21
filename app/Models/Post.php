<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\SoftDeletes;


class Post extends Model
{
    use  SoftDeletes;

    // a post belongs to a user
    // to get the owner of a post
    // 1 to many inverse relationship
    public function user()
    {
        return $this->belongsTo(User::class)->withTrashed();
    }

    // to get all categories of a post
    // 1 to many relationship
    public function categoryPost()
    {
        return $this->hasMany(CategoryPost::class);
    }

    # to get all the comments of a post
    # 1 to many relationship
    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    // to get the likes of a post
    // 1 to many relationship
    public function likes()
    {
        return $this->hasMany(Like::class);
    }

    // this function returns true if the auth user already like the post
    public function isLiked()
    {
        return $this->likes()->where('user_id', Auth::user()->id)->exists();//whereはfindの意味
    }



}