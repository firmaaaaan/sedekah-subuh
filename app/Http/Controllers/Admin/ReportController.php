<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Disbursement;
use App\Models\Donation;
use App\Support\ArusDana;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(): View
    {
        $totalIn = (int) Donation::approved()->sum('amount');
        $totalOut = (int) Disbursement::query()->sum('amount');

        $todayIn = (int) Donation::approved()->whereDate('donated_at', today())->sum('amount');
        $todayOut = (int) Disbursement::query()->whereDate('disbursed_at', today())->sum('amount');

        $weekIn = (int) Donation::approved()
            ->whereDate('donated_at', '>=', now()->subDays(6)->toDateString())
            ->sum('amount');
        $weekOut = (int) Disbursement::query()
            ->whereDate('disbursed_at', '>=', now()->subDays(6)->toDateString())
            ->sum('amount');

        return view('admin.reports', [
            'totalIn' => $totalIn,
            'totalOut' => $totalOut,
            'balance' => $totalIn - $totalOut,
            'todayIn' => $todayIn,
            'todayOut' => $todayOut,
            'weekIn' => $weekIn,
            'weekOut' => $weekOut,
            'chart' => ArusDana::chart(),
            'recap' => array_reverse(ArusDana::recap(30)),
        ]);
    }
}
