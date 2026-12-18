<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Chat;
use App\Models\User;

class Category extends Model
{
    use HasFactory;
    // Define the fillable attributes for mass assignment
    protected $fillable = [
        'name',
        'slug',
    ];
    // Define the relationship with the Chat model
    public function chats()
    {
        // A category can have many chats
        return $this->hasMany(Chat::class);
    }
    // SEO-Friendly Category Slug URL
    // public function getRouteKeyName()
    // {
    //     return 'slug';
    // }
    
}
