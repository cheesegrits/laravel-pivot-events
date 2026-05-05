<?php

namespace Cheesegrits\Laravel\PivotEvents\Tests\Models;

use Cheesegrits\Laravel\PivotEvents\Traits\PivotEventTrait;

class Post extends BaseModel
{
    use PivotEventTrait;

    protected $table = 'posts';

    protected $fillable = ['name'];

    public function tags()
    {
        return $this->morphToMany(Tag::class, 'taggable');
    }
}
