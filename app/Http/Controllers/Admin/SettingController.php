<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function edit(): View
    {
        return view('admin.settings', [
            'settings' => Setting::allAsArray(),
            'bankAccounts' => Setting::bankAccounts(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'program_name' => ['required', 'string', 'max:100'],
            'motto' => ['nullable', 'string', 'max:200'],
            'city' => ['required', 'string', 'max:100'],
            'subuh_time' => ['required', 'string', 'regex:/^([01]?\d|2[0-3]):[0-5]\d$/'],
            'whatsapp' => ['required', 'string', 'max:30'],
            'address' => ['required', 'string', 'max:300'],
            'license' => ['nullable', 'string', 'max:300'],
            'qris_image' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'banks' => ['nullable', 'array'],
            'banks.*.bank' => ['nullable', 'string', 'max:50'],
            'banks.*.number' => ['nullable', 'string', 'max:50'],
            'banks.*.owner' => ['nullable', 'string', 'max:100'],
        ], [
            'subuh_time.regex' => 'Format waktu harus HH:MM, contoh 04:35.',
        ]);

        foreach (['program_name', 'motto', 'city', 'subuh_time', 'whatsapp', 'address', 'license'] as $key) {
            Setting::set($key, $validated[$key] ?? null);
        }

        if ($request->hasFile('qris_image')) {
            $old = Setting::get('qris_image');
            $path = $request->file('qris_image')->store('qris', 'public');
            Setting::set('qris_image', $path);

            if ($old) {
                \Storage::disk('public')->delete($old);
            }
        }

        $banks = array_values(array_filter(array_map(fn ($bank) => [
            'bank' => trim((string) ($bank['bank'] ?? '')),
            'number' => preg_replace('/\s+/', '', (string) ($bank['number'] ?? '')),
            'owner' => trim((string) ($bank['owner'] ?? '')),
        ], $validated['banks'] ?? []), fn ($bank) => $bank['number'] !== ''));

        Setting::set('bank_accounts', json_encode($banks));

        return redirect()->route('admin.settings.edit')->with('success', 'Pengaturan berhasil disimpan.');
    }
}
