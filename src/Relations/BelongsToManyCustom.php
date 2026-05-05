<?php

namespace Cheesegrits\Laravel\PivotEvents\Relations;

use Cheesegrits\Laravel\PivotEvents\Traits\FiresPivotEventsTrait;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class BelongsToManyCustom extends BelongsToMany
{
    use FiresPivotEventsTrait;
}
