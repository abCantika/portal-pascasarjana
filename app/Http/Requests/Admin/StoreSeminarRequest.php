<?php

namespace App\Http\Requests\Admin;

class StoreSeminarRequest extends AdminRequest
{
    protected function resourceKey(): string
    {
        return 'seminars';
    }
}
