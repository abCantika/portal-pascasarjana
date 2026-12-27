<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\StoreFacilityRequest;
use App\Http\Requests\Admin\UpdateFacilityRequest;
use Illuminate\Http\RedirectResponse;

class FacilityController extends CrudController
{
    protected string $resourceKey = 'facilities';

    public function store(StoreFacilityRequest $request): RedirectResponse
    {
        return $this->storeRecord($request);
    }

    public function update(UpdateFacilityRequest $request): RedirectResponse
    {
        return $this->updateRecord($request, $this->resolveResource($request));
    }
}
