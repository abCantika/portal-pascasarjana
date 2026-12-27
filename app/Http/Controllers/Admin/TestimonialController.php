<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\StoreTestimonialRequest;
use App\Http\Requests\Admin\UpdateTestimonialRequest;
use Illuminate\Http\RedirectResponse;

class TestimonialController extends CrudController
{
    protected string $resourceKey = 'testimonials';

    public function store(StoreTestimonialRequest $request): RedirectResponse
    {
        return $this->storeRecord($request);
    }

    public function update(UpdateTestimonialRequest $request): RedirectResponse
    {
        return $this->updateRecord($request, $this->resolveResource($request));
    }
}
