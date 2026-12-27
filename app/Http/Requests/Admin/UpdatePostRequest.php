<?php

namespace App\Http\Requests\Admin;

class UpdatePostRequest extends AdminRequest
{
    protected function resourceKey(): string
    {
        return 'posts';
    }
}
