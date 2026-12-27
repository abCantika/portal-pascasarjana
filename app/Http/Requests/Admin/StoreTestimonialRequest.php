<?php

namespace App\Http\Requests\Admin;

class StoreTestimonialRequest extends AdminRequest
{
    protected function resourceKey(): string
    {
        return 'testimonials';
    }
}
