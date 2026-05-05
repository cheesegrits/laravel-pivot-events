<?php

namespace Cheesegrits\Laravel\PivotEvents\Tests\Models;

use Cheesegrits\Laravel\PivotEvents\Traits\PivotEventTrait;

class Video extends BaseModel
{
    use PivotEventTrait;

    protected $table = 'videos';

    protected $fillable = ['name'];

    public function tags()
    {
        return $this->morphToMany(Tag::class, 'taggable');
    }
}
