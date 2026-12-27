<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\StoreSiteLinkRequest;
use App\Http\Requests\Admin\UpdateSiteLinkRequest;
use Illuminate\Http\RedirectResponse;

class SiteLinkController extends CrudController
{
    protected string $resourceKey = 'site-links';

    public function store(StoreSiteLinkRequest $request): RedirectResponse
    {
        return $this->storeRecord($request);
    }

    public function update(UpdateSiteLinkRequest $request): RedirectResponse
    {
        return $this->updateRecord($request, $this->resolveResource($request));
    }
}
