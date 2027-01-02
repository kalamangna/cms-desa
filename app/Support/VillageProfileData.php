<?php

namespace App\Support;

/**
 * Pembaca data statis profil (luas km², topografi, kode pos, kode adm4, domain) dan spasial
 * (titik pusat, GeoJSON) desa Kabupaten Sinjai dari database/data/village_profiles.json.
 */
class VillageProfileData
{
    /**
     * @var array<string, array<string, array{area: ?string, topography: ?string, postal_code: ?string, adm4_code: ?string, domain: ?string, latitude: ?float, longitude: ?float, geojson: mixed}>>|null
     */
    private static ?array $cache = null;

    /**
     * Seluruh data statis desa per kecamatan.
     *
     * @return array<string, array<string, array{area: ?string, topography: ?string, postal_code: ?string, adm4_code: ?string, domain: ?string, latitude: ?float, longitude: ?float, geojson: mixed}>>
     */
    public static function all(): array
    {
        if (self::$cache !== null) {
            return self::$cache;
        }

        $path = __DIR__.'/../../database/data/village_profiles.json';
        if (! is_file($path)) {
            return self::$cache = [];
        }

        $decoded = json_decode((string) file_get_contents($path), true);
        self::$cache = is_array($decoded['desa'] ?? null) ? $decoded['desa'] : [];

        return self::$cache;
    }

    /**
     * Cari data profil dan spasial berdasarkan nama kecamatan dan desa.
     *
     * @return array{area: ?string, topography: ?string, postal_code: ?string, adm4_code: ?string, domain: ?string, latitude: ?float, longitude: ?float, geojson: mixed}|null
     */
    public static function find(?string $districtName, ?string $villageName): ?array
    {
        $villageKey = self::normalize($villageName, ['desa', 'kelurahan', 'pulau']);
        $districtKey = self::normalize($districtName, ['kecamatan', 'kec.']);

        if ($villageKey === '' || $districtKey === '') {
            return null;
        }

        foreach (self::all() as $district => $villages) {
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
     * Kembalikan pasangan key/value settings bawaan (luas, topografi, kode pos, titik pusat, GeoJSON)
     * yang tersedia untuk desa tertentu. Nilai kosong tidak disertakan.
     *
     * @return array<string, string>
     */
    public static function defaultsFor(?string $districtName, ?string $villageName): array
    {
        $profile = self::find($districtName, $villageName);
        if ($profile === null) {
            return [];
        }

        $raw = [
            'village_area' => $profile['area'] ?? null,
            'village_topography' => $profile['topography'] ?? null,
            'village_postal_code' => $profile['postal_code'] ?? null,
            'village_latitude' => ($profile['latitude'] ?? null) !== null ? (string) $profile['latitude'] : null,
            'village_longitude' => ($profile['longitude'] ?? null) !== null ? (string) $profile['longitude'] : null,
            'village_geojson' => is_array($profile['geojson'] ?? null)
                ? json_encode($profile['geojson'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
                : null,
        ];

        return array_filter($raw, fn (?string $value): bool => $value !== null && $value !== '');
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
