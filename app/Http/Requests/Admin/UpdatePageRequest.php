<?php

namespace App\Http\Requests\Admin;

class UpdatePageRequest extends AdminRequest
{
    protected function resourceKey(): string
    {
        return 'pages';
    }
}
