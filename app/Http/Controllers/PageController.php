<?php

namespace App\Http\Controllers;

use App\Models\Citizen;
use App\Models\Dusun;
use App\Models\Service;
use App\Models\VillageIndex;
use App\Models\VillagePotential;
use App\Support\FaqData;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;

class PageController extends Controller
{
    public function profil()
    {
        $totalDusun = Cache::remember('home_total_dusun', 3600, function () {
            return Dusun::count();
        });

        $totalPenduduk = Cache::remember('home_total_penduduk_real', 3600, function () {
            return Citizen::where('status', 'Aktif')->count();
        });

        $totalRt = Cache::remember('home_total_rt', 3600, function () {
            return (int) Dusun::sum('total_rt');
        });

        $totalRw = Cache::remember('home_total_rw', 3600, function () {
            return (int) Dusun::sum('total_rw');
        });

        $dusuns = Cache::remember('profil_dusuns_directory', 3600, function () {
            return Dusun::orderBy('name')->get();
        });

        return view('pages.profil', compact('totalDusun', 'totalPenduduk', 'totalRt', 'totalRw', 'dusuns'));
    }

    public function idm()
    {
        $villageIndices = Cache::remember('profil_village_indices', 3600, function () {
            if (! Schema::hasTable('village_indices')) {
                return collect();
            }

            return VillageIndex::orderByDesc('year')->get();
        });

        return view('pages.idm', compact('villageIndices'));
    }

    public function layanan()
    {
        $services = Cache::remember('services_list', 3600, function () {
            return Service::with('requirementItems')->active()->ordered()->get();
        });

        return view('pages.layanan', compact('services'));
    }

    public function kontak()
    {
        return view('pages.kontak');
    }

    public function privacyPolicy()
    {
        return view('pages.kebijakan_privasi');
    }

    public function faq()
    {
        $siteSettings = View::shared('site_settings', []);
        $faqs = FaqData::all(is_array($siteSettings) ? $siteSettings : []);

        return view('pages.faq', compact('faqs'));
    }

    public function sitemap()
    {
        return view('pages.peta_situs');
    }

    public function ppid()
    {
        return view('pages.ppid');
    }

    public function potensi()
    {
        $potentials = Cache::remember('potentials_list', 3600, function () {
            return VillagePotential::where('is_active', true)->latest()->get();
        });

        return view('pages.potensi', compact('potentials'));
    }
}
