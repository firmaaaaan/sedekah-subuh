<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Donation;
use App\Support\Money;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DonationController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status', Donation::STATUS_PENDING);

        if (! in_array($status, [Donation::STATUS_PENDING, Donation::STATUS_APPROVED, Donation::STATUS_REJECTED, 'all'], true)) {
            $status = Donation::STATUS_PENDING;
        }

        $query = Donation::query()->latest('id');

        if ($status !== 'all') {
            $query->where('status', $status);
        }

        return view('admin.donations', [
            'status' => $status,
            'donations' => $query->paginate(10)->withQueryString(),
            'counts' => [
                'pending' => Donation::pending()->count(),
                'approved' => Donation::approved()->count(),
                'rejected' => Donation::where('status', Donation::STATUS_REJECTED)->count(),
                'all' => Donation::query()->count(),
            ],
        ]);
    }

    public function approve(Donation $donation): RedirectResponse
    {
        $donation->update(['status' => Donation::STATUS_APPROVED, 'note' => null]);

        return back()->with('success', "Donasi dari {$donation->displayName()} disetujui.");
    }

    public function reject(Request $request, Donation $donation): RedirectResponse
    {
        $validated = $request->validate([
            'note' => ['nullable', 'string', 'max:200'],
        ]);

        $donation->update([
            'status' => Donation::STATUS_REJECTED,
            'note' => $validated['note'] ?? 'Tidak sesuai / bukti tidak valid',
        ]);

        return back()->with('success', "Donasi dari {$donation->displayName()} ditolak.");
    }

    public function storeManual(Request $request): RedirectResponse
    {
        $request->merge(['amount' => Money::normalize($request->input('amount'))]);

        $validated = $request->validate([
            'name' => ['nullable', 'string', 'max:100'],
            'is_anonymous' => ['nullable', 'boolean'],
            'amount' => ['required', 'integer', 'min:1000', 'max:1000000000'],
            'donated_at' => ['required', 'date', 'before_or_equal:today'],
            'prayer' => ['nullable', 'string', 'max:300'],
        ], [
            'amount.min' => 'Nominal minimal Rp1.000.',
            'donated_at.before_or_equal' => 'Tanggal tidak boleh melebihi hari ini.',
        ]);

        $isAnonymous = (bool) ($validated['is_anonymous'] ?? false);

        Donation::create([
            'name' => $isAnonymous ? null : ($validated['name'] ?? null),
            'is_anonymous' => $isAnonymous,
            'amount' => $validated['amount'],
            'prayer' => $validated['prayer'] ?? null,
            'status' => Donation::STATUS_APPROVED,
            'source' => 'manual',
            'method' => 'manual',
            'donated_at' => $validated['donated_at'],
        ]);

        return back()->with('success', 'Donasi manual berhasil dicatat dan langsung disetujui.');
    }

    public function destroy(Donation $donation): RedirectResponse
    {
        if ($donation->proof_path) {
            \Storage::disk('public')->delete($donation->proof_path);
        }

        $donation->delete();

        return back()->with('success', 'Data donasi dihapus.');
    }
}
