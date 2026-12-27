@extends('layouts.admin')

@section('title', $meta['label'])
@section('heading', $meta['label'])

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="flex flex-col gap-1">
            <p class="font-body text-body-md text-on-surface-variant">{{ $meta['description'] }}</p>
        </div>
        <a href="{{ route('admin.'.$meta['key'].'.create') }}" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded bg-primary text-on-primary hover:bg-primary-hover transition-colors duration-150 shrink-0">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>
            <span class="font-label text-label-lg">Tambah {{ $meta['singular'] }}</span>
        </a>
    </div>

    <section class="bg-surface-container-lowest border border-outline-variant rounded-md p-4 md:p-6 flex flex-col gap-4">
        <div class="w-full overflow-x-auto rounded-md border border-outline-variant">
            <table class="w-full text-left border-collapse">
                <thead class="bg-surface-container-low border-b border-outline-variant">
                    <tr>
                        @foreach ($columns as $column)
                            <th scope="col" class="px-4 py-3 font-label text-label-md text-on-surface whitespace-nowrap">{{ str_replace('_', ' ', ucfirst($column)) }}</th>
                        @endforeach
                        <th scope="col" class="px-4 py-3 font-label text-label-md text-on-surface text-right whitespace-nowrap">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($items as $item)
                        <tr class="border-b border-outline-variant">
                            @foreach ($columns as $column)
                                <td class="px-4 py-3 font-body text-body-sm text-on-surface max-w-xs truncate" title="{{ \App\Support\AdminResources::eye($meta['key'], $column, $item->{$column}) }}">
                                    {{ \App\Support\AdminResources::eye($meta['key'], $column, $item->{$column}) }}
                                </td>
                            @endforeach
                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('admin.'.$meta['key'].'.edit', $item->getKey()) }}" class="inline-flex items-center gap-1 px-3 py-1.5 rounded border border-outline-variant font-label text-label-sm text-primary hover:bg-surface-container-low">
                                        <span class="material-symbols-outlined text-title-sm" aria-hidden="true">edit</span>
                                        <span>Edit</span>
                                    </a>
                                    <form method="POST" action="{{ route('admin.'.$meta['key'].'.destroy', $item->getKey()) }}" onsubmit="return confirm('Hapus {{ $meta['singular'] }} ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex items-center gap-1 px-3 py-1.5 rounded border border-error font-label text-label-sm text-error hover:bg-error-container">
                                            <span class="material-symbols-outlined text-title-sm" aria-hidden="true">delete</span>
                                            <span>Hapus</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ count($columns) + 1 }}" class="px-4 py-10 text-center font-body text-body-md text-on-surface-variant">Belum ada data {{ strtolower($meta['label']) }}.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $items->links() }}
    </section>
@endsection
