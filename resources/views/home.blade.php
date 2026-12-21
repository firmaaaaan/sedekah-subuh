@extends('layouts.app')

@section('content')
    {{-- HERO --}}
    <section id="beranda" class="bg-gradient-to-b from-emerald-50/80 via-white to-white">
        <div class="mx-auto max-w-3xl px-4 py-14 text-center sm:py-20">
            <h1
                class="text-3xl font-extrabold leading-[1.2] tracking-tight text-slate-900 sm:text-4xl lg:text-[42px]">
                {{ $settings['program_name'] }}: Jemput Berkah di Awal Hari,<br class="hidden sm:block">
                Berbagi Tanpa Batas
            </h1>
            <p class="mx-auto mt-5 max-w-2xl text-sm leading-relaxed text-slate-500 sm:text-base">
                Platform sedekah subuh 100% transparan, amanah, dan langsung disalurkan untuk dhuafa, yatim, dan
                paket sarapan subuh jamaah.
            </p>
            <p class="mt-3 text-xs italic text-slate-400">"{{ $settings['motto'] }}"</p>
        </div>
    </section>

    {{-- RINGKASAN ANGKA --}}
    <section id="ringkasan" class="mx-auto max-w-6xl px-4 sm:px-6">
        <div class="grid gap-4 sm:grid-cols-3">
            <div class="relative overflow-hidden rounded-2xl border border-emerald-200 bg-white p-5 shadow-sm">
                <svg class="pointer-events-none absolute right-2 top-2 h-20 w-20 text-emerald-500/20" viewBox="0 0 80 80"
                    fill="none" stroke="currentColor" stroke-width="1.5">
                    <rect x="12" y="12" width="32" height="32" transform="rotate(45 28 28)" />
                    <rect x="36" y="36" width="32" height="32" transform="rotate(45 52 52)" />
                    <circle cx="40" cy="40" r="15" />
                </svg>
                <p class="text-xs font-extrabold text-emerald-700 sm:text-sm">Total Dana Terkumpul</p>
                <p data-count="{{ $totalIn }}"
                    class="mt-2 text-2xl font-extrabold tabular-nums text-emerald-600 sm:text-3xl">Rp 0</p>
                <p class="mt-1.5 text-[11px] font-semibold text-slate-400">
                    {{ number_format($donaturCount) }} donatur</p>
            </div>

            <div class="relative overflow-hidden rounded-2xl border border-amber-200 bg-white p-5 shadow-sm">
                <svg class="pointer-events-none absolute right-2 top-2 h-20 w-20 text-amber-500/25" viewBox="0 0 80 80"
                    fill="none" stroke="currentColor" stroke-width="1.5">
                    <rect x="12" y="12" width="32" height="32" transform="rotate(45 28 28)" />
                    <rect x="36" y="36" width="32" height="32" transform="rotate(45 52 52)" />
                    <circle cx="40" cy="40" r="15" />
                </svg>
                <p class="text-xs font-extrabold text-amber-600 sm:text-sm">Total Disalurkan</p>
                <p data-count="{{ $totalOut }}"
                    class="mt-2 text-2xl font-extrabold tabular-nums text-amber-600 sm:text-3xl">Rp 0</p>
                <p class="mt-1.5 text-[11px] font-semibold text-slate-400">
                    {{ number_format($programCount) }} program aksi subuh</p>
            </div>

            <div class="relative overflow-hidden rounded-2xl border border-emerald-200 bg-white p-5 shadow-sm">
                <svg class="pointer-events-none absolute right-2 top-2 h-20 w-20 text-emerald-500/20" viewBox="0 0 80 80"
                    fill="none" stroke="currentColor" stroke-width="1.5">
                    <rect x="12" y="12" width="32" height="32" transform="rotate(45 28 28)" />
                    <rect x="36" y="36" width="32" height="32" transform="rotate(45 52 52)" />
                    <circle cx="40" cy="40" r="15" />
                </svg>
                <p class="text-xs font-extrabold text-emerald-700 sm:text-sm">Sisa Saldo Kas Terbuka</p>
                <p data-count="{{ $balance }}"
                    class="mt-2 text-2xl font-extrabold tabular-nums text-emerald-600 sm:text-3xl">Rp 0</p>
                <p class="mt-1.5 text-[11px] font-semibold text-slate-400">Siap disalurkan, diperbarui
                    real-time</p>
            </div>
        </div>
    </section>

    {{-- BLOK PEMBAYARAN --}}
    <section id="sedekah" class="mx-auto max-w-6xl px-4 py-12 sm:px-6">
        <h2 class="text-lg font-extrabold tracking-tight text-slate-900 sm:text-xl">
            Sedekah Langsung via QRIS &amp; Bank</h2>

        <div class="mt-5 grid gap-5 lg:grid-cols-2">
            {{-- Kartu QRIS --}}
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <span class="inline-flex items-center gap-2">
                    <span class="flex gap-1">
                        <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                        <span class="h-2 w-2 rounded-full bg-amber-400"></span>
                        <span class="h-2 w-2 rounded-full bg-sky-500"></span>
                        <span class="h-2 w-2 rounded-full bg-rose-500"></span>
                    </span>
                    <span class="text-2xl font-black tracking-tight text-slate-900">QRIS</span>
                </span>

                <div class="mt-4 grid gap-5 sm:grid-cols-[auto_1fr] sm:items-start">
                    <div class="mx-auto rounded-2xl border border-slate-100 bg-slate-50 p-3 text-center sm:mx-0">
                        @if (!empty($settings['qris_image']))
                            <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($settings['qris_image']) }}"
                                alt="QRIS {{ $settings['program_name'] }}"
                                class="h-40 w-40 rounded-xl bg-white object-contain shadow-sm sm:h-44 sm:w-44">
                        @else
                            <div
                                class="grid h-40 w-40 place-items-center rounded-xl bg-white text-4xl shadow-sm sm:h-44 sm:w-44">
                                📷</div>
                        @endif
                        <p class="mt-2.5 text-xs font-extrabold text-slate-800">
                            {{ $settings['program_name'] }}</p>
                        <p class="truncate text-[10px] font-medium text-slate-400"
                            title="{{ $settings['address'] }}">{{ $settings['address'] }}</p>
                    </div>

                    <div>
                        @if (!empty($settings['qris_image']))
                            <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($settings['qris_image']) }}"
                                download="QRIS-{{ str_replace(' ', '-', $settings['program_name']) }}.png"
                                class="btn-primary w-full !py-2.5 text-xs sm:text-sm">⬇ Unduh QRIS</a>
                        @else
                            <span
                                class="btn-primary w-full !py-2.5 text-xs opacity-60 sm:text-sm">⬇ Unduh QRIS</span>
                        @endif

                        <p class="mt-3 text-xs leading-relaxed text-slate-500">
                            <strong class="font-bold text-slate-700">Scan Langsung dari E-Wallet / Mobile
                                Banking</strong><br>
                            (GoPay, OVO, Dana, LinkAja, BCA, Mandiri, dll)
                        </p>

                        <p class="mt-4 text-xs font-extrabold text-slate-700">Opsi nominal cepat:</p>
                        <div class="mt-2 flex flex-wrap gap-2">
                            @foreach ([5000, 10000, 25000, 50000] as $chip)
                                <button type="button" data-chip="{{ $chip }}"
                                    class="rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-bold text-slate-600 transition hover:border-emerald-400 hover:bg-emerald-50 hover:text-emerald-700">
                                    Rp {{ number_format($chip, 0, ',', '.') }}
                                </button>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            {{-- Kartu Transfer + Form --}}
            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="flex border-b border-slate-200 bg-slate-50">
                    <button type="button" data-pay-tab="bank"
                        class="flex-1 px-4 py-3.5 text-xs font-extrabold text-slate-900 transition shadow-[inset_0_-3px_0_0_#059669] sm:text-sm">
                        Transfer Bank Langsung
                    </button>
                    <button type="button" data-pay-tab="instant"
                        class="flex-1 border-l border-slate-200 px-4 py-3.5 text-xs font-bold text-slate-500 transition hover:text-slate-700 sm:text-sm">
                        Sedekah Langsung
                    </button>
                </div>

                <div class="p-5">
                    <div data-pay-panel="bank" class="space-y-3">
                        @forelse ($bankAccounts as $account)
                            <div
                                class="flex items-start gap-3 rounded-xl border border-slate-100 bg-slate-50 p-3.5">
                                <span
                                    class="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-white text-[11px] font-black text-slate-700 ring-1 ring-slate-200">
                                    {{ strtoupper(substr($account['bank'], 0, 4)) }}</span>
                                <div class="min-w-0 flex-1">
                                    <p class="text-[11px] font-semibold text-slate-400">
                                        {{ $account['bank'] }}</p>
                                    <p class="break-all font-mono text-sm font-extrabold text-slate-900 sm:text-base">
                                        {{ $account['number'] }}
                                        <span class="font-sans text-xs font-semibold text-slate-500">a.n.
                                            {{ $account['owner'] }}</span>
                                    </p>
                                </div>
                                <button type="button" data-copy="{{ $account['number'] }}" title="Salin nomor rekening"
                                    class="grid h-9 w-9 shrink-0 place-items-center rounded-lg border border-slate-200 bg-white text-slate-500 transition hover:border-emerald-400 hover:text-emerald-600">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8"
                                        stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                        <rect x="9" y="9" width="13" height="13" rx="2" />
                                        <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1" />
                                    </svg>
                                </button>
                            </div>
                        @empty
                            <p class="rounded-xl bg-slate-50 p-4 text-center text-sm text-slate-500">Belum ada nomor
                                rekening terdaftar.</p>
                        @endforelse
                        <p class="text-[11px] font-medium text-slate-400">Transfer sesuai nominal, lalu isi form
                            konfirmasi di bawah.</p>
                    </div>

                    <div data-pay-panel="instant" class="hidden">
                        <div
                            class="rounded-xl border border-emerald-100 bg-emerald-50 p-4 text-xs leading-relaxed text-emerald-900">
                            <strong class="font-extrabold">Sudah scan QRIS / bayar lewat e-wallet?</strong><br>
                            Cukup isi Form Konfirmasi Donasi di bawah ini, lalu unggah bukti pembayaran agar
                            verifikasi lebih cepat. 👍
                        </div>
                    </div>

                    <h3 class="mt-5 text-sm font-extrabold text-slate-800">Form Konfirmasi Donasi
                        <span class="font-medium text-slate-400">(Opsional)</span></h3>

                    <form action="{{ route('donations.store') }}" method="POST" enctype="multipart/form-data"
                        class="mt-3" id="donation-form">
                        @csrf
                        <input type="hidden" name="method" id="payment-method" value="{{ old('method', 'transfer') }}">

                        <div class="grid gap-3 sm:grid-cols-2">
                            <div>
                                <input class="input" type="text" name="name" value="{{ old('name') }}"
                                    placeholder="Nama (atau Hamba Allah)" maxlength="100"
                                    {{ old('is_anonymous') ? 'disabled' : '' }}>
                                <label
                                    class="mt-1.5 flex cursor-pointer items-center gap-1.5 text-[11px] font-semibold text-slate-500">
                                    <input type="checkbox" id="is_anonymous" name="is_anonymous" value="1"
                                        class="h-3.5 w-3.5 rounded border-slate-300 text-emerald-600 focus:ring-emerald-500"
                                        {{ old('is_anonymous') ? 'checked' : '' }}>
                                    Tampilkan sebagai Hamba Allah
                                </label>
                                @error('name')
                                    <p class="mt-1 text-[11px] font-semibold text-rose-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <div class="relative">
                                    <span
                                        class="pointer-events-none absolute inset-y-0 left-4 flex items-center text-sm font-bold text-slate-400">Rp</span>
                                    <input class="input pl-10 font-bold tabular-nums" type="text" inputmode="numeric"
                                        id="amount" name="amount"
                                        value="{{ old('amount') ? number_format((int) preg_replace('/\D/', '', old('amount')), 0, ',', '.') : '' }}"
                                        placeholder="Nominal" autocomplete="off">
                                </div>
                                @error('amount')
                                    <p class="mt-1 text-[11px] font-semibold text-rose-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <input class="input" type="text" name="prayer" value="{{ old('prayer') }}"
                                    placeholder="Doa Donatur" maxlength="300">
                                @error('prayer')
                                    <p class="mt-1 text-[11px] font-semibold text-rose-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <input
                                    class="input cursor-pointer file:mr-2 file:cursor-pointer file:rounded-lg file:border-0 file:bg-emerald-50 file:px-2.5 file:py-1 file:text-[11px] file:font-bold file:text-emerald-700 hover:file:bg-emerald-100"
                                    type="file" name="proof" accept=".jpg,.jpeg,.png,.webp,.pdf">
                                @error('proof')
                                    <p class="mt-1 text-[11px] font-semibold text-rose-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <label
                            class="mt-3 flex cursor-pointer items-start gap-2 rounded-lg bg-slate-50 px-3 py-2.5 text-[11px] font-semibold leading-relaxed text-slate-600">
                            <input type="checkbox" name="confirm_transfer" value="1" required
                                class="mt-0.5 h-3.5 w-3.5 shrink-0 rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                            Saya menyatakan sudah mentransfer / membayar sesuai nominal di atas.
                        </label>

                        <button type="submit"
                            class="btn-primary mt-3 w-full !rounded-xl !py-3 text-sm">Kirim Konfirmasi &amp;
                            Aminkan Doa</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    {{-- LAPORAN TRANSPARANSI --}}
    <section id="laporan" class="border-t border-slate-100 bg-slate-50">
        <div class="mx-auto max-w-6xl px-4 py-12 sm:px-6">
            <h2 class="text-lg font-extrabold tracking-tight text-slate-900 sm:text-xl">
                Laporan Transparansi &amp; Doa Real-Time</h2>

            <div class="mt-5 grid gap-5 lg:grid-cols-2">
                {{-- Donasi Masuk --}}
                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <div class="border-b border-slate-100 px-5 py-4">
                        <h3 class="text-sm font-extrabold text-slate-800">Donasi Masuk &amp; Doa Terbaru</h3>
                    </div>

                    @if ($donations->isEmpty())
                        <p class="p-8 text-center text-sm text-slate-500">Belum ada donasi terverifikasi.</p>
                    @else
                        <ul class="divide-y divide-slate-100">
                            @foreach ($donations->take(8) as $donation)
                                <li class="flex items-center gap-3 px-5 py-4">
                                    <div class="min-w-0 flex-1">
                                        <p class="text-sm font-extrabold text-slate-900">
                                            {{ $donation->displayName() }} -
                                            {{ \App\Support\Money::format($donation->amount) }}</p>
                                        <p class="mt-1 text-xs leading-relaxed text-slate-500">
                                            {{ $donation->prayer ?: 'Semoga menjadi amal jariyah.' }}</p>
                                    </div>

                                    @if ($donation->prayer)
                                        <button type="button" data-aminkan="{{ route('donations.aminkan', $donation) }}"
                                            data-count-label="{{ $donation->prayer_count }}"
                                            class="shrink-0 rounded-lg border border-emerald-200 bg-emerald-50 px-3 py-2 text-[11px] font-extrabold text-emerald-700 transition hover:bg-emerald-100">
                                            🕌 Aminkan ({{ $donation->prayer_count }})
                                        </button>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>

                {{-- Penyaluran --}}
                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <div class="border-b border-slate-100 px-5 py-4">
                        <h3 class="text-sm font-extrabold text-slate-800">Dokumentasi Penyaluran Terbaru</h3>
                    </div>

                    @if ($disbursements->isEmpty())
                        <p class="p-8 text-center text-sm text-slate-500">Belum ada penyaluran tercatat.</p>
                    @else
                        <ul class="relative divide-y divide-slate-100">
                            @foreach ($disbursements as $item)
                                <li class="flex items-center gap-3 px-5 py-4">
                                    <span
                                        class="h-2.5 w-2.5 shrink-0 rounded-full bg-emerald-500 ring-4 ring-emerald-50"></span>
                                    <div class="min-w-0 flex-1">
                                        <p class="text-sm font-extrabold leading-snug text-slate-900">
                                            {{ $item->description }}</p>
                                        <p class="mt-1 text-xs font-bold text-slate-600">
                                            {{ \App\Support\Money::format($item->amount) }}</p>
                                    </div>

                                    @if ($item->photo_path)
                                        <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($item->photo_path) }}"
                                            target="_blank" rel="noopener" class="shrink-0">
                                            <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($item->photo_path) }}"
                                                alt="Dokumentasi"
                                                class="h-14 w-14 rounded-xl border border-slate-100 object-cover shadow-sm">
                                        </a>
                                    @else
                                        <span
                                            class="grid h-14 w-14 shrink-0 place-items-center rounded-xl bg-slate-50 text-lg">🏠</span>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>

            <div class="mt-6 text-center">
                <a href="{{ route('laporan.publik') }}" target="_blank" rel="noopener"
                    class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-extrabold text-slate-700 shadow-sm transition hover:border-emerald-300 hover:bg-emerald-50 hover:text-emerald-700">
                    ⬇ Unduh Laporan Keuangan PDF
                </a>
            </div>
        </div>
    </section>

    @push('scripts')
        <script>
            (function () {
                const methodInput = document.getElementById('payment-method');
                const amount = document.getElementById('amount');
                const form = document.getElementById('donation-form');

                // Tab transfer / sedekah langsung
                const tabs = document.querySelectorAll('[data-pay-tab]');
                const setTab = (name) => {
                    tabs.forEach((tab) => {
                        const active = tab.dataset.payTab === name;
                        tab.classList.toggle('text-slate-900', active);
                        tab.classList.toggle('font-extrabold', active);
                        tab.classList.toggle('shadow-[inset_0_-3px_0_0_#059669]', active);
                        tab.classList.toggle('text-slate-500', !active);
                        tab.classList.toggle('font-bold', !active);
                    });
                    document.querySelectorAll('[data-pay-panel]').forEach((panel) => {
                        panel.classList.toggle('hidden', panel.dataset.payPanel !== name);
                    });
                    if (methodInput) methodInput.value = name === 'bank' ? 'transfer' : 'qris';
                };
                tabs.forEach((tab) => tab.addEventListener('click', () => setTab(tab.dataset.payTab)));

                // Sinkronkan metode saat submit sesuai tab aktif
                form.addEventListener('submit', () => {
                    const active = document.querySelector('[data-pay-tab].shadow-\\[inset_0_-3px_0_0_\\#059669\\]');
                    if (methodInput && active) methodInput.value = active.dataset.payTab === 'bank' ? 'transfer' : 'qris';
                });

                // Format nominal
                const syncAmount = (raw) => {
                    const digits = raw.replace(/\D/g, '');
                    amount.value = digits ? Number(digits).toLocaleString('id-ID') : '';
                };
                amount.addEventListener('input', () => syncAmount(amount.value));
                document.querySelectorAll('[data-chip]').forEach((chip) => {
                    chip.addEventListener('click', () => {
                        syncAmount(chip.dataset.chip);
                        if (methodInput) methodInput.value = 'qris';
                        form.scrollIntoView({ behavior: 'smooth', block: 'center' });
                        amount.focus({ preventScroll: true });
                    });
                });

                // Centang Hamba Allah
                const anonymous = document.getElementById('is_anonymous');
                const nameInput = form.querySelector('input[name="name"]');
                anonymous.addEventListener('change', () => {
                    nameInput.disabled = anonymous.checked;
                    if (anonymous.checked) nameInput.value = '';
                });

                // Aminkan doa
                document.addEventListener('click', async (event) => {
                    const button = event.target.closest('[data-aminkan]');
                    if (!button || button.disabled) return;

                    const original = button.innerHTML;
                    button.disabled = true;
                    button.classList.add('opacity-60');

                    try {
                        const response = await fetch(button.dataset.aminkan, {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                                'Accept': 'application/json',
                            },
                        });

                        if (!response.ok) throw new Error('gagal');

                        const data = await response.json();
                        button.innerHTML = '✓ Diaminkan (' + data.count + ')';
                        button.classList.remove('border-emerald-200', 'bg-emerald-50', 'text-emerald-700', 'hover:bg-emerald-100', 'opacity-60');
                        button.classList.add('border-emerald-600', 'bg-emerald-600', 'text-white');
                    } catch (error) {
                        button.disabled = false;
                        button.classList.remove('opacity-60');
                        button.innerHTML = original;
                    }
                });
            })();
        </script>
    @endpush
@endsection
