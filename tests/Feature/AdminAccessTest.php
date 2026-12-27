<?php

namespace Tests\Feature;

use App\Models\Seminar;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_dan_logout_admin(): void
    {
        $admin = User::factory()->admin()->create([
            'email' => 'admin.uji@uri.test',
            'password' => Hash::make('kata-sandi-uji'),
        ]);

        $this->get('/login')->assertOk()->assertSee('Masuk Administrator');
        $this->get('/admin')->assertRedirect('/login');

        $this->from('/login')->post('/login', [
            'email' => $admin->email,
            'password' => 'salah',
        ])->assertSessionHasErrors('email');

        $this->post('/login', [
            'email' => $admin->email,
            'password' => 'kata-sandi-uji',
        ])->assertRedirect('/admin');

        $this->assertAuthenticatedAs($admin);

        $this->get('/admin')->assertOk();
        $this->post('/admin/logout')->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_login_dibatasi_setelah_lima_kegagalan(): void
    {
        RateLimiter::clear('salah@uri.test|127.0.0.1');

        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', [
                'email' => 'salah@uri.test',
                'password' => 'salah',
            ])->assertSessionHasErrors('email');
        }

        $this->post('/login', [
            'email' => 'salah@uri.test',
            'password' => 'salah',
        ])->assertStatus(429);
    }

    public function test_editor_hanya_dapat_mengelola_berita_dan_pengumuman(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)
            ->get('/admin')
            ->assertOk()
            ->assertSee('Berita & Pengumuman Terbaru');

        $this->actingAs($editor)->get('/admin/posts')->assertOk();
        $this->actingAs($editor)->get('/admin/posts/create')->assertOk();

        foreach (['seminars', 'study-programs', 'pages', 'facilities', 'hero-slides', 'testimonials', 'site-links', 'users'] as $key) {
            $this->actingAs($editor)->get('/admin/'.$key)->assertForbidden();
        }
    }

    public function test_admin_crud_seminar_dengan_validasi(): void
    {
        $admin = User::factory()->admin()->create();
        $program = StudyProgram::factory()->create();

        $this->actingAs($admin)->post('/admin/seminars', [])->assertSessionHasErrors([
            'study_program_id', 'judul', 'jenis', 'pemateri', 'waktu', 'lokasi', 'deskripsi', 'status',
        ]);

        $response = $this->actingAs($admin)->post('/admin/seminars', [
            'study_program_id' => $program->id,
            'judul' => 'Seminar Validasi Uji',
            'jenis' => config('portal.jenis_seminar')[0],
            'pemateri' => 'Dr. Uji',
            'waktu' => now()->addMonth()->format('Y-m-d\TH:i'),
            'lokasi' => 'Auditorium',
            'deskripsi' => 'Deskripsi seminar uji.',
            'status' => 'terjadwal',
            'is_published' => 1,
        ]);

        $response->assertRedirect('/admin/seminars');
        $this->assertDatabaseHas('seminars', [
            'judul' => 'Seminar Validasi Uji',
            'study_program_id' => $program->id,
            'slug' => 'seminar-validasi-uji',
        ]);

        $seminar = Seminar::where('slug', 'seminar-validasi-uji')->firstOrFail();
        $this->actingAs($admin)
            ->put('/admin/seminars/'.$seminar->getKey(), [
                'study_program_id' => $program->id,
                'judul' => 'Seminar Validasi Uji Diperbarui',
                'jenis' => config('portal.jenis_seminar')[0],
                'pemateri' => 'Dr. Uji',
                'waktu' => now()->addMonth()->format('Y-m-d\TH:i'),
                'lokasi' => 'Auditorium',
                'deskripsi' => 'Deskripsi diperbarui.',
                'status' => 'selesai',
            ])
            ->assertRedirect('/admin/seminars');

        $this->assertDatabaseHas('seminars', ['judul' => 'Seminar Validasi Uji Diperbarui', 'status' => 'selesai']);

        $this->actingAs($admin)
            ->delete('/admin/seminars/'.$seminar->getKey())
            ->assertRedirect('/admin/seminars');

        $this->assertDatabaseMissing('seminars', ['id' => $seminar->getKey()]);
    }

    public function test_editor_dapat_membuat_berita_dengan_validasi(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)->post('/admin/posts', [])->assertSessionHasErrors(['judul', 'tanggal']);

        $this->actingAs($editor)->post('/admin/posts', [
            'judul' => 'Berita Dari Editor',
            'tanggal' => now()->format('Y-m-d'),
            'ringkasan' => 'Ringkasan uji.',
            'isi' => "Paragraf pertama.\nParagraf kedua.",
            'is_pengumuman' => 1,
            'is_published' => 1,
        ])->assertRedirect('/admin/posts');

        $this->assertDatabaseHas('posts', [
            'judul' => 'Berita Dari Editor',
            'slug' => 'berita-dari-editor',
            'is_pengumuman' => true,
        ]);
    }
}
