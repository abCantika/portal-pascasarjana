<?php

namespace App\Http\Requests\Admin;

class StoreStudyProgramRequest extends AdminRequest
{
    protected function resourceKey(): string
    {
        return 'study-programs';
    }
}
