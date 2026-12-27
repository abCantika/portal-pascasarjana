<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\StorePostRequest;
use App\Http\Requests\Admin\UpdatePostRequest;
use Illuminate\Http\RedirectResponse;

class PostController extends CrudController
{
    protected string $resourceKey = 'posts';

    public function store(StorePostRequest $request): RedirectResponse
    {
        return $this->storeRecord($request);
    }

    public function update(UpdatePostRequest $request): RedirectResponse
    {
        return $this->updateRecord($request, $this->resolveResource($request));
    }
}
