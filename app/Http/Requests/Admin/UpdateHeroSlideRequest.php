<?php

namespace App\Http\Requests\Admin;

class UpdateHeroSlideRequest extends AdminRequest
{
    protected function resourceKey(): string
    {
        return 'hero-slides';
    }
}
