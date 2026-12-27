<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\StoreSeminarRequest;
use App\Http\Requests\Admin\UpdateSeminarRequest;
use Illuminate\Http\RedirectResponse;

class SeminarController extends CrudController
{
    protected string $resourceKey = 'seminars';

    public function store(StoreSeminarRequest $request): RedirectResponse
    {
        return $this->storeRecord($request);
    }

    public function update(UpdateSeminarRequest $request): RedirectResponse
    {
        return $this->updateRecord($request, $this->resolveResource($request));
    }
}
