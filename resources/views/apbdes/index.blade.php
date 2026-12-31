@extends('layouts.app')

@section('title', 'APBDes ' . $selectedYear . ' | Desa ' . ($site_settings['village_name'] ?? ''))
@section('meta_description', 'Transparansi perencanaan, pendapatan, belanja, dan realisasi APBDes tahunan Pemerintah Desa ' . ($site_settings['village_name'] ?? '') . ' bagi seluruh warga.')
@section('meta_image', asset('img/meta.webp'))

@push('head')
<script type="application/ld+json">
{
    "@@context": "https://schema.org",
    "@graph": [
        {
            "@type": "GovernmentService",
            "@id": "{{ url('/apbdes') }}#service",
            "name": "Transparansi APBDes Desa {{ $site_settings['village_name'] ?? '' }}",
            "provider": {
                "@type": "GovernmentOrganization",
                "name": "Pemerintah Desa {{ $site_settings['village_name'] ?? '' }}",
                "url": "{{ url('/') }}"
            },
            "description": "Laporan transparansi Anggaran Pendapatan dan Belanja Desa (APBDes) Desa {{ $site_settings['village_name'] ?? '' }} tahun {{ $selectedYear }}."
        }
    ]
}
</script>
@endpush

@section('content')
{{-- ═══════════════════════════════════════════════════════
     DARK HERO
═══════════════════════════════════════════════════════ --}}
<x-page-header
    breadcrumb="APBDes"
    title="APBDes"
    :highlight="(string) $selectedYear"
    :description="'Transparansi anggaran dan realisasi APBDes Desa ' . ($site_settings['village_name'] ?? '') . '.'"
>
    <x-slot:aside>
        <div class="flex flex-col items-start md:items-end gap-2.5">
            <div class="flex flex-wrap items-center gap-3">
                <div class="inline-flex items-center gap-2.5 min-h-11 bg-white/5 backdrop-blur border border-white/10 rounded-2xl px-4 py-2.5 w-fit">
                    <i class="fa-solid fa-shield-halved text-emerald-400 text-xs" aria-hidden="true"></i>
                    <span class="text-white text-xs font-black uppercase tracking-widest">Integrasi Siskeudes</span>
                </div>
                @if($availableYears->count() > 1)
                    <form method="GET" action="{{ route('apbdes.index') }}">
                        <label for="apbdes-year" class="sr-only">Tahun Anggaran</label>
                        <div class="relative">
                            <select id="apbdes-year" name="year" onchange="this.form.submit()" class="min-h-11 appearance-none rounded-2xl bg-white/10 backdrop-blur border border-white/15 pl-4 pr-10 py-2.5 text-base sm:text-xs font-bold text-white focus:outline-none focus:ring-2 focus:ring-primary-500 cursor-pointer">
                                @foreach($availableYears as $yearOption)
                                    <option value="{{ $yearOption }}" class="bg-slate-900 text-white" @selected($selectedYear === $yearOption)>Tahun {{ $yearOption }}</option>
                                @endforeach
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-3.5 flex items-center text-slate-300">
                                <i class="fa-solid fa-chevron-down text-xs" aria-hidden="true"></i>
                            </div>
                        </div>
                    </form>
                @endif
            </div>
            @if(! empty($lastSyncedAt))
                <span class="text-xs font-medium text-slate-400 md:text-right">
                    Pembaruan {{ \Illuminate\Support\Carbon::parse($lastSyncedAt)->locale('id')->translatedFormat('d M Y') }}
                </span>
            @endif
        </div>
    </x-slot:aside>
</x-page-header>

{{-- ═══════════════════════════════════════════════════════
     SUMMARY DASHBOARD CARDS (overlap hero)
═══════════════════════════════════════════════════════ --}}
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-10 md:-mt-16 mb-16 md:mb-24 relative z-10">
    @if($categories->isEmpty())
        <div class="bg-white dark:bg-slate-900 rounded-3xl border border-slate-200/80 dark:border-slate-800 shadow-lg shadow-slate-200/50 dark:shadow-slate-950/50 p-4">
            <x-empty-state
                icon="fa-solid fa-scale-balanced"
                title="Data APBDes Belum Tersedia"
                description="Belum ada data APBDes untuk tahun ini. Cek kembali nanti."
            />
        </div>
    @else
        <div class="grid grid-cols-1 {{ $categories->count() == 2 ? 'md:grid-cols-2' : 'lg:grid-cols-3' }} gap-6 md:gap-8">
            @foreach($categories as $category)
        @php
            $totalBudget      = $category->realizations->sum('budget_amount');
            $totalRealization = $category->realizations->sum('realization_amount');
            $percentage       = $totalBudget > 0 ? ($totalRealization / $totalBudget) * 100 : 0;
            $isBudgetOnlyPembiayaan = $category->slug === 'pembiayaan' && $totalRealization <= 0;

            // Catatan: Warna statis khusus visualisasi data APBDes sesuai Poin 2 DESIGN.md
            $theme = match($category->slug) {
                'pendapatan' => [
                    'text'     => 'text-emerald-600 dark:text-emerald-400',
                    'bg'       => 'bg-emerald-500',
                    'bar'      => 'bg-emerald-500',
                    'light-bg' => 'bg-emerald-50 dark:bg-emerald-950/60',
                    'shadow'   => 'shadow-emerald-200/40',
                    'ring'     => 'ring-emerald-500/30',
                    'icon'     => 'fa-solid fa-coins',
                    'icon-bg'  => 'bg-emerald-100 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-300',
                    'gradient' => 'from-emerald-500 to-emerald-700',
                ],
                'belanja' => [
                    'text'     => 'text-sky-600 dark:text-sky-400',
                    'bg'       => 'bg-sky-500',
                    'bar'      => 'bg-sky-500',
                    'light-bg' => 'bg-sky-50 dark:bg-sky-950/60',
                    'shadow'   => 'shadow-sky-200/40',
                    'ring'     => 'ring-sky-500/30',
                    'icon'     => 'fa-solid fa-arrow-trend-down',
                    'icon-bg'  => 'bg-sky-100 dark:bg-sky-950/60 text-sky-700 dark:text-sky-300',
                    'gradient' => 'from-sky-500 to-sky-700',
                ],
                default => [
                    'text'     => 'text-amber-600 dark:text-amber-400',
                    'bg'       => 'bg-amber-500',
                    'bar'      => 'bg-amber-500',
                    'light-bg' => 'bg-amber-50 dark:bg-amber-950/60',
                    'shadow'   => 'shadow-amber-200/40',
                    'ring'     => 'ring-amber-500/30',
                    'icon'     => 'fa-solid fa-building-columns',
                    'icon-bg'  => 'bg-amber-100 dark:bg-amber-950/60 text-amber-700 dark:text-amber-300',
                    'gradient' => 'from-amber-500 to-amber-700',
                ],
            };
        @endphp

        <div class="bg-white dark:bg-slate-900 rounded-3xl shadow-lg shadow-slate-200/50 dark:shadow-slate-950/50 border border-slate-200/80 dark:border-slate-800 overflow-hidden">
            {{-- Coloured top accent bar --}}
            <div class="h-1.5 w-full bg-gradient-to-r {{ $theme['gradient'] }}"></div>

            <div class="p-5 sm:p-6 xl:p-7">
                {{-- Icon + category title --}}
                <div class="flex items-center gap-3.5 mb-5 sm:mb-6">
                    <div class="w-11 h-11 rounded-xl {{ $theme['icon-bg'] }} flex items-center justify-center text-lg flex-shrink-0">
                        <i class="{{ $theme['icon'] }}" aria-hidden="true"></i>
                    </div>
                    <h3 class="text-xl sm:text-2xl font-heading font-black tracking-tight text-slate-900 dark:text-slate-100">{{ $category->name }}</h3>
                </div>

                <div class="space-y-4 sm:space-y-5">
                    <div>
                        <p class="text-slate-500 dark:text-slate-400 text-[11px] font-black uppercase tracking-widest mb-1">Anggaran</p>
                        <p class="text-lg sm:text-xl font-heading font-black tracking-tight tabular-nums text-slate-900 dark:text-slate-100 break-words">
                            Rp {{ number_format($totalBudget, 0, ',', '.') }}
                        </p>
                    </div>
                    @if(! $isBudgetOnlyPembiayaan)
                    <div>
                        <p class="text-slate-500 dark:text-slate-400 text-[11px] font-black uppercase tracking-widest mb-1">Realisasi</p>
                        <p class="text-xl sm:text-2xl font-heading font-black tracking-tight tabular-nums {{ $theme['text'] }} break-words">
                            Rp {{ number_format($totalRealization, 0, ',', '.') }}
                        </p>
                    </div>

                    {{-- Progress --}}
                    <div class="pt-4 border-t border-slate-100 dark:border-slate-800">
                        <div class="flex justify-between items-center mb-3">
                            <span class="text-sm font-bold text-slate-700 dark:text-slate-200">Persentase Capaian</span>
                            <span class="text-lg font-black tabular-nums {{ $theme['text'] }}">{{ number_format($percentage, 1, ',', '.') }}%</span>
                        </div>
                        {{-- Segmented progress bar --}}
                        <div class="w-full h-3 bg-slate-100 dark:bg-slate-800 rounded-full overflow-hidden">
                            <div class="h-full {{ $theme['bar'] }} rounded-full transition-all duration-1000 relative"
                                 style="width: {{ min($percentage, 100) }}%">
                                <div class="absolute inset-0 bg-white/20 animate-pulse rounded-full"></div>
                            </div>
                        </div>
                        <p class="text-xs text-slate-500 dark:text-slate-400 font-medium mt-2">
                            {{ $category->realizations->count() }} pos anggaran
                        </p>
                    </div>
                    @else
                    <div class="pt-4 border-t border-slate-100 dark:border-slate-800">
                        <p class="text-xs text-slate-500 dark:text-slate-400 font-medium">
                            Pagu pembiayaan dan sisa lebih anggaran (SILPA) desa
                        </p>
                        <p class="text-xs text-slate-500 dark:text-slate-400 font-medium mt-2">
                            {{ $category->realizations->count() }} pos anggaran
                        </p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @endif
</div>

{{-- ═══════════════════════════════════════════════════════
     DETAIL PER CATEGORY – accordion style with Alpine.js
═══════════════════════════════════════════════════════ --}}
@if($categories->isNotEmpty())
<div class="bg-slate-50 dark:bg-slate-950 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 md:py-16 lg:py-20">
        <div class="mb-12 text-center md:text-left">
            <div class="flex items-center gap-3 mb-4 md:justify-start justify-center">
                <div class="h-px w-8 bg-primary-600"></div>
                <span class="text-primary-700 dark:text-primary-400 font-black text-xs uppercase tracking-[0.25em]">Rincian Anggaran</span>
            </div>
            <h2 class="text-2xl sm:text-3xl md:text-4xl font-heading font-black tracking-tight text-slate-900 dark:text-slate-100">Detail Transparansi Dana</h2>
        </div>

        <div class="space-y-12 md:space-y-16">
            @foreach($categories as $category)
            @php
                // Warna visualisasi grafik & ring per kategori (statis sesuai Poin 2 DESIGN.md)
                $theme = match($category->slug) {
                    'pendapatan' => [
                        'text'   => 'text-emerald-600 dark:text-emerald-400',
                        'border' => 'border-emerald-500',
                        'bar'    => 'bg-emerald-500',
                        'chart'  => '#10b981',
                        'label'  => 'bg-emerald-50 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-300 border-emerald-100 dark:border-emerald-900',
                    ],
                    'belanja' => [
                        'text'   => 'text-sky-600 dark:text-sky-400',
                        'border' => 'border-sky-500',
                        'bar'    => 'bg-sky-500',
                        'chart'  => '#0ea5e9',
                        'label'  => 'bg-sky-50 dark:bg-sky-950/60 text-sky-700 dark:text-sky-300 border-sky-100 dark:border-sky-900',
                    ],
                    default => [
                        'text'   => 'text-amber-600 dark:text-amber-400',
                        'border' => 'border-amber-500',
                        'bar'    => 'bg-amber-500',
                        'chart'  => '#f59e0b',
                        'label'  => 'bg-amber-50 dark:bg-amber-950/60 text-amber-700 dark:text-amber-300 border-amber-100 dark:border-amber-900',
                    ],
                };
                $totalBudget      = $category->realizations->sum('budget_amount');
                $totalRealization = $category->realizations->sum('realization_amount');
                $pct              = $totalBudget > 0 ? ($totalRealization / $totalBudget) * 100 : 0;
                $isBudgetOnlyPembiayaan = $category->slug === 'pembiayaan' && $totalRealization <= 0;
            @endphp

            <div class="relative">
                {{-- Category header --}}
                <div class="flex flex-col lg:flex-row gap-8 lg:gap-10 xl:gap-16 items-start">

                    {{-- LEFT: sticky sidebar --}}
                    <div class="lg:w-72 xl:w-80 w-full lg:sticky lg:top-24 lg:max-h-[calc(100dvh-7rem)] lg:overflow-y-auto flex-shrink-0">
                        <h3 class="text-2xl md:text-3xl font-heading font-extrabold text-slate-900 dark:text-slate-100 mb-5 leading-tight">
                            {{ $category->name }}
                        </h3>

                        {{-- Summary pill --}}
                        <div class="flex items-center gap-3 mb-5 bg-white dark:bg-slate-900 rounded-2xl p-4 border border-slate-200/80 dark:border-slate-800 shadow-xs">
                            @if(! $isBudgetOnlyPembiayaan)
                                <div class="flex-1">
                                    <p class="text-[11px] font-black uppercase tracking-widest text-slate-500 dark:text-slate-400 mb-1">Total Realisasi</p>
                                    <p class="font-extrabold text-slate-900 dark:text-slate-100 text-lg tabular-nums">Rp {{ number_format($totalRealization, 0, ',', '.') }}</p>
                                </div>
                                <span class="text-2xl font-black {{ $theme['text'] }} tabular-nums">{{ number_format($pct, 0) }}%</span>
                            @else
                                <div class="flex-1">
                                    <p class="text-[11px] font-black uppercase tracking-widest text-slate-500 dark:text-slate-400 mb-1">Total Anggaran</p>
                                    <p class="font-extrabold text-slate-900 dark:text-slate-100 text-lg tabular-nums">Rp {{ number_format($totalBudget, 0, ',', '.') }}</p>
                                </div>
                                <span class="text-xs font-black uppercase tracking-widest {{ $theme['text'] }}">Pagu</span>
                            @endif
                        </div>

                        {{-- Doughnut Chart card --}}
                        <div class="bg-white dark:bg-slate-900 p-6 rounded-2xl border border-slate-200/80 dark:border-slate-800 shadow-xs">
                            <h4 class="text-center font-heading font-bold text-slate-900 dark:text-slate-100 mb-5 text-sm">
                                Distribusi Dana
                            </h4>
                            @if($totalRealization > 0 || ($isBudgetOnlyPembiayaan && $totalBudget > 0))
                            <div class="h-56">
                                <div id="chart-{{ $category->id }}" role="img" aria-label="Grafik distribusi dana {{ $category->name }}"></div>
                            </div>
                            @else
                            <div class="h-56 flex flex-col items-center justify-center text-center p-4">
                                <p class="text-xs font-bold text-slate-500 dark:text-slate-400">Grafik Tidak Tersedia</p>
                                <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-1">Belum ada realisasi dana tercatat</p>
                            </div>
                            @endif
                        </div>
                    </div>

                    {{-- RIGHT: realization list --}}
                    <div class="flex-1 w-full min-w-0">

                        {{-- Section subheader --}}
                        <div class="flex items-center justify-between mb-4">
                            <span class="text-sm font-bold text-slate-600 dark:text-slate-300">
                                {{ $category->realizations->count() }} Pos Anggaran
                            </span>
                        </div>

                        @if($category->realizations->isNotEmpty())
                        <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-800 shadow-xs divide-y divide-slate-100 dark:divide-slate-800 overflow-hidden">
                            @foreach($category->realizations as $realization)
                            @php
                                $isItemBudgetOnlyPembiayaan = $category->slug === 'pembiayaan' && $realization->realization_amount <= 0;
                                if ($realization->budget_amount <= 0 && $realization->realization_amount > 0) {
                                    $rPct = 100;
                                    $status = ['label' => 'Terealisasi', 'cls' => 'bg-emerald-50 dark:bg-emerald-950/60 text-emerald-800 dark:text-emerald-300 border-emerald-200 dark:border-emerald-900'];
                                } elseif ($isItemBudgetOnlyPembiayaan) {
                                    $rPct = 0;
                                    $status = ['label' => 'Pagu Tercatat', 'cls' => 'bg-amber-50 dark:bg-amber-950/60 text-amber-800 dark:text-amber-300 border-amber-200 dark:border-amber-900'];
                                } else {
                                    $rPct = $realization->budget_amount > 0
                                        ? ($realization->realization_amount / $realization->budget_amount) * 100
                                        : 0;
                                    $status = $rPct >= 90
                                        ? ['label' => 'Sangat Baik', 'cls' => 'bg-emerald-50 dark:bg-emerald-950/60 text-emerald-800 dark:text-emerald-300 border-emerald-200 dark:border-emerald-900']
                                        : ($rPct >= 60
                                            ? ['label' => 'Sedang', 'cls' => 'bg-amber-50 dark:bg-amber-950/60 text-amber-800 dark:text-amber-300 border-amber-200 dark:border-amber-900']
                                            : ['label' => 'Rendah', 'cls' => 'bg-rose-50 dark:bg-rose-950/60 text-rose-800 dark:text-rose-300 border-rose-200 dark:border-rose-900']);
                                }
                            @endphp
                            <div class="p-4 sm:p-5 hover:bg-slate-50/70 dark:hover:bg-slate-800/40 transition-colors">
                                <div class="flex flex-wrap items-start justify-between gap-2 mb-3">
                                    <div class="min-w-0 flex-1">
                                        <h4 class="text-sm sm:text-base font-heading font-bold text-slate-900 dark:text-slate-100 leading-snug break-words">
                                            {{ $realization->title }}
                                        </h4>
                                        @if(! empty($realization->external_code))
                                            <span class="text-xs font-medium text-slate-500 dark:text-slate-400">
                                                Kode {{ $realization->external_code }}
                                            </span>
                                        @endif
                                    </div>
                                    <span class="inline-block text-[11px] font-black uppercase tracking-widest px-2.5 py-0.5 rounded-full border flex-shrink-0 {{ $status['cls'] }}">
                                        {{ $status['label'] }}
                                    </span>
                                </div>

                                <div class="grid grid-cols-1 {{ $isItemBudgetOnlyPembiayaan ? '' : 'sm:grid-cols-3' }} gap-3 items-center">
                                    <div>
                                        <p class="text-[11px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Anggaran</p>
                                        <p class="font-bold text-slate-800 dark:text-slate-100 text-sm tabular-nums">
                                            Rp {{ number_format($realization->budget_amount, 0, ',', '.') }}
                                        </p>
                                    </div>
                                    @if(! $isItemBudgetOnlyPembiayaan)
                                    <div>
                                        <p class="text-[11px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Realisasi</p>
                                        <p class="font-bold {{ $theme['text'] }} text-sm tabular-nums">
                                            Rp {{ number_format($realization->realization_amount, 0, ',', '.') }}
                                        </p>
                                    </div>
                                    <div>
                                        <div class="flex items-center justify-between text-xs mb-1">
                                            <span class="text-[11px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Capaian</span>
                                            <span class="font-black text-slate-800 dark:text-slate-100 tabular-nums">{{ round($rPct) }}%</span>
                                        </div>
                                        <div class="w-full h-1.5 bg-slate-100 dark:bg-slate-800 rounded-full overflow-hidden">
                                            <div class="{{ $theme['bar'] }} h-full rounded-full" style="width: {{ min($rPct, 100) }}%"></div>
                                        </div>
                                    </div>
                                    @endif
                                </div>
                            </div>
                            @endforeach
                        </div>
                        @else
                        <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-800 p-4">
                            <x-empty-state
                                icon="fa-solid fa-coins"
                                title="Belum ada rincian pos {{ strtolower($category->name) }} tahun {{ $selectedYear }}"
                                compact="true"
                            />
                        </div>
                        @endif

                    </div>{{-- /realization list --}}
                </div>
            </div>{{-- /category block --}}
            @endforeach
        </div>
    </div>
</div>
@endif

@endsection

@push('scripts')
<script defer src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const formatRupiahShort = function(val) {
            if (val >= 1000000000) {
                return 'Rp ' + parseFloat((val / 1000000000).toFixed(1)) + ' M';
            }
            if (val >= 1000000) {
                return 'Rp ' + parseFloat((val / 1000000).toFixed(1)) + ' Jt';
            }
            return 'Rp ' + Number(val).toLocaleString('id-ID');
        };

        const chartConfigs = [
            @foreach($categories as $category)
            @php
                $chartMetric = $category->slug === 'pembiayaan' && $category->realizations->sum('realization_amount') <= 0
                    ? 'budget_amount'
                    : 'realization_amount';
            @endphp
            {
                id: 'chart-{{ $category->id }}',
                series: {!! json_encode($category->realizations->pluck($chartMetric)->map(fn($v) => (float)$v)) !!},
                labels: {!! json_encode($category->realizations->pluck('title')) !!},
            },
            @endforeach
        ];

        let chartInstances = [];

        function renderApbdesCharts() {
            const isDark = document.documentElement.classList.contains('dark');
            const chartValueColor = isDark ? '#f1f5f9' : '#0f172a';
            const chartLabelColor = isDark ? '#94a3b8' : '#64748b';
            const chartTheme = isDark ? 'dark' : 'light';

            chartInstances.forEach(instance => {
                try { instance.destroy(); } catch (e) {}
            });
            chartInstances = [];

            chartConfigs.forEach(cfg => {
                const element = document.getElementById(cfg.id);
                if (!element) return;

                const options = {
                    chart: {
                        type: 'donut',
                        height: '100%',
                        fontFamily: 'Inter, sans-serif'
                    },
                    dataLabels: {
                        enabled: false
                    },
                    series: cfg.series,
                    labels: cfg.labels,
                    colors: [
                        '#10b981', '#0ea5e9', '#f59e0b', '#6366f1', '#ec4899', '#8b5cf6',
                        '#06b6d4', '#f97316', '#14b8a6', '#3b82f6'
                    ],
                    stroke: { show: false },
                    plotOptions: {
                        pie: {
                            donut: {
                                size: '75%',
                                labels: {
                                    show: true,
                                    name: { show: false },
                                    value: {
                                        show: true,
                                        fontFamily: 'Inter, sans-serif',
                                        fontWeight: 800,
                                        fontSize: '15px',
                                        color: chartValueColor,
                                        offsetY: 5,
                                        formatter: formatRupiahShort
                                    },
                                    total: {
                                        show: true,
                                        showAlways: true,
                                        label: 'Total',
                                        color: chartLabelColor,
                                        formatter: function (w) {
                                            return formatRupiahShort(w.globals.seriesTotals.reduce((a, b) => a + b, 0));
                                        }
                                    }
                                }
                            }
                        }
                    },
                    legend: { show: false },
                    tooltip: {
                        theme: chartTheme,
                        y: {
                            formatter: function(val) {
                                return 'Rp ' + Number(val).toLocaleString('id-ID');
                            }
                        }
                    }
                };

                const chart = new ApexCharts(element, options);
                chart.render();
                chartInstances.push(chart);
            });
        }

        renderApbdesCharts();

        new MutationObserver(function() {
            renderApbdesCharts();
        }).observe(document.documentElement, { attributes: true, attributeFilter: ['class'] });
    });
</script>
@endpush
