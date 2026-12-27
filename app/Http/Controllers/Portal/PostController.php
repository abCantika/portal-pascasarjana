<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $kategori = (string) $request->query('kategori', 'all');

        $paginator = Post::published()
            ->where('is_pengumuman', false)
            ->when($q !== '', fn (Builder $query) => $query->search($q))
            ->when($kategori !== 'all', fn (Builder $query) => $query->where('kategori', $kategori))
            ->orderByDesc('tanggal')
            ->paginate(config('portal.paginasi.berita'))
            ->withQueryString();

        return view('public.berita.daftar', [
            'paginator' => $paginator,
            'pengumuman' => Post::published()
                ->where('is_pengumuman', true)
                ->orderByDesc('tanggal')
                ->get(),
            'kategoriOptions' => Post::published()
                ->where('is_pengumuman', false)
                ->distinct()
                ->orderBy('kategori')
                ->pluck('kategori'),
            'filters' => compact('q', 'kategori'),
        ]);
    }

    public function show(string $slug): View
    {
        $post = Post::published()->where('slug', $slug)->firstOrFail();

        $terkait = Post::published()
            ->where('is_pengumuman', $post->is_pengumuman)
            ->whereKeyNot($post->getKey())
            ->orderByDesc('tanggal')
            ->take(3)
            ->get();

        return view('public.berita.detail', compact('post', 'terkait'));
    }
}
