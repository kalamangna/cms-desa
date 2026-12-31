<?php

namespace Tests\Feature;

use App\Models\Dataset;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DatasetTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_create_dataset(): void
    {
        $dataset = Dataset::create([
            'title' => 'Data Penduduk 2024',
            'slug' => 'data-penduduk-2024',
            'year' => 2024,
            'source' => 'BPS',
        ]);

        $this->assertDatabaseHas('datasets', [
            'title' => 'Data Penduduk 2024',
            'year' => 2024,
        ]);
    }

    public function test_can_soft_delete_dataset(): void
    {
        $dataset = Dataset::create([
            'title' => 'Data Penduduk 2024',
            'slug' => 'data-penduduk-2024',
            'year' => 2024,
        ]);

        $dataset->delete();

        $this->assertSoftDeleted($dataset);
    }

    public function test_csv_download_excludes_sensitive_columns_and_hardcoded_village(): void
    {
        $dataset = Dataset::create([
            'title' => 'Data Penduduk Publik',
            'slug' => 'data-penduduk-publik',
            'year' => 2025,
            'source_table' => 'citizens',
            'selected_columns' => ['gender', 'rt_rw', 'disability_type'],
        ]);

        $response = $this->get(route('datasets.download', ['type' => $dataset->slug]));
        $response->assertOk();

        $disposition = (string) $response->headers->get('Content-Disposition');
        $this->assertStringNotContainsString('kalamang', strtolower($disposition));
        $this->assertStringNotContainsString('desa_desa', $disposition);

        $content = $response->streamedContent();
        $this->assertStringContainsString('Jenis Kelamin', $content);
        $this->assertStringNotContainsString('RT / RW', $content);
        $this->assertStringNotContainsString('Disabilitas', $content);
    }
}
