@extends('layouts.admin')

@section('title', ($item ? 'Edit ' : 'Tambah ').$meta['singular'])
@section('heading', ($item ? 'Edit ' : 'Tambah ').$meta['singular'])

@section('content')
    <form method="POST" action="{{ $item ? route('admin.'.$meta['key'].'.update', $item->getKey()) : route('admin.'.$meta['key'].'.store') }}" enctype="multipart/form-data" class="bg-surface-container-lowest border border-outline-variant rounded-md p-6 flex flex-col gap-6 max-w-4xl">
        @csrf
        @if ($item)
            @method('PUT')
        @endif

        @if ($errors->any())
            <div class="rounded border border-error bg-error-container text-on-error-container px-4 py-3 font-body text-body-sm" role="alert">
                <p class="font-label text-label-md mb-1">Periksa kembali isian berikut:</p>
                <ul class="list-disc pl-5 flex flex-col gap-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            @foreach ($meta['fields'] as $name => $field)
                @php
                    $type = $field['type'];
                    $current = old($name, $item?->{$name});
                    $defaultCheckbox = in_array($name, ['is_published', 'is_pengumuman'], true);
                    $isRequired = ($field['required'] ?? false) === true && ! in_array($type, ['checkbox', 'file'], true);
                @endphp

                <div @class(['flex flex-col gap-1.5', 'md:col-span-2' => in_array($type, ['textarea', 'list', 'file'], true)])>
                    @if ($type === 'checkbox')
                        <label class="flex items-center gap-2 cursor-pointer mt-6">
                            <input type="checkbox" name="{{ $name }}" value="1" @checked((bool) old($name, $item?->{$name} ?? $defaultCheckbox)) class="rounded border-outline-variant text-primary focus:ring-primary">
                            <span class="font-label text-label-md text-on-surface">{{ $field['label'] }}</span>
                        </label>
                    @else
                        <label for="field-{{ $name }}" class="font-label text-label-md text-on-surface">
                            {{ $field['label'] }} @if ($isRequired)<span class="text-error">*</span>@endif
                        </label>
                    @endif

                    @if ($type === 'select' || $type === 'relation')
                        <select id="field-{{ $name }}" name="{{ $name }}" @required($isRequired) class="w-full rounded border border-outline-variant bg-surface-container-lowest px-3.5 py-2.5 font-body text-body-md text-on-surface focus:border-primary focus:ring-1 focus:ring-primary">
                            <option value="">— Pilih —</option>
                            @foreach (\App\Support\AdminResources::options($field['options']) as $optionValue => $optionLabel)
                                <option value="{{ $optionValue }}" @selected((string) $current === (string) $optionValue)>{{ $optionLabel }}</option>
                            @endforeach
                        </select>
                    @elseif ($type === 'textarea')
                        <textarea id="field-{{ $name }}" name="{{ $name }}" rows="5" @required($isRequired) class="w-full rounded border border-outline-variant bg-surface-container-lowest px-3.5 py-2.5 font-body text-body-md text-on-surface focus:border-primary focus:ring-1 focus:ring-primary">{{ $current ?? '' }}</textarea>
                    @elseif ($type === 'list')
                        <textarea id="field-{{ $name }}" name="{{ $name }}" rows="5" @required($isRequired) class="w-full rounded border border-outline-variant bg-surface-container-lowest px-3.5 py-2.5 font-body text-body-md text-on-surface focus:border-primary focus:ring-1 focus:ring-primary">{{ is_array($current) ? implode("\n", $current) : ($current ?? '') }}</textarea>
                    @elseif ($type === 'file')
                        <input id="field-{{ $name }}" type="file" name="{{ $name }}" accept=".jpg,.jpeg,.png,.webp" class="w-full rounded border border-outline-variant bg-surface-container-lowest px-3.5 py-2.5 font-body text-body-md text-on-surface focus:border-primary focus:ring-1 focus:ring-primary">
                        @if ($item && $item->{$name})
                            <p class="font-body text-body-sm text-on-surface-variant">Berkas saat ini: {{ basename($item->{$name}) }}</p>
                        @endif
                    @else
                        @php
                            $format = $type === 'date' ? 'Y-m-d' : 'Y-m-d\TH:i';
                            if ($current instanceof \DateTimeInterface) {
                                $inputValue = $current->format($format);
                            } elseif (is_string($current) || is_numeric($current)) {
                                $inputValue = (string) $current;
                            } else {
                                $inputValue = '';
                            }
                        @endphp
                        <input id="field-{{ $name }}" type="{{ $type === 'datetime-local' ? 'datetime-local' : $type }}" name="{{ $name }}" value="{{ $inputValue }}" @required($isRequired) class="w-full rounded border border-outline-variant bg-surface-container-lowest px-3.5 py-2.5 font-body text-body-md text-on-surface focus:border-primary focus:ring-1 focus:ring-primary">
                    @endif

                    @if (isset($field['help']))
                        <p class="font-body text-body-sm text-on-surface-variant">{{ $field['help'] }}</p>
                    @endif

                    @error($name)
                        <p class="font-body text-body-sm text-error">{{ $message }}</p>
                    @enderror
                </div>
            @endforeach
        </div>

        <div class="flex flex-wrap items-center gap-3 pt-4 border-t border-outline-variant">
            <button type="submit" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded bg-primary text-on-primary hover:bg-primary-hover transition-colors duration-150">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">save</span>
                <span class="font-label text-label-lg">{{ $item ? 'Simpan Perubahan' : 'Simpan Data' }}</span>
            </button>
            <a href="{{ route('admin.'.$meta['key'].'.index') }}" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded border border-outline-variant font-label text-label-lg text-on-surface hover:bg-surface-container-low transition-colors duration-150">
                <span>Batal</span>
            </a>
        </div>
    </form>
@endsection