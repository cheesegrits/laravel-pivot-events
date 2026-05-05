<?php

namespace Cheesegrits\Laravel\PivotEvents\Relations;

use Cheesegrits\Laravel\PivotEvents\Traits\FiresPivotEventsTrait;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

class MorphToManyCustom extends MorphToMany
{
    use FiresPivotEventsTrait;
}
