<?php

namespace App\Http\Controllers;

use App\Models\Citizen;
use App\Models\Document;
use App\Models\Dusun;
use App\Models\InformationRequest;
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
        $documentCountsRaw = Document::query()
            ->selectRaw('information_classification, COUNT(*) as total')
            ->groupBy('information_classification')
            ->pluck('total', 'information_classification');

        $documentCounts = [
            'berkala' => (int) ($documentCountsRaw['berkala'] ?? 0),
            'serta_merta' => (int) ($documentCountsRaw['serta_merta'] ?? 0),
            'setiap_saat' => (int) ($documentCountsRaw['setiap_saat'] ?? 0),
            'total' => (int) $documentCountsRaw->sum(),
        ];

        $ppidCountsRaw = InformationRequest::query()
            ->whereYear('created_at', (int) date('Y'))
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $ppidSummary = [
            'year' => (int) date('Y'),
            'total' => (int) $ppidCountsRaw->sum(),
            'completed' => (int) ($ppidCountsRaw['Selesai'] ?? 0),
            'processing' => (int) ($ppidCountsRaw['Diproses'] ?? 0),
            'waiting' => (int) ($ppidCountsRaw['Menunggu'] ?? 0),
            'rejected' => (int) ($ppidCountsRaw['Ditolak'] ?? 0),
        ];

        return view('pages.ppid', compact('documentCounts', 'ppidSummary'));
    }

    public function potensi()
    {
        $potentials = Cache::remember('potentials_list', 3600, function () {
            return VillagePotential::where('is_active', true)->latest()->get();
        });

        return view('pages.potensi', compact('potentials'));
    }
}
