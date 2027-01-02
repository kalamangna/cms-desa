<?php

namespace Database\Seeders;

use App\Models\Setting;
use App\Services\LetterNumberService;
use App\Support\VillageProfileData;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $this->command?->info('Menyiapkan pengaturan dasar netral untuk website desa baru...');

        $settings = [
            ['key' => 'province_name', 'value' => 'Sulawesi Selatan'],
            ['key' => 'regency_name', 'value' => 'Kabupaten Sinjai'],
            ['key' => 'primary_color', 'value' => '#10b981'],
            ['key' => 'tte_village_code', 'value' => 'DESA'],
            ['key' => 'tte_letter_number_format', 'value' => LetterNumberService::DEFAULT_FORMAT],
        ];

        foreach ($settings as $setting) {
            Setting::firstOrCreate(
                ['key' => $setting['key']],
                ['value' => $setting['value']]
            );
        }

        $filled = $this->seedVillageDefaults();

        $this->command?->info('Berhasil menyiapkan '.count($settings).' pengaturan dasar dan '.$filled.' data profil/spasial desa.');
    }

    /**
     * Isi otomatis luas, topografi, kode pos, titik pusat, dan GeoJSON bila identitas desa sudah tersedia
     * dan nilainya masih kosong.
     */
    private function seedVillageDefaults(): int
    {
        $district = Setting::where('key', 'district_name')->value('value');
        $village = Setting::where('key', 'village_name')->value('value');
        $filled = 0;

        foreach (VillageProfileData::defaultsFor($district, $village) as $key => $value) {
            $existing = trim((string) Setting::where('key', $key)->value('value'));
            if ($existing === '') {
                Setting::updateOrCreate(['key' => $key], ['value' => $value]);
                $filled++;
            }
        }

        return $filled;
    }
}
