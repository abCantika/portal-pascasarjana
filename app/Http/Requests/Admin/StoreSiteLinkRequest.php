<?php

namespace App\Http\Requests\Admin;

class StoreSiteLinkRequest extends AdminRequest
{
    protected function resourceKey(): string
    {
        return 'site-links';
    }
}
