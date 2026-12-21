@extends('layouts.admin')

@section('title', 'Verifikasi Dana Masuk')

@section('content')
    <div class="flex flex-wrap items-end justify-between gap-3">
        <div>
            <h1 class="text-xl font-extrabold text-stone-900 sm:text-2xl">Verifikasi &amp; Catat Dana Masuk</h1>
            <p class="mt-1 text-sm text-stone-500">Setujui kiriman konfirmasi donatur atau tambah manual.</p>
        </div>
    </div>

    {{-- Tambah manual --}}
    <details class="card mt-5"
        {{ old('donated_at') ? 'open' : '' }}>
        <summary
            class="cursor-pointer list-none text-sm font-extrabold text-emerald-700 transition hover:text-emerald-800">
            ＋ Tambah Manual <span class="font-medium text-stone-400">(donatur yang tidak mengisi form)</span>
        </summary>

        <form action="{{ route('admin.donations.store') }}" method="POST" class="mt-4">
            @csrf
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <div>
                    <label class="label" for="manual-date">Tanggal</label>
                    <input class="input" type="date" id="manual-date" name="donated_at"
                        value="{{ old('donated_at', now()->format('Y-m-d')) }}" max="{{ now()->format('Y-m-d') }}" required>
                    @error('donated_at')
                        <p class="mt-1.5 text-xs font-semibold text-rose-600">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="label" for="manual-name">Nama Donatur</label>
                    <input class="input" type="text" id="manual-name" name="name"
                        value="{{ old('name') }}" placeholder="Kosongkan = Hamba Allah" maxlength="100">
                    @error('name')
                        <p class="mt-1.5 text-xs font-semibold text-rose-600">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="label" for="manual-amount">Nominal</label>
                    <input class="input" type="text" inputmode="numeric" id="manual-amount" name="amount"
                        value="{{ old('amount') }}" placeholder="50000" required>
                    @error('amount')
                        <p class="mt-1.5 text-xs font-semibold text-rose-600">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="label" for="manual-prayer">Doa <span class="font-normal text-stone-400">(opsional)</span></label>
                    <input class="input" type="text" id="manual-prayer" name="prayer" value="{{ old('prayer') }}"
                        maxlength="300" placeholder="Semoga berkah...">
                    @error('prayer')
                        <p class="mt-1.5 text-xs font-semibold text-rose-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            <button type="submit" class="btn-primary mt-4 !py-2.5">Simpan &amp; Setujui Sekarang</button>
        </form>
    </details>

    {{-- Filter status --}}
    <div class="mt-6 flex flex-wrap gap-2">
        @foreach ([
            ['key' => 'pending', 'label' => 'Menunggu', 'count' => $counts['pending'], 'class' => 'bg-violet-600 text-white'],
            ['key' => 'approved', 'label' => 'Disetujui', 'count' => $counts['approved'], 'class' => 'bg-emerald-600 text-white'],
            ['key' => 'rejected', 'label' => 'Ditolak', 'count' => $counts['rejected'], 'class' => 'bg-rose-600 text-white'],
            ['key' => 'all', 'label' => 'Semua', 'count' => $counts['all'], 'class' => 'bg-stone-700 text-white'],
        ] as $filter)
            <a href="{{ route('admin.donations.index', ['status' => $filter['key']]) }}"
                class="inline-flex items-center gap-1.5 rounded-full px-4 py-2 text-xs font-bold transition {{ $status === $filter['key'] ? $filter['class'] : 'bg-white text-stone-600 ring-1 ring-stone-200 hover:bg-stone-50' }}">
                {{ $filter['label'] }}
                <span
                    class="rounded-full {{ $status === $filter['key'] ? 'bg-white/25' : 'bg-stone-100 text-stone-500' }} px-1.5 py-0.5 text-[10px] tabular-nums">
                    {{ $filter['count'] }}</span>
            </a>
        @endforeach
    </div>

    {{-- Daftar konfirmasi --}}
    @if ($donations->isEmpty())
        <div class="mt-5 rounded-2xl border border-dashed border-stone-300 bg-white p-10 text-center">
            <span class="text-3xl">🍃</span>
            <p class="mt-2 text-sm font-semibold text-stone-600">Tidak ada donasi pada kategori ini.</p>
        </div>
    @else
        <ul class="mt-5 space-y-4">
            @foreach ($donations as $donation)
                <li class="card !p-4">
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                        <div class="flex min-w-0 gap-3">
                            @if ($donation->proof_path)
                                @if (str_ends_with(strtolower($donation->proof_path), '.pdf'))
                                    <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($donation->proof_path) }}"
                                        target="_blank" rel="noopener"
                                        class="grid h-16 w-16 shrink-0 place-items-center rounded-xl bg-rose-50 text-2xl"
                                        title="Lihat bukti (PDF)">📄</a>
                                @else
                                    <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($donation->proof_path) }}"
                                        target="_blank" rel="noopener">
                                        <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($donation->proof_path) }}"
                                            alt="Bukti transfer"
                                            class="h-16 w-16 shrink-0 rounded-xl border border-stone-200 object-cover">
                                    </a>
                                @endif
                            @else
                                <span
                                    class="grid h-16 w-16 shrink-0 place-items-center rounded-xl bg-stone-100 text-xl">🧾</span>
                            @endif

                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <p class="font-extrabold text-stone-900">{{ $donation->displayName() }}</p>
                                    <span
                                        class="rounded-full px-2 py-0.5 text-[10px] font-bold uppercase tracking-wide
                                        {{ $donation->status === 'approved' ? 'bg-emerald-100 text-emerald-700' : ($donation->status === 'rejected' ? 'bg-rose-100 text-rose-700' : 'bg-violet-100 text-violet-700') }}">
                                        {{ ['pending' => 'Menunggu', 'approved' => 'Disetujui', 'rejected' => 'Ditolak'][$donation->status] }}
                                    </span>
                                    <span
                                        class="rounded-full bg-stone-100 px-2 py-0.5 text-[10px] font-bold uppercase text-stone-500">
                                        {{ $donation->source === 'manual' ? 'Manual' : 'Form' }}</span>
                                </div>
                                <p class="mt-1 text-xs text-stone-500">
                                    {{ $donation->donated_at->translatedFormat('d M Y') }}
                                    · ID #{{ $donation->id }}
                                </p>
                                @if ($donation->prayer)
                                    <p class="mt-2 max-w-lg text-xs italic leading-relaxed text-stone-500">
                                        "{{ $donation->prayer }}"</p>
                                @endif
                                @if ($donation->status === 'rejected' && $donation->note)
                                    <p class="mt-2 text-xs font-semibold text-rose-600">Alasan: {{ $donation->note }}</p>
                                @endif
                            </div>
                        </div>

                        <div class="flex shrink-0 flex-col items-start gap-2 sm:items-end">
                            <p class="text-lg font-extrabold tabular-nums text-emerald-700">
                                {{ \App\Support\Money::format($donation->amount) }}</p>

                            @if ($donation->isPending())
                                <div class="flex flex-wrap items-center gap-2">
                                    <form action="{{ route('admin.donations.approve', $donation) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn-success-soft"
                                            onclick="return confirm('Setujui donasi ini?')">✓ Setujui</button>
                                    </form>
                                </div>
                                <form action="{{ route('admin.donations.reject', $donation) }}" method="POST"
                                    class="flex w-full flex-wrap items-center gap-2 sm:justify-end">
                                    @csrf
                                    <input type="text" name="note" maxlength="200"
                                        placeholder="Alasan tolak (opsional)"
                                        class="input !w-auto !flex-1 !rounded-lg !px-3 !py-1.5 !text-xs sm:!w-44">
                                    <button type="submit" class="btn-danger-soft"
                                        onclick="return confirm('Tolak donasi ini?')">✕ Tolak</button>
                                </form>
                            @endif

                            <form action="{{ route('admin.donations.destroy', $donation) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-[11px] font-semibold text-stone-400 hover:text-rose-600"
                                    onclick="return confirm('Hapus permanen data ini?')">Hapus data</button>
                            </form>
                        </div>
                    </div>
                </li>
            @endforeach
        </ul>

        <div class="mt-6">
            {{ $donations->links() }}
        </div>
    @endif
@endsection
