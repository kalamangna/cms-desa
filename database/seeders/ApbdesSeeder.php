<?php

namespace Database\Seeders;

use App\Models\BudgetCategory;
use App\Models\BudgetRealization;
use Illuminate\Database\Seeder;

class ApbdesSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->isProduction()) {
            throw new \RuntimeException('ApbdesSeeder tidak boleh dijalankan di lingkungan production.');
        }

        $this->command?->info('Membersihkan dan membuat data contoh APBDes...');

        BudgetRealization::withTrashed()->forceDelete();

        // Pertahankan kategori dasar (Pendapatan, Belanja, Pembiayaan) dari MasterCategorySeeder
        $catPendapatan = BudgetCategory::withTrashed()->firstOrCreate(
            ['slug' => 'pendapatan'],
            ['name' => 'Pendapatan']
        );
        $catBelanja = BudgetCategory::withTrashed()->firstOrCreate(
            ['slug' => 'belanja'],
            ['name' => 'Belanja']
        );
        BudgetCategory::withTrashed()->firstOrCreate(
            ['slug' => 'pembiayaan'],
            ['name' => 'Pembiayaan']
        );

        $pendapatanData = [
            ['title' => 'Pendapatan Asli Desa (PADes)', 'budget_amount' => 150000000, 'realization_amount' => 145000000],
            ['title' => 'Dana Desa (DD)', 'budget_amount' => 850000000, 'realization_amount' => 850000000],
            ['title' => 'Alokasi Dana Desa (ADD)', 'budget_amount' => 450000000, 'realization_amount' => 450000000],
            ['title' => 'Bagi Hasil Pajak & Retribusi', 'budget_amount' => 75000000, 'realization_amount' => 70000000],
            ['title' => 'Bantuan Keuangan Provinsi', 'budget_amount' => 130000000, 'realization_amount' => 130000000],
        ];

        $currentYear = now()->year;

        foreach ($pendapatanData as $p) {
            BudgetRealization::create([
                'budget_category_id' => $catPendapatan->id,
                'title' => $p['title'],
                'year' => $currentYear,
                'budget_amount' => $p['budget_amount'],
                'realization_amount' => $p['realization_amount'],
            ]);
        }

        $belanjaData = [
            ['title' => 'Penyelenggaraan Pemerintahan Desa', 'budget_amount' => 480000000, 'realization_amount' => 450000000],
            ['title' => 'Pelaksanaan Pembangunan Desa', 'budget_amount' => 650000000, 'realization_amount' => 600000000],
            ['title' => 'Pembinaan Kemasyarakatan', 'budget_amount' => 120000000, 'realization_amount' => 110000000],
            ['title' => 'Pemberdayaan Masyarakat', 'budget_amount' => 150000000, 'realization_amount' => 135000000],
            ['title' => 'Penanggulangan Bencana, Darurat & Mendesak', 'budget_amount' => 100000000, 'realization_amount' => 80000000],
        ];

        foreach ($belanjaData as $b) {
            BudgetRealization::create([
                'budget_category_id' => $catBelanja->id,
                'title' => $b['title'],
                'year' => $currentYear,
                'budget_amount' => $b['budget_amount'],
                'realization_amount' => $b['realization_amount'],
            ]);
        }

        $this->command?->info('Berhasil menyuntikkan data contoh APBDes.');
    }
}
