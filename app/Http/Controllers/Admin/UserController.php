<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\StoreUserRequest;
use App\Http\Requests\Admin\UpdateUserRequest;
use Illuminate\Http\RedirectResponse;

class UserController extends CrudController
{
    protected string $resourceKey = 'users';

    public function store(StoreUserRequest $request): RedirectResponse
    {
        return $this->storeRecord($request);
    }

    public function update(UpdateUserRequest $request): RedirectResponse
    {
        return $this->updateRecord($request, $this->resolveResource($request));
    }
}
