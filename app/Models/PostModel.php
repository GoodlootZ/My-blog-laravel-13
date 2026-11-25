<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Override;

class PostModel extends Model
{
    protected $fillable = [
        'slug',
        'title',
        'anons',
        'body',
        'is_published',
        'published_at',
        'image',
        'user_id'
    ];

    #[Override]
    public function getRouteKeyName()
    {
        return 'slug';
    }

}
