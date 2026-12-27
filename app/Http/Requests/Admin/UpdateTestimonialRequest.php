<?php

namespace App\Http\Requests\Admin;

class UpdateTestimonialRequest extends AdminRequest
{
    protected function resourceKey(): string
    {
        return 'testimonials';
    }
}
