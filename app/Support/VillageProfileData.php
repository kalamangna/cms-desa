<?php

namespace App\Support;

/**
 * Data statis luas wilayah (km², koma desimal) dan topografi 67 desa Kabupaten Sinjai
 * berdasarkan publikasi resmi BPS Kabupaten Sinjai:
 * - Kecamatan Sinjai Timur Dalam Angka (total 71,88 km² termasuk Kel. Samataring 4,50 km²)
 * - Kecamatan Sinjai Tengah Dalam Angka 2026 (total 129,70 km² termasuk Kel. Samaenre 8,67 km²)
 * - Kecamatan Sinjai Selatan Dalam Angka (total 131,99 km² termasuk Kel. Sangiasseri 16,72 km²)
 * - Kecamatan Sinjai Barat Dalam Angka (total 135,53 km² termasuk Kel. Balakia 3,70 & Tassililu 5,44 km²)
 * - Kecamatan Sinjai Borong Dalam Angka 2025 (total 66,97 km² termasuk Kel. Pasir Putih 10,12 km²)
 * - Kecamatan Tellulimpoe Dalam Angka 2024 (total 147,30 km² termasuk Kel. Mannanti 9,27 km²)
 * - Kecamatan Bulupoddo Dalam Angka 2026 (total 99,47 km²)
 * - Kecamatan Pulau Sembilan Dalam Angka (total 7,55 km²)
 * - Kabupaten Sinjai Dalam Angka 2025 Tabel 1.1.3 & 1.1.4 (Letak Geografi & Topografi Podes 2024)
 *
 * Seluruh 8 kecamatan lulus verifikasi checksum luas 0,00 km².
 * Topografi bernilai null menandakan kecamatan campuran (Dataran & Lereng/Puncak di Podes 2024)
 * yang membutuhkan verifikasi Tabel 1.1/1.3 PDF kecamatan terkait.
 */
class VillageProfileData
{
    /**
     * @var array<string, array<string, array{area: ?string, topography: ?string}>>
     */
    private const DATA = [
        // Total BPS: 71,88 km² (termasuk Kel. Samataring 4,50 km²)
        // Podes 2024: 5 Tepi Laut, 8 Lereng/Puncak, 5 Dataran (PDF kecamatan belum diunduh)
        'Sinjai Timur' => [
            'Biroro' => ['area' => '5,97', 'topography' => null],
            'Bongki Lengkese' => ['area' => '5,30', 'topography' => null],
            'Kaloling' => ['area' => '5,09', 'topography' => null],
            'Kampala' => ['area' => '6,09', 'topography' => null],
            'Lasiai' => ['area' => '7,14', 'topography' => null],
            'Panaikang' => ['area' => '4,72', 'topography' => null],
            'Pasimarannu' => ['area' => '3,40', 'topography' => null],
            'Pattalassang' => ['area' => '7,50', 'topography' => null],
            'Salohe' => ['area' => '3,22', 'topography' => null],
            'Sanjai' => ['area' => '8,20', 'topography' => null],
            'Saukang' => ['area' => '6,00', 'topography' => null],
            'Tongke-Tongke' => ['area' => '4,75', 'topography' => null],
        ],

        // Total BPS 2026: 129,70 km² (termasuk Kel. Samaenre 8,67 km²)
        // Podes 2024: 11/11 Lereng/Puncak (ketinggian Tabel 1.3 BPS 2026: 100-800 mdpl)
        'Sinjai Tengah' => [
            'Baru' => ['area' => '10,54', 'topography' => 'Perbukitan'],
            'Bonto' => ['area' => '7,44', 'topography' => 'Dataran Tinggi'],
            'Gantarang' => ['area' => '14,20', 'topography' => 'Dataran Tinggi'],
            'Kanrung' => ['area' => '6,18', 'topography' => 'Perbukitan'],
            'Kompang' => ['area' => '14,23', 'topography' => 'Dataran Tinggi'],
            'Mattunreng Tellue' => ['area' => '12,99', 'topography' => 'Perbukitan'],
            'Pattongko' => ['area' => '13,85', 'topography' => 'Dataran Tinggi'],
            'Saohiring' => ['area' => '16,30', 'topography' => 'Perbukitan'],
            'Saotanre' => ['area' => '13,85', 'topography' => 'Perbukitan'],
            'Saotengnga' => ['area' => '11,45', 'topography' => 'Perbukitan'],
        ],

        // Total BPS: 131,99 km² (termasuk Kel. Sangiasseri 16,72 km²)
        // Podes 2024: 8 Lereng/Puncak, 3 Dataran (PDF kecamatan belum diunduh)
        'Sinjai Selatan' => [
            'Alenangka' => ['area' => '8,70', 'topography' => null],
            'Aska' => ['area' => '8,03', 'topography' => null],
            'Bulukamase' => ['area' => '19,23', 'topography' => null],
            'Gareccing' => ['area' => '8,02', 'topography' => null],
            'Palae' => ['area' => '17,00', 'topography' => null],
            'Palangka' => ['area' => '9,20', 'topography' => null],
            'Polewali' => ['area' => '8,63', 'topography' => null],
            'Puncak' => ['area' => '9,02', 'topography' => null],
            'Songing' => ['area' => '9,25', 'topography' => null],
            'Talle' => ['area' => '18,19', 'topography' => null],
        ],

        // Total BPS: 135,53 km² (termasuk Kel. Balakia 3,70 km² & Kel. Tassililu 5,44 km²)
        // Podes 2024: 9/9 Lereng/Puncak
        'Sinjai Barat' => [
            'Arabika' => ['area' => '9,46', 'topography' => 'Pegunungan'],
            'Barania' => ['area' => '18,78', 'topography' => 'Pegunungan'],
            'Bonto Salama' => ['area' => '14,50', 'topography' => 'Pegunungan'],
            'Botolempangan' => ['area' => '18,22', 'topography' => 'Pegunungan'],
            'Gunung Perak' => ['area' => '22,99', 'topography' => 'Pegunungan'],
            'Terasa' => ['area' => '23,84', 'topography' => 'Pegunungan'],
            'Turungan Baji' => ['area' => '18,60', 'topography' => 'Pegunungan'],
        ],

        // Total BPS 2025: 66,97 km² (termasuk Kel. Pasir Putih 10,12 km²)
        // Podes 2024: 8/8 Lereng/Puncak (ketinggian Tabel 1.3 BPS 2025: 750-1000 mdpl)
        'Sinjai Borong' => [
            'Barambang' => ['area' => '14,03', 'topography' => 'Pegunungan'],
            'Batu Belerang' => ['area' => '9,05', 'topography' => 'Pegunungan'],
            'Biji Nangka' => ['area' => '3,00', 'topography' => 'Pegunungan'],
            'Bonto Katute' => ['area' => '15,63', 'topography' => 'Pegunungan'],
            'Bonto Sinala' => ['area' => '3,09', 'topography' => 'Pegunungan'],
            'Bonto Tengnga' => ['area' => '6,75', 'topography' => 'Pegunungan'],
            'Kassi Buleng' => ['area' => '5,30', 'topography' => 'Pegunungan'],
        ],

        // Total BPS 2024: 147,30 km² (termasuk Kel. Mannanti 9,27 km²)
        // Tabel 1.1.1 & 1.1.3 BPS 2024: 2 Pantai (Pattongko, Bua), ketinggian 50-450 mdpl
        'Tellulimpoe' => [
            'Bua' => ['area' => '11,58', 'topography' => 'Pesisir / Pantai'],
            'Era Baru' => ['area' => '11,23', 'topography' => 'Perbukitan'],
            'Kalobba' => ['area' => '20,69', 'topography' => 'Perbukitan'],
            'Lembang Lohe' => ['area' => '8,20', 'topography' => 'Perbukitan'],
            'Massaile' => ['area' => '6,19', 'topography' => 'Perbukitan'],
            'Pattongko' => ['area' => '25,21', 'topography' => 'Pesisir / Pantai'],
            'Samaturue' => ['area' => '9,72', 'topography' => 'Perbukitan'],
            'Saotengah' => ['area' => '6,15', 'topography' => 'Perbukitan'],
            'Sukamaju' => ['area' => '12,33', 'topography' => 'Dataran Rendah'],
            'Tellulimpoe' => ['area' => '26,73', 'topography' => 'Perbukitan'],
        ],

        // Total BPS 2026: 99,47 km²
        // Podes 2024: 7/7 Lereng/Puncak (ketinggian Tabel 1.3 BPS 2026: 103-655 mdpl)
        'Bulupoddo' => [
            'Bulu Tellue' => ['area' => '10,81', 'topography' => 'Dataran Tinggi'],
            'Duampanuae' => ['area' => '19,52', 'topography' => 'Perbukitan'],
            'Lamatti Riaja' => ['area' => '8,82', 'topography' => 'Perbukitan'],
            'Lamatti Riattang' => ['area' => '10,12', 'topography' => 'Perbukitan'],
            'Lamatti Riawang' => ['area' => '11,90', 'topography' => 'Perbukitan'],
            'Lappacinrana' => ['area' => '6,27', 'topography' => 'Perbukitan'],
            'Tompobulu' => ['area' => '32,03', 'topography' => 'Perbukitan'],
        ],

        // Total BPS: 7,55 km² (terverifikasi bps.go.id)
        // Podes 2024: 4/4 Tepi Laut
        'Pulau Sembilan' => [
            'Pulau Buhung Pitue' => ['area' => '2,15', 'topography' => 'Kepulauan'],
            'Pulau Harapan' => ['area' => '1,75', 'topography' => 'Kepulauan'],
            'Pulau Padaelo' => ['area' => '1,80', 'topography' => 'Kepulauan'],
            'Pulau Persatuan' => ['area' => '1,85', 'topography' => 'Kepulauan'],
        ],
    ];

    /**
     * Seluruh data statis desa per kecamatan.
     *
     * @return array<string, array<string, array{area: ?string, topography: ?string}>>
     */
    public static function all(): array
    {
        return self::DATA;
    }

    /**
     * Cari data statis luas wilayah dan topografi berdasarkan nama kecamatan dan desa.
     *
     * @return array{area: ?string, topography: ?string}|null
     */
    public static function find(?string $districtName, ?string $villageName): ?array
    {
        $villageKey = self::normalize($villageName, ['desa', 'kelurahan', 'pulau']);
        $districtKey = self::normalize($districtName, ['kecamatan', 'kec.']);

        if ($villageKey === '' || $districtKey === '') {
            return null;
        }

        foreach (self::DATA as $district => $villages) {
            if (self::normalize($district, []) !== $districtKey) {
                continue;
            }

            foreach ($villages as $village => $profile) {
                if (self::normalize($village, ['pulau']) === $villageKey) {
                    return $profile;
                }
            }
        }

        return null;
    }

    /**
     * Normalisasi nama wilayah agar toleran terhadap awalan, spasi, dan huruf besar/kecil.
     *
     * @param  list<string>  $prefixes
     */
    private static function normalize(?string $value, array $prefixes): string
    {
        $normalized = mb_strtolower(trim((string) $value));
        if ($normalized === '') {
            return '';
        }

        if ($prefixes !== []) {
            $pattern = '/^(?:'.implode('|', array_map(fn (string $p): string => preg_quote($p, '/'), $prefixes)).')\s+/iu';
            $normalized = trim((string) preg_replace($pattern, '', $normalized));
        }

        return (string) preg_replace('/[^a-z0-9]/u', '', $normalized);
    }
}
