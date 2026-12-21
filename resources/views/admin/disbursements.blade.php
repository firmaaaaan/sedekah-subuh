@extends('layouts.admin')

@section('title', 'Catat Penyaluran')

@section('content')
    <div class="mb-5">
        <h1 class="text-xl font-extrabold text-stone-900 sm:text-2xl">Catat Penyaluran (Dana Keluar)</h1>
        <p class="mt-1 text-sm text-stone-500">Setiap penyaluran otomatis mengurangi sisa saldo di halaman publik.</p>
    </div>

    <div class="grid gap-6 lg:grid-cols-12">
        <div class="lg:col-span-5">
            <div class="card lg:sticky lg:top-32">
                <h2 class="text-sm font-extrabold uppercase tracking-wider text-stone-500">Formulir Penyaluran</h2>

                <form action="{{ route('admin.disbursements.store') }}" method="POST" enctype="multipart/form-data"
                    class="mt-4 space-y-4">
                    @csrf

                    <div>
                        <label class="label" for="disbursed_at">Tanggal</label>
                        <input class="input" type="date" id="disbursed_at" name="disbursed_at"
                            value="{{ old('disbursed_at', now()->format('Y-m-d')) }}" required>
                        @error('disbursed_at')
                            <p class="mt-1.5 text-xs font-semibold text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="label" for="dis-amount">Nominal Keluar</label>
                        <div class="relative">
                            <span
                                class="pointer-events-none absolute inset-y-0 left-4 flex items-center text-sm font-bold text-stone-400">Rp</span>
                            <input class="input pl-10 font-bold tabular-nums" type="text" inputmode="numeric"
                                id="dis-amount" name="amount" value="{{ old('amount') }}"
                                placeholder="150.000" required>
                        </div>
                        @error('amount')
                            <p class="mt-1.5 text-xs font-semibold text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="label" for="description">Keterangan / Lokasi</label>
                        <input class="input" type="text" id="description" name="description"
                            value="{{ old('description') }}" placeholder="50 Nasi Box Masjid Al-Ikhlas" maxlength="200"
                            required>
                        @error('description')
                            <p class="mt-1.5 text-xs font-semibold text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="label" for="photo">Foto Dokumentasi <span
                                class="font-normal text-stone-400">(opsional)</span></label>
                        <input class="input file:mr-3 file:cursor-pointer file:rounded-lg file:border-0 file:bg-emerald-50 file:px-3 file:py-1.5 file:text-xs file:font-bold file:text-emerald-700 hover:file:bg-emerald-100"
                            type="file" id="photo" name="photo" accept=".jpg,.jpeg,.png,.webp">
                        <p class="hint">JPG/PNG/WebP · Maks 5 MB. Ditampilkan sebagai bukti di halaman publik.</p>
                        @error('photo')
                            <p class="mt-1.5 text-xs font-semibold text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit" class="btn-primary w-full">Catat Penyaluran</button>
                </form>
            </div>
        </div>

        <div class="lg:col-span-7">
            <div class="flex items-center justify-between gap-3">
                <h2 class="text-sm font-extrabold uppercase tracking-wider text-stone-500">Riwayat Penyaluran</h2>
                <span class="rounded-full bg-rose-50 px-3 py-1 text-xs font-bold text-rose-600">
                    Total keluar: {{ \App\Support\Money::format($totalOut) }}</span>
            </div>

            @if ($disbursements->isEmpty())
                <div class="mt-4 rounded-2xl border border-dashed border-stone-300 bg-white p-10 text-center">
                    <span class="text-3xl">📭</span>
                    <p class="mt-2 text-sm font-semibold text-stone-600">Belum ada penyaluran tercatat.</p>
                </div>
            @else
                <ul class="mt-4 space-y-3">
                    @foreach ($disbursements as $item)
                        <li class="card !p-4">
                            <div class="flex items-start justify-between gap-3">
                                <div class="flex min-w-0 gap-3">
                                    @if ($item->photo_path)
                                        <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($item->photo_path) }}"
                                            target="_blank" rel="noopener">
                                            <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($item->photo_path) }}"
                                                alt="Dokumentasi"
                                                class="h-16 w-16 shrink-0 rounded-xl border border-stone-200 object-cover">
                                        </a>
                                    @else
                                        <span
                                            class="grid h-16 w-16 shrink-0 place-items-center rounded-xl bg-stone-100 text-xl">🏠</span>
                                    @endif

                                    <div class="min-w-0">
                                        <p class="font-extrabold leading-snug text-stone-900">
                                            {{ $item->description }}</p>
                                        <p class="mt-1 text-xs text-stone-500">
                                            {{ $item->disbursed_at->translatedFormat('d M Y') }} · ID #{{ $item->id }}
                                        </p>
                                        @if ($item->photo_path)
                                            <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($item->photo_path) }}"
                                                target="_blank" rel="noopener"
                                                class="mt-1.5 inline-block text-xs font-bold text-emerald-600 hover:underline">Lihat
                                                foto bukti</a>
                                        @endif
                                    </div>
                                </div>

                                <div class="flex shrink-0 flex-col items-end gap-2">
                                    <span
                                        class="text-base font-extrabold tabular-nums text-rose-600">−{{ \App\Support\Money::format($item->amount) }}</span>
                                    <form action="{{ route('admin.disbursements.destroy', $item) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="text-[11px] font-semibold text-stone-400 hover:text-rose-600"
                                            onclick="return confirm('Hapus data penyaluran ini?')">Hapus</button>
                                    </form>
                                </div>
                            </div>
                        </li>
                    @endforeach
                </ul>

                <div class="mt-6">
                    {{ $disbursements->links() }}
                </div>
            @endif
        </div>
    </div>

    @push('scripts')
        <script>
            (function () {
                const input = document.getElementById('dis-amount');
                input.addEventListener('input', () => {
                    const digits = input.value.replace(/\D/g, '');
                    input.value = digits ? Number(digits).toLocaleString('id-ID') : '';
                });
                if (input.value) {
                    const d = input.value.replace(/\D/g, '');
                    input.value = d ? Number(d).toLocaleString('id-ID') : '';
                }
            })();
        </script>
    @endpush
@endsection
