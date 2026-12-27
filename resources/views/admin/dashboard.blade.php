@extends('layouts.admin')

@section('title', 'Dashboard Administrasi')
@section('heading', 'Dashboard Administrasi')

@section('content')
    <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-4" aria-label="Ringkasan Statistik">
        @foreach ($stats as $stat)
            <div class="bg-surface-container-lowest border border-outline-variant rounded-md p-5 flex flex-col gap-2">
                <span class="font-label text-label-sm text-on-surface-variant uppercase">{{ $stat['label'] }}</span>
                <span class="font-headline text-headline-lg text-primary tabular-nums">{{ $stat['value'] }}</span>
                <span class="font-body text-body-sm text-on-surface-variant">{{ $stat['hint'] }}</span>
            </div>
        @endforeach
    </section>

    <section class="bg-surface-container-lowest border border-outline-variant rounded-md p-6 flex flex-col gap-5">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex flex-col gap-1">
                <h2 class="font-headline text-headline-md text-on-surface">{{ $tableTitle }}</h2>
                <p class="font-body text-body-sm text-on-surface-variant">Ringkasan konten terbaru pada portal.</p>
            </div>
            <a href="{{ $tableAction['route'] }}" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded bg-primary text-on-primary hover:bg-primary-hover transition-colors duration-150">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">edit_note</span>
                <span class="font-label text-label-lg">{{ $tableAction['label'] }}</span>
            </a>
        </div>

        <div class="w-full overflow-x-auto rounded-md border border-outline-variant">
            <table class="w-full text-left border-collapse">
                <thead class="bg-surface-container-low border-b border-outline-variant">
                    <tr>
                        @foreach ($tableHeaders as $header)
                            <th class="px-4 py-3 font-label text-label-md text-on-surface">{{ $header }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @forelse ($tableRows as $row)
                        <tr class="border-b border-outline-variant">
                            @foreach ($row as $cell)
                                <td class="px-4 py-3 font-body text-body-sm text-on-surface">{{ $cell }}</td>
                            @endforeach
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ count($tableHeaders) }}" class="px-4 py-8 text-center font-body text-body-md text-on-surface-variant">Belum ada data.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
