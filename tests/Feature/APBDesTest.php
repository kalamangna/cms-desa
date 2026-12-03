<?php

namespace Tests\Feature;

use App\Http\Middleware\MinifyHtml;
use App\Models\BudgetCategory;
use App\Models\BudgetRealization;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class APBDesTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_create_budget_category(): void
    {
        BudgetCategory::create(['name' => 'Pendapatan', 'slug' => 'pendapatan']);
        $this->assertDatabaseHas('budget_categories', ['name' => 'Pendapatan']);
    }

    public function test_can_create_budget_realization(): void
    {
        $category = BudgetCategory::create(['name' => 'Pendapatan', 'slug' => 'pendapatan']);

        $realization = BudgetRealization::create([
            'budget_category_id' => $category->id,
            'title' => 'Dana Desa',
            'year' => 2024,
            'budget_amount' => 1000000000,
            'realization_amount' => 500000000,
        ]);

        $this->assertDatabaseHas('budget_realizations', [
            'title' => 'Dana Desa',
            'budget_amount' => 1000000000,
        ]);

        $this->assertEquals(50, $realization->percentage);
    }

    public function test_apbdes_page_renders_empty_state_when_no_categories(): void
    {
        Cache::flush();

        $this->get('/apbdes')
            ->assertOk()
            ->assertSee('Data APBDes Belum Tersedia');
    }

    public function test_apbdes_page_filters_realizations_by_selected_year(): void
    {
        $category = BudgetCategory::create(['name' => 'Pendapatan', 'slug' => 'pendapatan']);

        BudgetRealization::create([
            'budget_category_id' => $category->id,
            'title' => 'Dana Desa 2025',
            'year' => 2025,
            'budget_amount' => 100000000,
            'realization_amount' => 80000000,
        ]);

        BudgetRealization::create([
            'budget_category_id' => $category->id,
            'title' => 'Dana Desa 2026',
            'year' => 2026,
            'budget_amount' => 200000000,
            'realization_amount' => 150000000,
        ]);

        $this->get('/apbdes?year=2025')
            ->assertOk()
            ->assertSee('Dana Desa 2025')
            ->assertDontSee('Dana Desa 2026');

        $this->get('/apbdes?year=2026')
            ->assertOk()
            ->assertSee('Dana Desa 2026')
            ->assertDontSee('Dana Desa 2025');
    }

    public function test_apbdes_cache_invalidates_when_realization_is_deleted_and_restored(): void
    {
        $category = BudgetCategory::create(['name' => 'Pendapatan', 'slug' => 'pendapatan']);

        $realization = BudgetRealization::create([
            'budget_category_id' => $category->id,
            'title' => 'Dana Desa Aktif',
            'year' => (int) date('Y'),
            'budget_amount' => 100000000,
            'realization_amount' => 50000000,
        ]);

        $this->get('/apbdes')
            ->assertOk()
            ->assertSee('Dana Desa Aktif');

        $realization->delete();

        $this->get('/apbdes')
            ->assertOk()
            ->assertDontSee('Dana Desa Aktif');

        $realization->restore();

        $this->get('/apbdes')
            ->assertOk()
            ->assertSee('Dana Desa Aktif');
    }

    public function test_home_page_excludes_soft_deleted_budget_category_from_summary(): void
    {
        $category = BudgetCategory::create(['name' => 'Pendapatan', 'slug' => 'pendapatan']);

        BudgetRealization::create([
            'budget_category_id' => $category->id,
            'title' => 'Dana Desa Dihapus',
            'year' => (int) date('Y'),
            'budget_amount' => 500000000,
            'realization_amount' => 250000000,
        ]);

        $category->delete();

        $this->withoutMiddleware(MinifyHtml::class);

        $response = $this->get('/');
        $response->assertOk();

        $this->assertEquals(0, $response->viewData('budgetSummary')['pendapatan']['budget']);
    }
}
