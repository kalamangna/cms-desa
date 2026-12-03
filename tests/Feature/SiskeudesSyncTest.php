<?php

namespace Tests\Feature;

use App\Exceptions\SiskeudesException;
use App\Filament\Resources\BudgetCategories\BudgetCategoryResource;
use App\Filament\Resources\BudgetRealizations\BudgetRealizationResource;
use App\Models\BudgetCategory;
use App\Models\BudgetRealization;
use App\Models\Setting;
use App\Services\SiskeudesService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class SiskeudesSyncTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'services.siskeudes.base_url' => 'https://siskeudes.example.test',
            'services.siskeudes.api_key' => 'test-siskeudes-key',
            'services.siskeudes.timeout' => 30,
            'services.siskeudes.verify_ssl' => true,
        ]);
    }

    public function test_sync_village_year_aggregates_and_paginates_correctly(): void
    {
        Http::fake([
            'https://siskeudes.example.test/api/v1/apbdes/rincian*' => function (Request $request) {
                $page = (int) ($request->data()['page'] ?? 1);

                if ($page === 1) {
                    return Http::response([
                        'status' => true,
                        'data' => [
                            [
                                'Kd_Rincian' => '4.2.1.01.',
                                'nama_rekening' => 'Dana Desa',
                                'anggaran_akhir' => 300000000,
                            ],
                            [
                                'Kd_Rincian' => '5.1.1.01.',
                                'nama_rekening' => 'Penghasilan Tetap Kepala Desa',
                                'anggaran_akhir' => 40000000,
                            ],
                            [
                                'Kd_Rincian' => '5.1.2.01.',
                                'nama_rekening' => 'Penghasilan Tetap Perangkat Desa',
                                'anggaran_akhir' => 60000000,
                            ],
                        ],
                        'meta' => ['page' => 1, 'total_page' => 2],
                    ]);
                }

                return Http::response([
                    'status' => true,
                    'data' => [
                        [
                            'Kd_Rincian' => '5.2.1.01.',
                            'nama_rekening' => 'Belanja Alat Tulis Kantor',
                            'anggaran_akhir' => 25000000,
                        ],
                        [
                            'Kd_Rincian' => '6.1.1.01.',
                            'nama_rekening' => 'SILPA Tahun Sebelumnya',
                            'anggaran_akhir' => 15000000,
                        ],
                        [
                            'Kd_Rincian' => '6.2.1.01.',
                            'nama_rekening' => 'Penyertaan Modal Desa',
                            'anggaran_akhir' => 10000000,
                        ],
                    ],
                    'meta' => ['page' => 2, 'total_page' => 2],
                ]);
            },
            'https://siskeudes.example.test/api/v1/transaksi/bku*' => Http::response([
                'status' => true,
                'data' => [
                    ['Kd_Rincian' => '4.2.1.01.', 'debet' => 0, 'kredit' => 250000000],
                    ['Kd_Rincian' => '5.1.1.01.', 'debet' => 30000000, 'kredit' => 0],
                    ['Kd_Rincian' => '5.1.2.01.', 'debet' => 45000000, 'kredit' => 5000000],
                    ['Kd_Rincian' => '5.2.1.01.', 'debet' => 20000000, 'kredit' => 0],
                    ['Kd_Rincian' => '6.1.1.01.', 'debet' => 0, 'kredit' => 15000000],
                    ['Kd_Rincian' => '6.2.1.01.', 'debet' => 10000000, 'kredit' => 0],
                    // Akun neraca non-APBDes harus diabaikan
                    ['Kd_Rincian' => '1.1.1.01.', 'debet' => 500000000, 'kredit' => 0],
                    ['Kd_Rincian' => '3.1.1.01.', 'debet' => 0, 'kredit' => 15000000],
                ],
                'meta' => ['page' => 1, 'total_page' => 1],
            ]),
        ]);

        $service = app(SiskeudesService::class);
        $result = $service->syncVillageYear('01.2003.', 2026);

        $this->assertSame(2026, $result['year']);
        $this->assertSame(5, $result['synced_count']);
        $this->assertSame(0, $result['deleted_count']);

        $danaDesa = BudgetRealization::where('external_code', '4.2.1.01.')->first();
        $this->assertNotNull($danaDesa);
        $this->assertSame(BudgetRealization::SOURCE_SISKEUDES, $danaDesa->source);
        $this->assertSame(300000000.0, $danaDesa->budget_amount);
        $this->assertSame(250000000.0, $danaDesa->realization_amount);
        $this->assertNotNull($danaDesa->synced_at);

        $belanjaPegawai = BudgetRealization::where('external_code', '5.1.')->first();
        $this->assertNotNull($belanjaPegawai);
        $this->assertSame('Belanja Pegawai', $belanjaPegawai->title);
        $this->assertSame(100000000.0, $belanjaPegawai->budget_amount);
        $this->assertSame(70000000.0, $belanjaPegawai->realization_amount);

        $penerimaanPembiayaan = BudgetRealization::where('external_code', '6.1.1.01.')->first();
        $this->assertNotNull($penerimaanPembiayaan);
        $this->assertSame(15000000.0, $penerimaanPembiayaan->realization_amount);

        $pengeluaranPembiayaan = BudgetRealization::where('external_code', '6.2.1.01.')->first();
        $this->assertNotNull($pengeluaranPembiayaan);
        $this->assertSame(10000000.0, $pengeluaranPembiayaan->realization_amount);
    }

    public function test_sync_is_idempotent_and_cleans_up_stale_and_legacy_manual_records(): void
    {
        $catPendapatan = BudgetCategory::create(['name' => 'Pendapatan', 'slug' => 'pendapatan']);

        $legacyManualRecord = BudgetRealization::create([
            'budget_category_id' => $catPendapatan->id,
            'title' => 'Pendapatan Manual Lama',
            'year' => 2026,
            'budget_amount' => 10000000,
            'realization_amount' => 5000000,
            'source' => BudgetRealization::SOURCE_MANUAL,
        ]);

        $staleSiskeudes = BudgetRealization::create([
            'budget_category_id' => $catPendapatan->id,
            'title' => 'Pos Lama',
            'year' => 2026,
            'budget_amount' => 5000000,
            'realization_amount' => 0,
            'source' => BudgetRealization::SOURCE_SISKEUDES,
            'external_code' => '4.9.9.99.',
        ]);

        $trashedSiskeudes = BudgetRealization::create([
            'budget_category_id' => $catPendapatan->id,
            'title' => 'Dana Desa Lama',
            'year' => 2026,
            'budget_amount' => 100000000,
            'realization_amount' => 0,
            'source' => BudgetRealization::SOURCE_SISKEUDES,
            'external_code' => '4.2.1.01.',
        ]);
        $trashedSiskeudes->delete();

        Http::fake([
            'https://siskeudes.example.test/api/v1/apbdes/rincian*' => Http::response([
                'status' => true,
                'data' => [
                    [
                        'Kd_Rincian' => '4.2.1.01.',
                        'nama_rekening' => 'Dana Desa',
                        'anggaran_akhir' => 350000000,
                    ],
                ],
                'meta' => ['page' => 1, 'total_page' => 1],
            ]),
            'https://siskeudes.example.test/api/v1/transaksi/bku*' => Http::response([
                'status' => true,
                'data' => [
                    ['Kd_Rincian' => '4.2.1.01.', 'debet' => 0, 'kredit' => 200000000],
                ],
                'meta' => ['page' => 1, 'total_page' => 1],
            ]),
        ]);

        $result = app(SiskeudesService::class)->syncVillageYear('01.2003.', 2026);

        $this->assertSame(1, $result['synced_count']);
        $this->assertSame(2, $result['deleted_count']);

        $this->assertSoftDeleted('budget_realizations', [
            'id' => $legacyManualRecord->id,
        ]);

        $this->assertSoftDeleted('budget_realizations', [
            'id' => $staleSiskeudes->id,
        ]);

        $restored = BudgetRealization::find($trashedSiskeudes->id);
        $this->assertNotNull($restored);
        $this->assertSame(350000000.0, $restored->budget_amount);
        $this->assertSame(200000000.0, $restored->realization_amount);
    }

    public function test_apbdes_admin_resources_disable_manual_input(): void
    {
        $this->assertFalse(BudgetRealizationResource::canCreate());
        $this->assertFalse(BudgetRealizationResource::canDeleteAny());
        $this->assertFalse(BudgetCategoryResource::shouldRegisterNavigation());
        $this->assertFalse(BudgetCategoryResource::canCreate());
    }

    public function test_sync_throws_exception_when_api_key_invalid_or_missing(): void
    {
        config(['services.siskeudes.api_key' => '']);

        $this->expectException(SiskeudesException::class);
        app(SiskeudesService::class)->syncVillageYear('01.2003.', 2026);
    }

    public function test_sync_throws_exception_on_unauthorized_response(): void
    {
        Http::fake([
            'https://siskeudes.example.test/*' => Http::response(['status' => false], 401),
        ]);

        $this->expectException(SiskeudesException::class);
        app(SiskeudesService::class)->checkVillage('01.2003.', 2026);
    }

    public function test_artisan_command_respects_enabled_setting(): void
    {
        Http::fake([
            'https://siskeudes.example.test/api/v1/apbdes/rincian*' => Http::response([
                'status' => true,
                'data' => [
                    [
                        'Kd_Rincian' => '4.2.1.01.',
                        'nama_rekening' => 'Dana Desa',
                        'anggaran_akhir' => 120000000,
                    ],
                ],
                'meta' => ['page' => 1, 'total_page' => 1],
            ]),
            'https://siskeudes.example.test/api/v1/transaksi/bku*' => Http::response([
                'status' => true,
                'data' => [],
                'meta' => ['page' => 1, 'total_page' => 1],
            ]),
        ]);

        Setting::updateOrCreate(['key' => 'siskeudes_enabled'], ['value' => '0']);
        Setting::updateOrCreate(['key' => 'siskeudes_kd_desa'], ['value' => '01.2003.']);

        $this->artisan('siskeudes:sync', ['--year' => 2026])
            ->expectsOutput('Sinkronisasi Siskeudes tidak aktif di pengaturan.')
            ->assertExitCode(0);

        $this->assertDatabaseCount('budget_realizations', 0);

        Setting::updateOrCreate(['key' => 'siskeudes_enabled'], ['value' => '1']);

        $this->artisan('siskeudes:sync', ['--year' => 2026])
            ->assertExitCode(0);

        $this->assertDatabaseHas('budget_realizations', [
            'year' => 2026,
            'source' => BudgetRealization::SOURCE_SISKEUDES,
            'external_code' => '4.2.1.01.',
        ]);
    }
}
