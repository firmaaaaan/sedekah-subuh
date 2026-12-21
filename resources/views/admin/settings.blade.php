@extends('layouts.admin')

@section('title', 'Pengaturan Dasar')

@section('content')
    <div class="mb-5">
        <h1 class="text-xl font-extrabold text-stone-900 sm:text-2xl">Pengaturan Dasar</h1>
        <p class="mt-1 text-sm text-stone-500">Perbarui gambar QRIS, rekening bank, dan kontak pengelola.</p>
    </div>

    <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="grid gap-6 lg:grid-cols-2">
            {{-- Identitas program --}}
            <div class="card">
                <h2 class="text-sm font-extrabold uppercase tracking-wider text-stone-500">Identitas Program</h2>
                <div class="mt-4 space-y-4">
                    <div>
                        <label class="label" for="program_name">Nama Program</label>
                        <input class="input" type="text" id="program_name" name="program_name"
                            value="{{ old('program_name', $settings['program_name']) }}" required maxlength="100">
                        @error('program_name')
                            <p class="mt-1.5 text-xs font-semibold text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="label" for="motto">Motto Singkat</label>
                        <input class="input" type="text" id="motto" name="motto"
                            value="{{ old('motto', $settings['motto']) }}" maxlength="200"
                            placeholder="Sedikit setiap subuh, besar dampaknya...">
                        @error('motto')
                            <p class="mt-1.5 text-xs font-semibold text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- Jadwal subuh --}}
            <div class="card">
                <h2 class="text-sm font-extrabold uppercase tracking-wider text-stone-500">Jadwal Subuh</h2>
                <div class="mt-4 grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="label" for="city">Kota</label>
                        <input class="input" type="text" id="city" name="city"
                            value="{{ old('city', $settings['city']) }}" required maxlength="100">
                        @error('city')
                            <p class="mt-1.5 text-xs font-semibold text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="label" for="subuh_time">Jam Subuh (WIB)</label>
                        <input class="input" type="time" id="subuh_time" name="subuh_time"
                            value="{{ old('subuh_time', $settings['subuh_time']) }}" required>
                        @error('subuh_time')
                            <p class="mt-1.5 text-xs font-semibold text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                <p class="hint">Ditampilkan pada hero situs publik bersama hitung mundur.</p>
            </div>

            {{-- QRIS --}}
            <div class="card">
                <h2 class="text-sm font-extrabold uppercase tracking-wider text-stone-500">Gambar QRIS</h2>

                <div class="mt-4 flex flex-wrap items-start gap-4">
                    @if (!empty($settings['qris_image']))
                        <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($settings['qris_image']) }}"
                            alt="QRIS saat ini"
                            class="h-36 w-36 rounded-xl border border-stone-200 bg-stone-50 object-contain p-2">
                    @else
                        <div
                            class="grid h-36 w-36 place-items-center rounded-xl border border-dashed border-stone-300 bg-stone-50 text-center text-xs font-semibold text-stone-400">
                            Belum ada<br>QRIS</div>
                    @endif

                    <div class="min-w-48 flex-1">
                        <label class="label" for="qris_image">Unggah QRIS Baru</label>
                        <input class="input file:mr-3 file:cursor-pointer file:rounded-lg file:border-0 file:bg-emerald-50 file:px-3 file:py-1.5 file:text-xs file:font-bold file:text-emerald-700 hover:file:bg-emerald-100"
                            type="file" id="qris_image" name="qris_image" accept=".jpg,.jpeg,.png,.webp">
                        <p class="hint">JPG/PNG/WebP · Maks 5 MB. Gambar lama otomatis diganti.</p>
                        @error('qris_image')
                            <p class="mt-1.5 text-xs font-semibold text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- Kontak & legalitas --}}
            <div class="card">
                <h2 class="text-sm font-extrabold uppercase tracking-wider text-stone-500">Kontak &amp; Legalitas</h2>
                <div class="mt-4 space-y-4">
                    <div>
                        <label class="label" for="whatsapp">Nomor WhatsApp Admin</label>
                        <input class="input" type="text" id="whatsapp" name="whatsapp"
                            value="{{ old('whatsapp', $settings['whatsapp']) }}" required placeholder="6281234567890"
                            maxlength="30">
                        <p class="hint">Format internasional tanpa tanda +, contoh 6281234567890.</p>
                        @error('whatsapp')
                            <p class="mt-1.5 text-xs font-semibold text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="label" for="address">Alamat Sekretariat</label>
                        <textarea class="input resize-none" id="address" name="address" rows="2"
                            required maxlength="300">{{ old('address', $settings['address']) }}</textarea>
                        @error('address')
                            <p class="mt-1.5 text-xs font-semibold text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="label" for="license">Keterangan Izin Lembaga</label>
                        <textarea class="input resize-none" id="license" name="license" rows="2"
                            maxlength="300">{{ old('license', $settings['license']) }}</textarea>
                        @error('license')
                            <p class="mt-1.5 text-xs font-semibold text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        {{-- Rekening bank --}}
        <div class="card mt-6">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <h2 class="text-sm font-extrabold uppercase tracking-wider text-stone-500">Rekening Bank</h2>
                <button type="button" id="add-bank"
                    class="btn-soft !rounded-lg !px-3 !py-2 text-xs">＋ Tambah Rekening</button>
            </div>

            <div id="bank-rows" class="mt-4 space-y-3">
                @forelse ($bankAccounts as $index => $account)
                    <div class="bank-row grid items-end gap-3 rounded-xl border border-stone-200 bg-stone-50 p-3 sm:grid-cols-[1fr_1.4fr_1.4fr_auto]">
                        <div>
                            <label class="label !mb-1 text-xs">Bank</label>
                            <input class="input !py-2" type="text" name="banks[{{ $index }}][bank]"
                                value="{{ old("banks.$index.bank", $account['bank']) }}" placeholder="BSI" maxlength="50">
                        </div>
                        <div>
                            <label class="label !mb-1 text-xs">No. Rekening</label>
                            <input class="input !py-2" type="text" name="banks[{{ $index }}][number]"
                                value="{{ old("banks.$index.number", $account['number']) }}" placeholder="1234567890"
                                maxlength="50" required>
                        </div>
                        <div>
                            <label class="label !mb-1 text-xs">Nama Pemilik</label>
                            <input class="input !py-2" type="text" name="banks[{{ $index }}][owner]"
                                value="{{ old("banks.$index.owner", $account['owner']) }}"
                                placeholder="Yayasan ..." maxlength="100">
                        </div>
                        <button type="button" class="remove-bank btn-danger-soft h-10 !px-3"
                            title="Hapus rekening">✕</button>
                    </div>
                @empty
                    <p class="rounded-xl bg-stone-50 px-4 py-4 text-center text-sm text-stone-500" id="bank-empty">
                        Belum ada rekening. Klik "Tambah Rekening".</p>
                @endforelse
            </div>
            @error('banks')
                <p class="mt-2 text-xs font-semibold text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="mt-6 flex justify-end">
            <button type="submit" class="btn-primary sm:min-w-56">Simpan Semua Pengaturan</button>
        </div>
    </form>

    <template id="bank-template">
        <div class="bank-row grid items-end gap-3 rounded-xl border border-stone-200 bg-stone-50 p-3 sm:grid-cols-[1fr_1.4fr_1.4fr_auto]">
            <div>
                <label class="label !mb-1 text-xs">Bank</label>
                <input class="input !py-2" type="text" name="banks[__INDEX__][bank]" placeholder="Mandiri"
                    maxlength="50">
            </div>
            <div>
                <label class="label !mb-1 text-xs">No. Rekening</label>
                <input class="input !py-2" type="text" name="banks[__INDEX__][number]" placeholder="1234567890"
                    maxlength="50" required>
            </div>
            <div>
                <label class="label !mb-1 text-xs">Nama Pemilik</label>
                <input class="input !py-2" type="text" name="banks[__INDEX__][owner]" placeholder="Yayasan ..."
                    maxlength="100">
            </div>
            <button type="button" class="remove-bank btn-danger-soft h-10 !px-3" title="Hapus rekening">✕</button>
        </div>
    </template>

    @push('scripts')
        <script>
            (function () {
                const container = document.getElementById('bank-rows');
                const template = document.getElementById('bank-template');

                function nextIndex() {
                    const indices = Array.from(container.querySelectorAll('input[name^="banks["]')).map((input) => {
                        const match = input.name.match(/banks\[(\d+)\]/);
                        return match ? Number(match[1]) : -1;
                    });
                    return indices.length ? Math.max.apply(null, indices) + 1 : 0;
                }

                document.getElementById('add-bank').addEventListener('click', () => {
                    const empty = document.getElementById('bank-empty');
                    if (empty) empty.remove();

                    const html = template.innerHTML.replaceAll('__INDEX__', String(nextIndex()));
                    container.insertAdjacentHTML('beforeend', html);
                    const inputs = container.querySelectorAll('input');
                    if (inputs.length) inputs[inputs.length - 3].focus();
                });

                container.addEventListener('click', (event) => {
                    const button = event.target.closest('.remove-bank');
                    if (!button) return;
                    button.closest('.bank-row').remove();

                    if (!container.querySelector('.bank-row')) {
                        container.insertAdjacentHTML('beforeend',
                            '<p class="rounded-xl bg-stone-50 px-4 py-4 text-center text-sm text-stone-500" id="bank-empty">Belum ada rekening. Klik "Tambah Rekening".</p>');
                    }
                });
            })();
        </script>
    @endpush
@endsection
