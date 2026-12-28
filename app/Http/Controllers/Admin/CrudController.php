<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AdminRequest;
use App\Support\AdminResources;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

abstract class CrudController extends Controller
{
    protected string $resourceKey;

    public function index(): View
    {
        $this->authorizeAction('viewAny');
        $meta = $this->meta();
        $query = $meta['model']::query();

        if ($this->resourceKey === 'posts') {
            $query->orderByDesc('tanggal')->orderByDesc('id');
        } elseif (in_array('urutan', $meta['columns'], true)) {
            $query->orderBy('urutan')->orderByDesc('id');
        } elseif ($this->resourceKey === 'users') {
            $query->orderBy('name');
        } else {
            $query->orderByDesc('id');
        }

        return view('admin.resources.index', [
            'meta' => $meta,
            'items' => $query->paginate(15)->withQueryString(),
            'columns' => $meta['columns'],
        ]);
    }

    public function create(): View
    {
        $this->authorizeAction('create');
        $meta = $this->meta();

        return view('admin.resources.form', [
            'meta' => $meta,
            'item' => null,
            'values' => old(),
        ]);
    }

    protected function storeRecord(AdminRequest $request): RedirectResponse
    {
        $meta = $this->meta();
        $data = $this->prepareData($request);
        $meta['model']::create($data);

        return redirect()
            ->route('admin.'.$this->resourceKey.'.index')
            ->with('status', $meta['singular'].' berhasil ditambahkan.');
    }

    public function edit(Request $request): View
    {
        $resource = $this->resolveResource($request);
        $this->authorizeAction('update', $resource);
        $meta = $this->meta();

        return view('admin.resources.form', [
            'meta' => $meta,
            'item' => $resource,
            'values' => old() ?: $resource->only(array_keys($meta['fields'])),
        ]);
    }

    protected function updateRecord(AdminRequest $request, Model $resource): RedirectResponse
    {
        $meta = $this->meta();
        $resource->update($this->prepareData($request));

        return redirect()
            ->route('admin.'.$this->resourceKey.'.index')
            ->with('status', $meta['singular'].' berhasil diperbarui.');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $resource = $this->resolveResource($request);
        $this->authorizeAction('delete', $resource);

        if ($this->resourceKey === 'users' && $resource->is(Auth::user())) {
            return back()->withErrors(['delete' => 'Akun yang sedang digunakan tidak dapat dihapus.']);
        }

        $meta = $this->meta();
        $disk = config('filesystems.default', 's3');

        foreach ($meta['fields'] as $name => $field) {
            if (($field['type'] ?? null) === 'file') {
                $path = $resource->getAttribute($name);

                if (is_string($path) && $path !== '' && ! str_starts_with($path, 'http://') && ! str_starts_with($path, 'https://')) {
                    try {
                        Storage::disk($disk)->delete($path);
                    } catch (\Throwable $e) {
                        report($e);
                    }
                }
            }
        }

        $resource->delete();

        return redirect()
            ->route('admin.'.$this->resourceKey.'.index')
            ->with('status', $meta['singular'].' berhasil dihapus.');
    }

    protected function meta(): array
    {
        return array_merge(AdminResources::get($this->resourceKey), ['key' => $this->resourceKey]);
    }

    protected function authorizeAction(string $ability, ?Model $model = null): void
    {
        Gate::authorize($ability, $model ?? $this->meta()['model']);
    }

    protected function resolveResource(Request $request): Model
    {
        $resource = $request->route('resource');

        if ($resource instanceof Model) {
            return $resource;
        }

        return $this->meta()['model']::findOrFail($resource);
    }

    protected function prepareData(AdminRequest $request): array
    {
        $data = $request->validated();
        $disk = config('filesystems.default', 's3');

        foreach ($this->meta()['fields'] as $name => $field) {
            $type = $field['type'];

            if ($type === 'file') {
                if ($request->hasFile($name)) {
                    $path = $request->file($name)->store('portal', $disk);
                    $data[$name] = $path;
                } else {
                    unset($data[$name]);
                }
            }
        }

        if ($this->resourceKey === 'users') {
            if (empty($data['password'])) {
                unset($data['password']);
            } else {
                $data['password'] = Hash::make($data['password']);
            }
        }

        return $data;
    }
}