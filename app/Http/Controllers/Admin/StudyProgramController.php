<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\StoreStudyProgramRequest;
use App\Http\Requests\Admin\UpdateStudyProgramRequest;
use Illuminate\Http\RedirectResponse;

class StudyProgramController extends CrudController
{
    protected string $resourceKey = 'study-programs';

    public function store(StoreStudyProgramRequest $request): RedirectResponse
    {
        return $this->storeRecord($request);
    }

    public function update(UpdateStudyProgramRequest $request): RedirectResponse
    {
        return $this->updateRecord($request, $this->resolveResource($request));
    }
}
