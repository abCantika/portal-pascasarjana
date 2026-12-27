<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\StoreHeroSlideRequest;
use App\Http\Requests\Admin\UpdateHeroSlideRequest;
use Illuminate\Http\RedirectResponse;

class HeroSlideController extends CrudController
{
    protected string $resourceKey = 'hero-slides';

    public function store(StoreHeroSlideRequest $request): RedirectResponse
    {
        return $this->storeRecord($request);
    }

    public function update(UpdateHeroSlideRequest $request): RedirectResponse
    {
        return $this->updateRecord($request, $this->resolveResource($request));
    }
}
