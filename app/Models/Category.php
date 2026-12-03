<?php

namespace App\Models;

use App\Models\Concerns\HasColor;
use Illuminate\Database\Eloquent\Model;
use Cviebrock\EloquentSluggable\Sluggable;

class Category extends Model
{
    use Sluggable, HasColor;

    protected $fillable = ['title', 'color'];

    public function posts() {
        return $this->hasMany(Post::class);
    }

    public function sluggable(): array
    {
        return ['slug' => ['source' => 'title']];
    }
}
