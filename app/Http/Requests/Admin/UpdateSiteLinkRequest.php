<?php

namespace App\Http\Requests\Admin;

class UpdateSiteLinkRequest extends AdminRequest
{
    protected function resourceKey(): string
    {
        return 'site-links';
    }
}
