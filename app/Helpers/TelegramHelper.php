<?php

namespace App\Helpers;

use Illuminate\Support\Facades\DB;

class TelegramHelper
{
    /**
     * Get the village/app name from settings table.
     */
    public static function getAppName(): string
    {
        try {
            $name = DB::table('settings')->where('key', 'village_name')->value('value');

            return $name ? "Desa {$name}" : config('app.name', 'Website Desa');
        } catch (\Exception $e) {
            return config('app.name', 'Website Desa');
        }
    }

    /**
     * Build the standard footer line.
     */
    public static function footer(): string
    {
        $appName = self::getAppName();
        $timezone = (string) config('app.timezone', 'Asia/Makassar');
        $tzLabel = match ($timezone) {
            'Asia/Jakarta' => 'WIB',
            'Asia/Makassar' => 'WITA',
            'Asia/Jayapura' => 'WIT',
            default => $timezone,
        };
        $date = now()->setTimezone($timezone)->locale('id')->translatedFormat('d M Y, H:i').' '.$tzLabel;

        return "\n\n🏢 {$appName}\n<i>🕒 {$date}</i>";
    }
}
