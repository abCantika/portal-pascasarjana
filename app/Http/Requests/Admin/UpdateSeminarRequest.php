<?php

namespace App\Http\Requests\Admin;

class UpdateSeminarRequest extends AdminRequest
{
    protected function resourceKey(): string
    {
        return 'seminars';
    }
}
