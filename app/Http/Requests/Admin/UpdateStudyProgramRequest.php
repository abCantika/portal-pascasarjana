<?php

namespace App\Http\Requests\Admin;

class UpdateStudyProgramRequest extends AdminRequest
{
    protected function resourceKey(): string
    {
        return 'study-programs';
    }
}
