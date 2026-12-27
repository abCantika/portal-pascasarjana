<?php

namespace App\Http\Requests\Admin;

class StoreHeroSlideRequest extends AdminRequest
{
    protected function resourceKey(): string
    {
        return 'hero-slides';
    }
}
