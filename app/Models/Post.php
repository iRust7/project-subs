<?php

namespace App\Models;

use Database\Factories\PostFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['title', 'slug', 'body', 'image', 'body_image', 'published', 'premium', 'category', 'author_name', 'author_role'])]
class Post extends Model
{
    /** @use HasFactory<PostFactory> */
    use HasFactory;

    public const CATEGORIES = [
        'internasional' => 'Internasional',
        'lifestyle' => 'Lifestyle',
        'travel' => 'Travel',
        'fashion' => 'Fashion',
        'sports' => 'Sports',
    ];

    public const ARTICLE_IMAGE_DIRECTORY = 'news-assets/assets/img/articles/';

    public const AUTHOR_ROLES = ['writer' => 'Penulis', 'reporter' => 'Reporter', 'editor' => 'Editor'];

    protected function casts(): array
    {
        return ['published' => 'boolean', 'premium' => 'boolean'];
    }
}
