<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Post;
use App\Models\Service;
use App\Models\VillagePotential;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GlobalSearchAndComplianceTest extends TestCase
{
    use RefreshDatabase;

    public function test_global_search_page_renders_and_finds_posts_and_services(): void
    {
        $category = Category::create(['name' => 'Berita Desa', 'slug' => 'berita-desa']);

        Post::create([
            'category_id' => $category->id,
            'title' => 'Pelatihan Pengelolaan Wisata Mangrove',
            'slug' => 'pelatihan-pengelolaan-wisata-mangrove',
            'content' => 'Kegiatan pelatihan masyarakat pesisir.',
            'published_at' => now()->subDay(),
        ]);

        Service::create([
            'title' => 'Surat Keterangan Usaha',
            'slug' => 'surat-keterangan-usaha',
            'category' => 'Ekonomi dan Sosial',
            'description' => 'Layanan penerbitan surat keterangan usaha warga.',
            'requirements' => 'KTP dan Pengantar RT',
            'is_active' => true,
        ]);

        $this->get('/cari')
            ->assertOk()
            ->assertSee('Cari');

        $this->get('/cari?q=Mangrove')
            ->assertOk()
            ->assertSee('Pelatihan Pengelolaan Wisata Mangrove');

        $this->get('/cari?q=Usaha')
            ->assertOk()
            ->assertSee('Surat Keterangan Usaha');
    }

    public function test_homepage_displays_sinergi_program_links_and_layanan_displays_free_notice(): void
    {
        Service::create([
            'title' => 'Surat Keterangan Domisili',
            'slug' => 'surat-keterangan-domisili',
            'category' => 'Kependudukan',
            'estimated_time' => '30 menit',
            'description' => 'Layanan surat domisili warga.',
            'requirements' => 'KTP dan KK',
            'is_active' => true,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Sinergi')
            ->assertSee('Pemkab Sinjai')
            ->assertSee('Cek DPT Online');

        $this->get('/layanan')
            ->assertOk()
            ->assertSee('Seluruh layanan administrasi desa tidak dipungut biaya.')
            ->assertSee('Waktu Penyelesaian Layanan')
            ->assertSee('30 menit')
            ->assertSee('Gratis');
    }

    public function test_potensi_page_renders_standardized_categories(): void
    {
        VillagePotential::create([
            'title' => 'Tambak Udang Vaname',
            'category' => 'Perikanan & Kelautan',
            'description' => 'Budidaya udang vaname pesisir.',
            'is_active' => true,
        ]);

        VillagePotential::create([
            'title' => 'Produksi Gula Aren',
            'category' => 'UMKM & Ekonomi Kreatif',
            'description' => 'Olahan gula aren khas desa.',
            'is_active' => true,
        ]);

        $this->get('/potensi')
            ->assertOk()
            ->assertSee('Perikanan & Kelautan')
            ->assertSee('UMKM & Ekonomi Kreatif');
    }
}
