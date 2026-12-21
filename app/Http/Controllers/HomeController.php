<?php

namespace App\Http\Controllers;

use App\Models\Disbursement;
use App\Models\Donation;
use App\Models\Setting;
use App\Support\ArusDana;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $totalIn = (int) Donation::approved()->sum('amount');
        $totalOut = (int) Disbursement::query()->sum('amount');

        return view('home', [
            'totalIn' => $totalIn,
            'totalOut' => $totalOut,
            'balance' => $totalIn - $totalOut,
            'donaturCount' => Donation::approved()->count(),
            'programCount' => Disbursement::query()->count(),
            'donations' => Donation::approved()
                ->latest('donated_at')
                ->latest('id')
                ->limit(12)
                ->get(),
            'disbursements' => Disbursement::query()
                ->latest('disbursed_at')
                ->latest('id')
                ->limit(6)
                ->get(),
            'settings' => Setting::allAsArray(),
            'bankAccounts' => Setting::bankAccounts(),
        ]);
    }

    public function laporan(): View
    {
        $totalIn = (int) Donation::approved()->sum('amount');
        $totalOut = (int) Disbursement::query()->sum('amount');

        return view('laporan-keuangan', [
            'totalIn' => $totalIn,
            'totalOut' => $totalOut,
            'balance' => $totalIn - $totalOut,
            'donaturCount' => Donation::approved()->count(),
            'programCount' => Disbursement::query()->count(),
            'recap' => ArusDana::recap(30),
            'donations' => Donation::approved()->latest('donated_at')->latest('id')->limit(30)->get(),
            'disbursements' => Disbursement::query()->latest('disbursed_at')->latest('id')->limit(30)->get(),
            'settings' => Setting::allAsArray(),
        ]);
    }
}
