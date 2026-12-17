<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            'General',
            'Tech & Coding',
            'Gaming',
            'News & Updates',
            'Sports',
            'Entertainment',
            'Education',
            'Lifestyle',
            'Health & Wellness',
            'Travel & Adventure',
            'Food & Recipes',
            'Business & Finance',
            'Science & Technology',
            'Art & Creativity',
            'Music & Culture',
            'Fashion & Beauty',
            'Politics & Society',
            'Environment & Nature',
            'Announcements',
            'Q&A / Help',
        ];

        foreach ($categories as $name) {
            Category::firstOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name]
            );
        }
    }
}
