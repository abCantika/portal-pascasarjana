<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\StorePageRequest;
use App\Http\Requests\Admin\UpdatePageRequest;
use Illuminate\Http\RedirectResponse;

class PageController extends CrudController
{
    protected string $resourceKey = 'pages';

    public function store(StorePageRequest $request): RedirectResponse
    {
        return $this->storeRecord($request);
    }

    public function update(UpdatePageRequest $request): RedirectResponse
    {
        return $this->updateRecord($request, $this->resolveResource($request));
    }
}
