<?php

namespace App\Http\Requests\Admin;

class UpdateUserRequest extends AdminRequest
{
    protected function resourceKey(): string
    {
        return 'users';
    }
}
