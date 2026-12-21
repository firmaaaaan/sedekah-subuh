<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Disbursement;
use App\Models\Donation;
use App\Support\ArusDana;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalIn = (int) Donation::approved()->sum('amount');
        $totalOut = (int) Disbursement::query()->sum('amount');
        $pendingCount = Donation::pending()->count();
        $approvedCount = Donation::approved()->count();
        $submissionCount = Donation::query()->count();

        $weekIn = (int) Donation::approved()
            ->whereDate('donated_at', '>=', now()->subDays(6)->toDateString())
            ->sum('amount');
        $prevWeekIn = (int) Donation::approved()
            ->whereBetween('donated_at', [
                now()->subDays(13)->toDateString(),
                now()->subDays(7)->toDateString(),
            ])
            ->sum('amount');

        return view('admin.dashboard', [
            'totalIn' => $totalIn,
            'totalOut' => $totalOut,
            'balance' => $totalIn - $totalOut,
            'pendingCount' => $pendingCount,
            'approvedCount' => $approvedCount,
            'submissionCount' => $submissionCount,
            'donaturCount' => $approvedCount,
            'programCount' => Disbursement::query()->count(),
            'pctVerified' => $submissionCount > 0 ? round($approvedCount / $submissionCount * 100, 1) : 0,
            'pctDisbursed' => $totalIn > 0 ? min(100, round($totalOut / $totalIn * 100, 1)) : 0,
            'pctBalance' => $totalIn > 0 ? max(0, round(($totalIn - $totalOut) / $totalIn * 100, 1)) : 0,
            'growth' => $prevWeekIn > 0 ? round(($weekIn - $prevWeekIn) / $prevWeekIn * 100, 1) : null,
            'activity' => Donation::query()->latest('id')->limit(6)->get(),
            'recentDisbursements' => Disbursement::query()
                ->latest('disbursed_at')
                ->latest('id')
                ->limit(5)
                ->get(),
            'chart' => ArusDana::chart(),
            'recap' => ArusDana::recap(30),
        ]);
    }
}
