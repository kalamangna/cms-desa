<?php

namespace Database\Seeders;

use App\Models\PopupInfographic;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class PopupInfographicSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->isProduction()) {
            throw new \RuntimeException('PopupInfographicSeeder tidak boleh dijalankan di lingkungan production.');
        }

        $this->command?->info('Membersihkan dan membuat data contoh Popup Infografis...');

        PopupInfographic::query()->delete();

        // Pastikan direktori popup-infographics ada
        if (! Storage::disk('public')->exists('popup-infographics')) {
            Storage::disk('public')->makeDirectory('popup-infographics');
        }
        // Salin meta.webp sebagai dummy jika belum ada
        if (! Storage::disk('public')->exists('popup-infographics/meta.webp') && file_exists(public_path('img/meta.webp'))) {
            Storage::disk('public')->put('popup-infographics/meta.webp', file_get_contents(public_path('img/meta.webp')));
        }

        // 2. Popup Infografis
        $popups = [
            [
                'title' => 'Selamat Datang di Website Resmi Desa',
                'image' => 'popup-infographics/meta.webp',
                'sort_order' => 1,
                'is_active' => true,
            ],
        ];

        foreach ($popups as $popup) {
            PopupInfographic::create($popup);
        }

        $this->command?->info('Berhasil menyuntikkan 1 Popup Infografis.');
    }
}
