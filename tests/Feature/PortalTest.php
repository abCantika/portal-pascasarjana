<?php

namespace Tests\Feature;

use App\Models\Page;
use App\Models\Post;
use App\Models\Seminar;
use App\Models\SiteLink;
use App\Models\StudyProgram;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortalTest extends TestCase
{
    use RefreshDatabase;

    public function test_beranda_menampilkan_konten_dari_database(): void
    {
        $program = StudyProgram::factory()->create(['nama' => 'Magister Uji Publik']);
        Seminar::factory()->create([
            'study_program_id' => $program->id,
            'judul' => 'Seminar Uji Publik',
            'waktu' => now()->addDays(3),
        ]);
        Page::factory()->create([
            'judul' => 'Sambutan Direktur',
            'slug' => 'sambutan-direktur',
            'konten' => 'Sambutan dari database',
            'penulis' => 'Direktur Uji',
            'jabatan' => 'Direktur',
        ]);
        SiteLink::factory()->create([
            'label' => 'Tautan Uji Publik',
            'url' => 'https://example.test/tautan',
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Seminar Uji Publik')
            ->assertSee('Sambutan dari database')
            ->assertSee('Tautan Uji Publik');
    }

    public function test_filter_jenjang_dan_pencarian_seminar_menggunakan_database(): void
    {
        $s2 = StudyProgram::factory()->create(['jenjang' => 'S2']);
        $s3 = StudyProgram::factory()->create(['jenjang' => 'S3']);

        Seminar::factory()->create([
            'study_program_id' => $s2->id,
            'judul' => 'Ketahanan Pangan Berbasis Citra',
            'pemateri' => 'Prof. Andi Uji',
            'waktu' => now()->addWeek(),
        ]);
        Seminar::factory()->create([
            'study_program_id' => $s3->id,
            'judul' => 'Model Prediksi Iklim Tropis',
            'pemateri' => 'Dr. Siti Uji',
            'waktu' => now()->addWeeks(2),
        ]);
        Seminar::factory()->unpublished()->create([
            'study_program_id' => $s2->id,
            'judul' => 'Seminar Tersembunyi',
            'waktu' => now()->addWeek(),
        ]);

        $this->get('/jadwal-seminar?jenjang=S2')
            ->assertOk()
            ->assertSee('Ketahanan Pangan Berbasis Citra')
            ->assertDontSee('Model Prediksi Iklim Tropis')
            ->assertDontSee('Seminar Tersembunyi');

        $this->get('/jadwal-seminar?q=andi')
            ->assertOk()
            ->assertSee('Ketahanan Pangan Berbasis Citra')
            ->assertDontSee('Model Prediksi Iklim Tropis');
    }

    public function test_profil_membaca_visi_dan_misi_dari_database(): void
    {
        Page::factory()->create(['slug' => 'visi', 'judul' => 'Visi', 'konten' => 'Visi Uji Pascasarjana']);
        Page::factory()->create(['slug' => 'misi', 'judul' => 'Misi', 'konten' => "Misi Pertama\nMisi Kedua"]);

        $this->get('/profil')
            ->assertOk()
            ->assertSee('Visi Uji Pascasarjana')
            ->assertSee('Misi Pertama')
            ->assertSee('Misi Kedua');
    }

    public function test_slug_otomatif_unik_untuk_judul_yang_sama(): void
    {
        $pertama = Post::factory()->create(['judul' => 'Judul Sama Uji']);
        $kedua = Post::factory()->create(['judul' => 'Judul Sama Uji']);

        $this->assertSame('judul-sama-uji', $pertama->slug);
        $this->assertSame('judul-sama-uji-2', $kedua->slug);
    }
}
