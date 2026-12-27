<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Seminar;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class SeminarController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $jenjang = (string) $request->query('jenjang', 'all');
        $jenis = (string) $request->query('jenis', 'all');
        $waktu = (string) $request->query('waktu', 'all');
        $status = (string) $request->query('status', 'akan-datang');

        $query = Seminar::published()
            ->with('studyProgram')
            ->when($q !== '', fn (Builder $query) => $query->search($q))
            ->when(in_array($jenjang, ['S2', 'S3'], true), fn (Builder $query) => $query->forJenjang($jenjang))
            ->when(in_array($jenis, config('portal.jenis_seminar'), true), fn (Builder $query) => $query->where('jenis', $jenis))
            ->when($status === 'akan-datang', fn (Builder $query) => $query->upcoming())
            ->when($status === 'selesai', fn (Builder $query) => $query->completed())
            ->when($waktu === 'minggu-ini', fn (Builder $query) => $query->whereBetween('waktu', [now()->startOfWeek(), now()->endOfWeek()]))
            ->when($waktu === 'bulan-ini', fn (Builder $query) => $query->whereBetween('waktu', [now()->startOfMonth(), now()->endOfMonth()]));

        $paginator = $query
            ->orderBy('waktu', $status === 'selesai' ? 'desc' : 'asc')
            ->paginate(config('portal.paginasi.seminar'))
            ->withQueryString();

        return view('public.seminar.daftar', [
            'paginator' => $paginator,
            'filters' => compact('q', 'jenjang', 'jenis', 'waktu', 'status'),
            'jenisOptions' => config('portal.jenis_seminar'),
            'totalSeminar' => Seminar::published()->count(),
        ]);
    }

    public function show(string $slug): View
    {
        $seminar = Seminar::published()
            ->with('studyProgram')
            ->where('slug', $slug)
            ->firstOrFail();

        $program = $seminar->studyProgram;

        $terkait = Seminar::published()
            ->where('study_program_id', $seminar->study_program_id)
            ->whereKeyNot($seminar->getKey())
            ->orderByDesc('waktu')
            ->take(3)
            ->get();

        return view('public.seminar.detail', compact('seminar', 'program', 'terkait'));
    }
}
