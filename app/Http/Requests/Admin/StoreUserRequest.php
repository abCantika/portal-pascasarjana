<?php

namespace App\Http\Requests\Admin;

class StoreUserRequest extends AdminRequest
{
    protected function resourceKey(): string
    {
        return 'users';
    }
}
