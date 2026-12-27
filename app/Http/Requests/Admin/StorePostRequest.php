<?php

namespace App\Http\Requests\Admin;

class StorePostRequest extends AdminRequest
{
    protected function resourceKey(): string
    {
        return 'posts';
    }
}
