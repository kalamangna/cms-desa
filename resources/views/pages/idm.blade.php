@extends('layouts.app')

@section('title', 'Indeks Desa | Desa ' . ($site_settings['village_name'] ?? ''))
@section('meta_description', 'Capaian status Indeks Desa Membangun, skor IKS, IKE, IKL, serta pemeringkatan SDGs tahunan di wilayah Pemerintah Desa ' . ($site_settings['village_name'] ?? '') . '.')
@section('meta_image', asset('img/meta.webp'))

@section('content')
<x-page-header
    breadcrumb="Indeks Desa"
    title="Indeks"
    highlight="Desa"
    :description="'Capaian Indeks Desa dan SDGs Desa ' . ($site_settings['village_name'] ?? '') . '.'"
/>

@php
    $latestIndex = ($villageIndices ?? collect())->first();
@endphp

<div class="bg-slate-50 dark:bg-slate-950 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 md:py-16 space-y-8">
        @if($latestIndex)
            <div class="text-center">
                <h2 class="text-2xl sm:text-3xl font-heading font-black tracking-tight text-slate-900 dark:text-slate-100">
                    Capaian Tahun {{ $latestIndex->year }}
                </h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white dark:bg-slate-900 rounded-3xl p-6 border border-slate-200/80 dark:border-slate-800 shadow-lg shadow-slate-200/50 dark:shadow-slate-950/50 text-center">
                    <p class="text-[11px] font-black uppercase tracking-widest text-slate-500 dark:text-slate-400 mb-3">Status IDM</p>
                    @php
                        $idmStatus = trim((string) ($latestIndex->idm_status ?? ''));
                        $statusBadge = match (strtolower($idmStatus)) {
                            'mandiri', 'maju' => 'bg-emerald-50 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-300 border-emerald-200 dark:border-emerald-900',
                            'berkembang' => 'bg-sky-50 dark:bg-sky-950/60 text-sky-700 dark:text-sky-300 border-sky-200 dark:border-sky-900',
                            'tertinggal', 'sangat tertinggal' => 'bg-amber-50 dark:bg-amber-950/60 text-amber-700 dark:text-amber-300 border-amber-200 dark:border-amber-900',
                            default => 'bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-200 border-slate-200 dark:border-slate-700',
                        };
                    @endphp
                    <span class="inline-flex items-center px-4 py-1.5 rounded-xl border text-base font-heading font-black {{ $statusBadge }}">
                        {{ $idmStatus !== '' ? $idmStatus : '—' }}
                    </span>
                </div>

                <div class="bg-white dark:bg-slate-900 rounded-3xl p-6 border border-slate-200/80 dark:border-slate-800 shadow-lg shadow-slate-200/50 dark:shadow-slate-950/50 text-center">
                    <p class="text-[11px] font-black uppercase tracking-widest text-slate-500 dark:text-slate-400 mb-2">Skor IDM</p>
                    <p class="text-3xl sm:text-4xl font-heading font-black tracking-tight text-slate-900 dark:text-slate-100 tabular-nums">
                        {{ filled($latestIndex->idm_score) ? number_format((float) $latestIndex->idm_score, 4, ',', '.') : '—' }}
                    </p>
                </div>

                <div class="bg-white dark:bg-slate-900 rounded-3xl p-6 border border-slate-200/80 dark:border-slate-800 shadow-lg shadow-slate-200/50 dark:shadow-slate-950/50 text-center">
                    <p class="text-[11px] font-black uppercase tracking-widest text-slate-500 dark:text-slate-400 mb-2">Skor SDGs Desa</p>
                    <p class="text-3xl sm:text-4xl font-heading font-black tracking-tight text-primary-700 dark:text-primary-400 tabular-nums">
                        {{ filled($latestIndex->sdgs_score) ? number_format((float) $latestIndex->sdgs_score, 2, ',', '.') : '—' }}
                    </p>
                </div>
            </div>

            @if(filled($latestIndex->idm_iks) || filled($latestIndex->idm_ike) || filled($latestIndex->idm_ikl))
                <section class="bg-white dark:bg-slate-900 rounded-3xl p-6 md:p-8 border border-slate-200/80 dark:border-slate-800 shadow-lg shadow-slate-200/50 dark:shadow-slate-950/50">
                    <h3 class="text-base sm:text-lg font-heading font-black text-slate-900 dark:text-slate-100 mb-6">
                        Komponen Indeks Ketahanan
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        @foreach([
                            ['label' => 'Indeks Ketahanan Sosial', 'value' => $latestIndex->idm_iks, 'bar' => 'bg-emerald-500'],
                            ['label' => 'Indeks Ketahanan Ekonomi', 'value' => $latestIndex->idm_ike, 'bar' => 'bg-sky-500'],
                            ['label' => 'Indeks Ketahanan Lingkungan', 'value' => $latestIndex->idm_ikl, 'bar' => 'bg-amber-500'],
                        ] as $component)
                            @php
                                $pct = filled($component['value']) ? min(100, max(0, (float) $component['value'] * 100)) : 0;
                            @endphp
                            <div>
                                <div class="flex items-center justify-between gap-2 mb-2">
                                    <span class="text-xs sm:text-sm font-bold text-slate-700 dark:text-slate-200">{{ $component['label'] }}</span>
                                    <span class="text-sm font-heading font-black text-slate-900 dark:text-slate-100 tabular-nums whitespace-nowrap">
                                        {{ filled($component['value']) ? number_format((float) $component['value'], 4, ',', '.') : '—' }}
                                    </span>
                                </div>
                                <div class="h-2.5 w-full rounded-full bg-slate-200 dark:bg-slate-700 overflow-hidden">
                                    <div class="h-full rounded-full {{ $component['bar'] }}" style="width: {{ number_format($pct, 2, '.', '') }}%"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </section>
            @endif

            <section class="bg-white dark:bg-slate-900 rounded-3xl p-6 md:p-8 border border-slate-200/80 dark:border-slate-800 shadow-lg shadow-slate-200/50 dark:shadow-slate-950/50">
                <h3 class="text-base sm:text-lg font-heading font-black text-slate-900 dark:text-slate-100 mb-4">
                    Mengenal Indikator Indeks Desa
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-sm text-slate-600 dark:text-slate-300 leading-relaxed">
                    <div>
                        <p class="font-bold text-slate-900 dark:text-slate-100 mb-1">Indeks Desa Membangun</p>
                        <p>Mengukur kemandirian desa melalui tiga dimensi utama, yaitu Indeks Ketahanan Sosial, Indeks Ketahanan Ekonomi, dan Indeks Ketahanan Lingkungan.</p>
                    </div>
                    <div>
                        <p class="font-bold text-slate-900 dark:text-slate-100 mb-1">SDGs Desa</p>
                        <p>Skor 0 sampai 100 untuk capaian kesejahteraan, layanan dasar, dan tata kelola desa.</p>
                    </div>
                </div>
            </section>

            @if($villageIndices->count() > 1)
                <section class="bg-white dark:bg-slate-900 rounded-3xl border border-slate-200/80 dark:border-slate-800 shadow-lg shadow-slate-200/50 dark:shadow-slate-950/50 overflow-hidden">
                    <div class="px-6 py-4 border-b border-slate-100 dark:border-slate-800">
                        <h3 class="text-base sm:text-lg font-heading font-black text-slate-900 dark:text-slate-100">Riwayat Capaian Tahunan</h3>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm whitespace-nowrap">
                            <thead class="text-xs font-black uppercase tracking-wider text-slate-500 dark:text-slate-400 bg-slate-50 dark:bg-slate-800/60">
                                <tr>
                                    <th scope="col" class="px-4 sm:px-6 py-3">Tahun</th>
                                    <th scope="col" class="px-4 sm:px-6 py-3">Status IDM</th>
                                    <th scope="col" class="px-4 sm:px-6 py-3">Skor IDM</th>
                                    <th scope="col" class="px-4 sm:px-6 py-3" title="Indeks Ketahanan Sosial">Sosial (IKS)</th>
                                    <th scope="col" class="px-4 sm:px-6 py-3" title="Indeks Ketahanan Ekonomi">Ekonomi (IKE)</th>
                                    <th scope="col" class="px-4 sm:px-6 py-3" title="Indeks Ketahanan Lingkungan">Lingkungan (IKL)</th>
                                    <th scope="col" class="px-4 sm:px-6 py-3">Skor SDGs</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 dark:divide-slate-800 text-slate-700 dark:text-slate-200 tabular-nums">
                                @foreach($villageIndices as $indexRow)
                                    <tr>
                                        <td class="px-4 sm:px-6 py-3.5 font-bold text-slate-900 dark:text-slate-100">{{ $indexRow->year }}</td>
                                        <td class="px-4 sm:px-6 py-3.5 font-semibold">{{ $indexRow->idm_status ?: '—' }}</td>
                                        <td class="px-4 sm:px-6 py-3.5">{{ filled($indexRow->idm_score) ? number_format((float) $indexRow->idm_score, 4, ',', '.') : '—' }}</td>
                                        <td class="px-4 sm:px-6 py-3.5">{{ filled($indexRow->idm_iks) ? number_format((float) $indexRow->idm_iks, 4, ',', '.') : '—' }}</td>
                                        <td class="px-4 sm:px-6 py-3.5">{{ filled($indexRow->idm_ike) ? number_format((float) $indexRow->idm_ike, 4, ',', '.') : '—' }}</td>
                                        <td class="px-4 sm:px-6 py-3.5">{{ filled($indexRow->idm_ikl) ? number_format((float) $indexRow->idm_ikl, 4, ',', '.') : '—' }}</td>
                                        <td class="px-4 sm:px-6 py-3.5 font-bold text-primary-700 dark:text-primary-400">{{ filled($indexRow->sdgs_score) ? number_format((float) $indexRow->sdgs_score, 2, ',', '.') : '—' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </section>
            @endif
        @else
            <x-empty-state
                icon="fa-solid fa-chart-bar"
                title="Belum ada data Indeks Desa"
                actionLabel="Lihat Profil Desa"
                :actionHref="url('/profil')"
            />
        @endif
    </div>
</div>
@endsection
