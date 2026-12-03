<?php

namespace App\Models;

use App\Models\Concerns\HasColor;
use Illuminate\Database\Eloquent\Model;
use Cviebrock\EloquentSluggable\Sluggable;

class Tag extends Model
{
    use Sluggable, HasColor;

    protected $fillable = ['title', 'color']; // список полей, которые можно массово заполнять через Tag::create

    public function posts(){
        return $this->belongsToMany(Post::class); // описание связи
    }

    public function sluggable(): array{
        return ['slug' => ['source' => 'title']]; // возвращает slug по названию
    }
}
