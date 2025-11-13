<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'slug', 'image', 'description'];

    /**
     * Get all categories
     */
    public static function getAllCategories()
    {
        return collect([
            [
                'name' => 'For Him',
                'slug' => 'for-him',
                'count' => 12,
                'image' => 'https://images.unsplash.com/photo-1589829545856-d10d557cf95f?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80'
            ],
            [
                'name' => 'For Her',
                'slug' => 'for-her', 
                'count' => 15,
                'image' => 'https://images.unsplash.com/photo-1519238263530-99c1bf6c7bfe?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80'
            ],
            [
                'name' => 'Birthday',
                'slug' => 'birthday',
                'count' => 8,
                'image' => 'https://images.unsplash.com/photo-1549465220-1a8b9238cd48?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80'
            ],
            [
                'name' => 'Anniversary',
                'slug' => 'anniversary',
                'count' => 6,
                'image' => 'https://images.unsplash.com/photo-1464207687429-7505649dae38?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80'
            ],
            [
                'name' => 'Corporate',
                'slug' => 'corporate',
                'count' => 5,
                'image' => 'https://images.unsplash.com/photo-1589829545856-d10d557cf95f?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80'
            ]
        ]);
    }

    /**
     * Get category names only
     */
    public static function getCategoryNames()
    {
        return self::getAllCategories()->pluck('name')->toArray();
    }

    /**
     * Get category by slug
     */
    public static function getCategoryBySlug($slug)
    {
        return self::getAllCategories()->firstWhere('slug', $slug);
    }
}