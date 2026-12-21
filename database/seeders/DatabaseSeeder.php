<?php

namespace Database\Seeders;

use App\Models\Disbursement;
use App\Models\Donation;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@sedekahsubuh.id'],
            [
                'name' => 'Admin Sedekah Subuh',
                'password' => 'password',
            ]
        );

        foreach (Setting::defaults() as $key => $value) {
            if ($value !== null) {
                Setting::query()->firstOrCreate(['key' => $key], ['value' => $value]);
            }
        }

        if (Donation::query()->exists()) {
            return;
        }

        $amounts = [10000, 25000, 50000, 100000, 25000, 50000, 10000, 250000, 75000, 50000, 20000, 100000, 30000, 150000];

        foreach ($amounts as $index => $amount) {
            Donation::factory()->create([
                'amount' => $amount,
                'status' => Donation::STATUS_APPROVED,
                'method' => $index % 3 === 0 ? 'qris' : 'transfer',
                'donated_at' => now()->subDays(count($amounts) - $index)->toDateString(),
            ]);
        }

        Donation::factory()->count(3)->pending()->create();
        Donation::factory()->count(2)->rejected()->create();

        foreach ([
            [10, 150000, '50 Nasi Box Masjid Al-Ikhlas'],
            [7, 200000, 'Paket sembako warga terdampak banjir RT 03'],
            [4, 125000, 'Konsumsi shalat subuh berjamaah'],
            [1, 175000, 'Bingkisan untuk 20 anak yatim'],
        ] as [$daysAgo, $amount, $description]) {
            Disbursement::create([
                'disbursed_at' => now()->subDays($daysAgo)->toDateString(),
                'amount' => $amount,
                'description' => $description,
            ]);
        }
    }
}
