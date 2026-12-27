<?php

namespace App\Http\Requests\Admin;

use App\Support\AdminResources;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;

abstract class AdminRequest extends FormRequest
{
    abstract protected function resourceKey(): string;

    protected function prepareForValidation(): void
    {
        $fields = AdminResources::get($this->resourceKey())['fields'];
        $merge = [];

        foreach ($fields as $name => $field) {
            $type = $field['type'];

            if ($type === 'list' && is_string($this->input($name))) {
                $parts = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $this->input($name)) ?: [])));
                $merge[$name] = $parts !== [] ? $parts : null;
            }

            if ($type === 'checkbox') {
                $merge[$name] = $this->boolean($name);
            }

            if ($name === 'urutan' && $this->input($name) === null) {
                $merge[$name] = 0;
            }
        }

        if ($merge !== []) {
            $this->merge($merge);
        }
    }

    public function authorize(): bool
    {
        $model = AdminResources::get($this->resourceKey())['model'];

        return Gate::allows($this->isUpdate() ? 'update' : 'create', $model);
    }

    public function rules(): array
    {
        $resource = $this->route('resource');

        return AdminResources::rules(
            $this->resourceKey(),
            $this->isUpdate(),
            $resource instanceof Model ? $resource->getKey() : null,
        );
    }

    protected function isUpdate(): bool
    {
        return str_ends_with((string) $this->route()?->getName(), '.update');
    }
}
