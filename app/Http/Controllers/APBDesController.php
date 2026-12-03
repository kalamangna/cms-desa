<?php

namespace App\Http\Controllers;

use App\Models\BudgetCategory;
use App\Models\BudgetRealization;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class APBDesController extends Controller
{
    public function index(Request $request): View
    {
        $availableYears = Cache::remember('apbdes_available_years', 3600, function () {
            return BudgetRealization::query()
                ->select('year')
                ->distinct()
                ->orderByDesc('year')
                ->pluck('year')
                ->map(fn ($year): int => (int) $year)
                ->values();
        });

        $requestedYear = $request->query('year');
        $currentYear = (int) date('Y');

        if (is_scalar($requestedYear) && ctype_digit((string) $requestedYear) && $availableYears->contains((int) $requestedYear)) {
            $selectedYear = (int) $requestedYear;
        } elseif ($availableYears->contains($currentYear)) {
            $selectedYear = $currentYear;
        } elseif ($availableYears->isNotEmpty()) {
            $selectedYear = (int) $availableYears->first();
        } else {
            $selectedYear = $currentYear;
        }

        $categories = Cache::remember("apbdes_categories_{$selectedYear}", 3600, function () use ($selectedYear) {
            return BudgetCategory::with([
                'realizations' => fn ($query) => $query->where('year', $selectedYear)->orderBy('id'),
            ])->get();
        });

        $lastSyncedAt = $categories
            ->flatMap(fn (BudgetCategory $category) => $category->realizations)
            ->max('synced_at');

        return view('apbdes.index', compact('categories', 'availableYears', 'selectedYear', 'lastSyncedAt'));
    }
}
