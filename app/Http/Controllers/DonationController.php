<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use App\Support\Money;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class DonationController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $request->merge([
            'amount' => Money::normalize($request->input('amount')),
        ]);

        $validated = $request->validate([
            'name' => ['nullable', 'string', 'max:100'],
            'is_anonymous' => ['nullable', 'boolean'],
            'amount' => ['required', 'integer', 'min:1000', 'max:1000000000'],
            'prayer' => ['nullable', 'string', 'max:300'],
            'proof' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:5120'],
            'method' => ['nullable', 'in:qris,transfer'],
            'confirm_transfer' => ['accepted'],
        ], [
            'amount.required' => 'Nominal sedekah wajib diisi.',
            'amount.min' => 'Nominal minimal Rp1.000.',
            'confirm_transfer.accepted' => 'Centang konfirmasi bahwa Anda sudah mentransfer.',
            'proof.mimes' => 'Bukti transfer berupa gambar (JPG/PNG/WebP) atau PDF.',
            'proof.max' => 'Ukuran bukti transfer maksimal 5 MB.',
        ]);

        $proofPath = null;

        if ($request->hasFile('proof')) {
            $proofPath = $request->file('proof')->store('donations', 'public');
        }

        $isAnonymous = (bool) ($validated['is_anonymous'] ?? false);

        Donation::create([
            'name' => $isAnonymous ? null : ($validated['name'] ?? null),
            'is_anonymous' => $isAnonymous,
            'amount' => $validated['amount'],
            'prayer' => $validated['prayer'] ?? null,
            'proof_path' => $proofPath,
            'status' => Donation::STATUS_PENDING,
            'source' => 'form',
            'method' => $validated['method'] ?? 'qris',
            'donated_at' => now()->toDateString(),
        ]);

        return redirect()->to(route('home').'#sedekah')
            ->with('success', 'Terima kasih! Konfirmasi Anda terkirim dan menunggu verifikasi admin.');
    }

    public function aminkan(Request $request, Donation $donation): JsonResponse
    {
        if ($donation->status !== Donation::STATUS_APPROVED || blank($donation->prayer)) {
            throw new NotFoundHttpException;
        }

        $already = ! Cache::add(
            sprintf('aminkan:%s:%s', $request->ip(), $donation->id),
            1,
            now()->addDay()
        );

        if (! $already) {
            $donation->increment('prayer_count');
        }

        return response()->json([
            'count' => $donation->fresh()->prayer_count,
            'already' => $already,
        ]);
    }
}
