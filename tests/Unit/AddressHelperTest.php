<?php

namespace Tests\Unit;

use App\Helpers\AddressHelper;
use PHPUnit\Framework\TestCase;

class AddressHelperTest extends TestCase
{
    public function test_format_short_joins_address_and_postal_code(): void
    {
        $result = AddressHelper::formatShort([
            'village_address' => ' Jalan Cendana No. 1, Dusun Mattirowalie ',
            'village_postal_code' => ' 92654 ',
        ]);

        $this->assertSame('Jalan Cendana No. 1, Dusun Mattirowalie, Kode Pos 92654', $result);
    }

    public function test_format_short_handles_missing_address_or_postal_code(): void
    {
        $this->assertSame('Kode Pos 92654', AddressHelper::formatShort([
            'village_address' => '   ',
            'village_postal_code' => '92654',
        ]));

        $this->assertSame('Jalan Merdeka', AddressHelper::formatShort([
            'village_address' => 'Jalan Merdeka',
            'village_postal_code' => '',
        ]));

        $this->assertSame('', AddressHelper::formatShort([]));
    }

    public function test_format_region_normalizes_prefixes_and_appends_postal_code(): void
    {
        $result = AddressHelper::formatRegion([
            'village_name' => 'Lappacinrana',
            'district_name' => 'Kecamatan Bulupoddo',
            'regency_name' => 'Kabupaten Sinjai',
            'village_postal_code' => '92654',
        ]);

        $this->assertSame('Desa Lappacinrana, Kec. Bulupoddo, Kab. Sinjai 92654', $result);
    }

    public function test_format_region_preserves_kelurahan_and_kota_prefixes(): void
    {
        $result = AddressHelper::formatRegion([
            'village_name' => 'Kelurahan Balangnipa',
            'district_name' => 'Sinjai Utara',
            'regency_name' => 'Kota Makassar',
            'village_postal_code' => '92612',
        ]);

        $this->assertSame('Kelurahan Balangnipa, Kec. Sinjai Utara, Kota Makassar 92612', $result);
    }

    public function test_format_region_falls_back_to_postal_code_label_without_regency(): void
    {
        $result = AddressHelper::formatRegion([
            'village_name' => 'Massaile',
            'village_postal_code' => '92681',
        ]);

        $this->assertSame('Desa Massaile, Kode Pos 92681', $result);
    }
}
