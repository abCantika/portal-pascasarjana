<?php

namespace App\Http\Requests\Admin;

class StoreFacilityRequest extends AdminRequest
{
    protected function resourceKey(): string
    {
        return 'facilities';
    }
}
