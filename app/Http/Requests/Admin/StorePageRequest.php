<?php

namespace App\Http\Requests\Admin;

class StorePageRequest extends AdminRequest
{
    protected function resourceKey(): string
    {
        return 'pages';
    }
}
