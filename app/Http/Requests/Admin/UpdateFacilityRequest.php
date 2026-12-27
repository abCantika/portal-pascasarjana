<?php

namespace App\Http\Requests\Admin;

class UpdateFacilityRequest extends AdminRequest
{
    protected function resourceKey(): string
    {
        return 'facilities';
    }
}
