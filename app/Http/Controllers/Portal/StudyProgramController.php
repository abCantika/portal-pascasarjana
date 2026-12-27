<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\StudyProgram;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class StudyProgramController extends Controller
{
    public function index(Request $request): View
    {
        $jenjang = (string) $request->query('jenjang', 'all');
        $items = StudyProgram::published()
            ->when(in_array($jenjang, ['S2', 'S3'], true), fn ($query) => $query->where('jenjang', $jenjang))
            ->orderBy('nama')
            ->get();

        return view('public.program.daftar', [
            'items' => $items,
            'jenjang' => $jenjang,
            'counts' => [
                'all' => StudyProgram::published()->count(),
                'S2' => StudyProgram::published()->where('jenjang', 'S2')->count(),
                'S3' => StudyProgram::published()->where('jenjang', 'S3')->count(),
            ],
        ]);
    }

    public function show(string $slug): View
    {
        $program = StudyProgram::published()->where('slug', $slug)->firstOrFail();

        $seminars = $program->seminars()
            ->published()
            ->orderByDesc('waktu')
            ->take(4)
            ->get();

        $terkait = StudyProgram::published()
            ->where('jenjang', $program->jenjang)
            ->whereKeyNot($program->getKey())
            ->orderBy('nama')
            ->take(3)
            ->get();

        return view('public.program.detail', compact('program', 'seminars', 'terkait'));
    }
}
