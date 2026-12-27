<?php

namespace App\Support;

use App\Http\Controllers\Admin\FacilityController;
use App\Http\Controllers\Admin\HeroSlideController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\SeminarController;
use App\Http\Controllers\Admin\SiteLinkController;
use App\Http\Controllers\Admin\StudyProgramController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Admin\UserController;
use App\Models\Facility;
use App\Models\HeroSlide;
use App\Models\Page;
use App\Models\Post;
use App\Models\Seminar;
use App\Models\SiteLink;
use App\Models\StudyProgram;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Validation\Rule;

class AdminResources
{
    public static function all(): array
    {
        return [
            'study-programs' => [
                'model' => StudyProgram::class,
                'controller' => StudyProgramController::class,
                'label' => 'Program Studi',
                'singular' => 'Program Studi',
                'description' => 'Kelola program Magister (S2) dan Doktor (S3).',
                'columns' => ['nama', 'jenjang', 'gelar', 'akreditasi', 'is_published'],
                'fields' => [
                    'nama' => ['label' => 'Nama Program', 'type' => 'text', 'required' => true],
                    'slug' => ['label' => 'Slug', 'type' => 'text', 'help' => 'Otomatis dibuat dari nama bila dikosongkan'],
                    'jenjang' => ['label' => 'Jenjang', 'type' => 'select', 'options' => 'jenjang', 'required' => true],
                    'gelar' => ['label' => 'Gelar', 'type' => 'text'],
                    'akreditasi' => ['label' => 'Akreditasi', 'type' => 'text'],
                    'koordinator' => ['label' => 'Koordinator', 'type' => 'text'],
                    'lama_studi' => ['label' => 'Lama Studi (semester)', 'type' => 'number'],
                    'sks' => ['label' => 'Total SKS', 'type' => 'number'],
                    'deskripsi' => ['label' => 'Deskripsi', 'type' => 'textarea', 'required' => true],
                    'persyaratan' => ['label' => 'Persyaratan (satu per baris)', 'type' => 'list'],
                    'konsentrasi' => ['label' => 'Konsentrasi (satu per baris)', 'type' => 'list'],
                    'prospek' => ['label' => 'Prospek Karier (satu per baris)', 'type' => 'list'],
                    'is_published' => ['label' => 'Publikasikan', 'type' => 'checkbox'],
                ],
            ],
            'seminars' => [
                'model' => Seminar::class,
                'controller' => SeminarController::class,
                'label' => 'Jadwal Seminar',
                'singular' => 'Seminar',
                'description' => 'Kelola jadwal seminar, hasil, ujian, dan kuliah tamu.',
                'columns' => ['judul', 'jenis', 'waktu', 'lokasi', 'status', 'is_published'],
                'fields' => [
                    'study_program_id' => ['label' => 'Program Studi', 'type' => 'relation', 'options' => 'study_programs', 'required' => true],
                    'judul' => ['label' => 'Judul', 'type' => 'text', 'required' => true],
                    'slug' => ['label' => 'Slug', 'type' => 'text', 'help' => 'Otomatis dibuat dari judul bila dikosongkan'],
                    'jenis' => ['label' => 'Jenis', 'type' => 'select', 'options' => 'jenis_seminar', 'required' => true],
                    'pemateri' => ['label' => 'Pemateri', 'type' => 'text', 'required' => true],
                    'moderator' => ['label' => 'Moderator', 'type' => 'text'],
                    'waktu' => ['label' => 'Waktu', 'type' => 'datetime-local', 'required' => true],
                    'lokasi' => ['label' => 'Lokasi', 'type' => 'text', 'required' => true],
                    'tautan_daring' => ['label' => 'Tautan Daring', 'type' => 'url'],
                    'deskripsi' => ['label' => 'Deskripsi', 'type' => 'textarea', 'required' => true],
                    'abstrak' => ['label' => 'Abstrak', 'type' => 'textarea'],
                    'penguji' => ['label' => 'Penguji (satu per baris)', 'type' => 'list'],
                    'status' => ['label' => 'Status', 'type' => 'select', 'options' => 'status_seminar', 'required' => true],
                    'is_published' => ['label' => 'Publikasikan', 'type' => 'checkbox'],
                ],
            ],
            'posts' => [
                'model' => Post::class,
                'controller' => PostController::class,
                'label' => 'Berita & Pengumuman',
                'singular' => 'Berita / Pengumuman',
                'description' => 'Kelola berita dan pengumuman untuk publik.',
                'columns' => ['judul', 'kategori', 'tanggal', 'is_pengumuman', 'is_published'],
                'fields' => [
                    'judul' => ['label' => 'Judul', 'type' => 'text', 'required' => true],
                    'slug' => ['label' => 'Slug', 'type' => 'text', 'help' => 'Otomatis dibuat dari judul bila dikosongkan'],
                    'kategori' => ['label' => 'Kategori', 'type' => 'text'],
                    'tanggal' => ['label' => 'Tanggal', 'type' => 'date', 'required' => true],
                    'ringkasan' => ['label' => 'Ringkasan', 'type' => 'textarea'],
                    'gambar' => ['label' => 'Gambar (maks. 2 MB)', 'type' => 'file'],
                    'isi' => ['label' => 'Isi (satu paragraf per baris)', 'type' => 'list'],
                    'is_pengumuman' => ['label' => 'Tandai sebagai Pengumuman', 'type' => 'checkbox'],
                    'is_published' => ['label' => 'Publikasikan', 'type' => 'checkbox'],
                ],
            ],
            'pages' => [
                'model' => Page::class,
                'controller' => PageController::class,
                'label' => 'Halaman Statis',
                'singular' => 'Halaman',
                'description' => 'Kelola sambutan direktur, visi, misi, tujuan, dan halaman lainnya.',
                'columns' => ['judul', 'slug', 'penulis', 'is_published'],
                'fields' => [
                    'judul' => ['label' => 'Judul', 'type' => 'text', 'required' => true],
                    'slug' => ['label' => 'Slug', 'type' => 'text', 'help' => 'Otomatis dibuat dari judul bila dikosongkan'],
                    'konten' => ['label' => 'Konten', 'type' => 'textarea', 'required' => true],
                    'foto' => ['label' => 'Foto (maks. 2 MB)', 'type' => 'file'],
                    'penulis' => ['label' => 'Penulis', 'type' => 'text'],
                    'jabatan' => ['label' => 'Jabatan', 'type' => 'text'],
                    'is_published' => ['label' => 'Publikasikan', 'type' => 'checkbox'],
                ],
            ],
            'facilities' => [
                'model' => Facility::class,
                'controller' => FacilityController::class,
                'label' => 'Fasilitas',
                'singular' => 'Fasilitas',
                'description' => 'Kelola fasilitas kampus dan layanan mahasiswa.',
                'columns' => ['nama', 'ikon', 'urutan', 'is_published'],
                'fields' => [
                    'nama' => ['label' => 'Nama Fasilitas', 'type' => 'text', 'required' => true],
                    'slug' => ['label' => 'Slug', 'type' => 'text', 'help' => 'Otomatis dibuat dari nama bila dikosongkan'],
                    'ikon' => ['label' => 'Ikon', 'type' => 'text'],
                    'deskripsi' => ['label' => 'Deskripsi', 'type' => 'textarea', 'required' => true],
                    'rincian' => ['label' => 'Rincian (satu per baris)', 'type' => 'list'],
                    'urutan' => ['label' => 'Urutan', 'type' => 'number'],
                    'is_published' => ['label' => 'Publikasikan', 'type' => 'checkbox'],
                ],
            ],
            'hero-slides' => [
                'model' => HeroSlide::class,
                'controller' => HeroSlideController::class,
                'label' => 'Hero Slide',
                'singular' => 'Hero Slide',
                'description' => 'Kelola banner utama pada halaman beranda.',
                'columns' => ['judul', 'eyebrow', 'urutan', 'is_published'],
                'fields' => [
                    'eyebrow' => ['label' => 'Eyebrow', 'type' => 'text'],
                    'judul' => ['label' => 'Judul', 'type' => 'text', 'required' => true],
                    'deskripsi' => ['label' => 'Deskripsi', 'type' => 'textarea'],
                    'gambar' => ['label' => 'Gambar (maks. 2 MB)', 'type' => 'file'],
                    'tautan' => ['label' => 'Tautan', 'type' => 'url'],
                    'urutan' => ['label' => 'Urutan', 'type' => 'number'],
                    'is_published' => ['label' => 'Publikasikan', 'type' => 'checkbox'],
                ],
            ],
            'testimonials' => [
                'model' => Testimonial::class,
                'controller' => TestimonialController::class,
                'label' => 'Testimoni',
                'singular' => 'Testimoni',
                'description' => 'Kelola testimoni alumni dan mitra akademik.',
                'columns' => ['nama', 'jabatan', 'urutan', 'is_published'],
                'fields' => [
                    'nama' => ['label' => 'Nama', 'type' => 'text', 'required' => true],
                    'jabatan' => ['label' => 'Jabatan', 'type' => 'text'],
                    'kutipan' => ['label' => 'Kutipan', 'type' => 'textarea', 'required' => true],
                    'foto' => ['label' => 'Foto (maks. 2 MB)', 'type' => 'file'],
                    'urutan' => ['label' => 'Urutan', 'type' => 'number'],
                    'is_published' => ['label' => 'Publikasikan', 'type' => 'checkbox'],
                ],
            ],
            'site-links' => [
                'model' => SiteLink::class,
                'controller' => SiteLinkController::class,
                'label' => 'Tautan Situs',
                'singular' => 'Tautan',
                'description' => 'Kelola tautan pada area footer.',
                'columns' => ['label', 'url', 'kategori', 'urutan', 'is_published'],
                'fields' => [
                    'label' => ['label' => 'Label', 'type' => 'text', 'required' => true],
                    'url' => ['label' => 'URL', 'type' => 'url', 'required' => true],
                    'kategori' => ['label' => 'Kategori', 'type' => 'text'],
                    'ikon' => ['label' => 'Ikon', 'type' => 'text'],
                    'urutan' => ['label' => 'Urutan', 'type' => 'number'],
                    'is_published' => ['label' => 'Publikasikan', 'type' => 'checkbox'],
                ],
            ],
            'users' => [
                'model' => User::class,
                'controller' => UserController::class,
                'label' => 'Pengguna',
                'singular' => 'Pengguna',
                'description' => 'Kelola akun admin dan editor.',
                'columns' => ['name', 'email', 'role', 'created_at'],
                'fields' => [
                    'name' => ['label' => 'Nama', 'type' => 'text', 'required' => true],
                    'email' => ['label' => 'Email', 'type' => 'email', 'required' => true],
                    'role' => ['label' => 'Peran', 'type' => 'select', 'options' => 'roles', 'required' => true],
                    'password' => ['label' => 'Kata Sandi', 'type' => 'password'],
                    'password_confirmation' => ['label' => 'Konfirmasi Kata Sandi', 'type' => 'password'],
                ],
            ],
        ];
    }

    public static function keys(): array
    {
        return array_keys(self::all());
    }

    public static function nav(): array
    {
        $icons = [
            'study-programs' => 'menu_book',
            'seminars' => 'event_note',
            'posts' => 'newspaper',
            'pages' => 'article',
            'facilities' => 'apartments',
            'hero-slides' => 'photo_library',
            'testimonials' => 'format_quote',
            'site-links' => 'link',
            'users' => 'group',
        ];

        $items = [];

        foreach (self::all() as $key => $meta) {
            $items[$key] = [
                'key' => $key,
                'label' => $meta['label'],
                'icon' => $icons[$key],
            ];
        }

        return $items;
    }

    public static function get(string $key): array
    {
        return self::all()[$key] ?? abort(404);
    }

    public static function options(string $name): array
    {
        return match ($name) {
            'jenjang' => config('portal.jenjang'),
            'jenis_seminar' => array_combine(config('portal.jenis_seminar'), config('portal.jenis_seminar')),
            'status_seminar' => config('portal.status_seminar'),
            'roles' => config('portal.roles'),
            'study_programs' => StudyProgram::orderBy('nama')->pluck('nama', 'id')->all(),
            default => [],
        };
    }

    public static function rules(string $key, bool $isUpdate, ?int $ignoreId = null): array
    {
        $meta = self::get($key);
        $table = (new $meta['model'])->getTable();
        $rules = [];

        foreach ($meta['fields'] as $name => $field) {
            $type = $field['type'];
            $required = ($field['required'] ?? false) === true && ! in_array($type, ['checkbox', 'file'], true);

            $rules[$name] = match ($type) {
                'checkbox' => ['boolean'],
                'file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:'.config('portal.unggah_gambar_maks_kb')],
                'number' => [($required ? 'required' : 'nullable'), 'integer', 'min:0'],
                'date' => [$required ? 'required' : 'nullable', 'date'],
                'datetime-local' => [$required ? 'required' : 'nullable', 'date'],
                'email' => ['required', 'email', 'max:255', Rule::unique($table, $name)->ignore($ignoreId)],
                'url' => [$required ? 'required' : 'nullable', 'url', 'max:255'],
                'select', 'relation' => ['required', Rule::in(array_keys(self::options($field['options'])))],
                'list' => [$required ? 'required' : 'nullable', 'array', 'min:1'],
                default => [$required ? 'required' : 'nullable', 'string', 'max:'.($type === 'textarea' ? 10000 : 255)],
            };

            if ($name === 'slug') {
                $rules[$name] = ['nullable', 'string', 'max:255', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', Rule::unique($table, 'slug')->ignore($ignoreId)];
            }
        }

        if ($key === 'users') {
            $rules['password'] = [$isUpdate ? 'nullable' : 'required', 'string', 'min:8', 'confirmed'];
            unset($rules['password_confirmation']);
        }

        return $rules;
    }

    public static function eye(string $key, string $column, mixed $value): string
    {
        if ($column === 'is_published' || $column === 'is_pengumuman') {
            return $value ? 'Ya' : 'Tidak';
        }

        if ($column === 'role') {
            return config('portal.roles.'.$value) ?? (string) $value;
        }

        if ($column === 'jenjang') {
            return config('portal.jenjang.'.$value) ?? (string) $value;
        }

        if ($column === 'status') {
            return config('portal.status_seminar.'.$value) ?? (string) $value;
        }

        if ($column === 'created_at' || $column === 'waktu') {
            return $value?->format('d/m/Y H:i') ?? '';
        }

        if ($column === 'tanggal') {
            return $value?->format('d/m/Y') ?? '';
        }

        return $value === null || $value === '' ? '—' : (string) $value;
    }
}
