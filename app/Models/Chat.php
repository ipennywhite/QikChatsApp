<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Chat extends Model
{
    use HasFactory;
    // Define the fillable attributes for mass assignment
    protected $fillable = [
        'content',
        'user_id',
        'category_id',
    ];

    // Define the relationship with the User model
    public function user()
    {
        // A chat belongs to a user
        return $this->belongsTo(User::class);

    }

    // Define the relationship with the Category model
    public function category()
    {
        // A chat belongs to a category
        return $this->belongsTo(Category::class);
    }

    // define the relationship with the Comment model
    public function comments()
    {
        return $this->hasMany(Comment::class);
    }
}
