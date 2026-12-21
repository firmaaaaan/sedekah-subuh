<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Disbursement;
use App\Support\Money;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DisbursementController extends Controller
{
    public function index(): View
    {
        return view('admin.disbursements', [
            'disbursements' => Disbursement::query()
                ->latest('disbursed_at')
                ->latest('id')
                ->paginate(10),
            'totalOut' => (int) Disbursement::query()->sum('amount'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->merge(['amount' => Money::normalize($request->input('amount'))]);

        $validated = $request->validate([
            'disbursed_at' => ['required', 'date'],
            'amount' => ['required', 'integer', 'min:1000', 'max:1000000000'],
            'description' => ['required', 'string', 'max:200'],
            'photo' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'amount.min' => 'Nominal minimal Rp1.000.',
            'description.required' => 'Keterangan penyaluran wajib diisi.',
            'photo.mimes' => 'Foto dokumentasi berupa gambar (JPG/PNG/WebP).',
        ]);

        $photoPath = null;

        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('disbursements', 'public');
        }

        Disbursement::create([
            'disbursed_at' => $validated['disbursed_at'],
            'amount' => $validated['amount'],
            'description' => $validated['description'],
            'photo_path' => $photoPath,
        ]);

        return back()->with('success', 'Penyaluran dana berhasil dicatat dan saldo kas otomatis berkurang.');
    }

    public function destroy(Disbursement $disbursement): RedirectResponse
    {
        if ($disbursement->photo_path) {
            \Storage::disk('public')->delete($disbursement->photo_path);
        }

        $disbursement->delete();

        return back()->with('success', 'Data penyaluran dihapus.');
    }
}
