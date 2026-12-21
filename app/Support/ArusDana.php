<?php

namespace App\Support;

use App\Models\Disbursement;
use App\Models\Donation;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class ArusDana
{
    /**
     * Data chart untuk tiga periode: hari ini (per jam), 7 hari & 30 hari (per hari).
     *
     * @return array<string, array{labels: array<int, string>, masuk: array<int, int>, keluar: array<int, int>, saldo: array<int, int>}>
     */
    public static function chart(): array
    {
        return [
            'today' => self::hourly(),
            '7' => self::daily(7),
            '30' => self::daily(30),
        ];
    }

    /**
     * Rekap harian untuk tabel laporan & export.
     *
     * @return array<int, array{date: string, label: string, masuk: int, keluar: int, saldo: int}>
     */
    public static function recap(int $days = 30): array
    {
        $masuk = Donation::approved()
            ->whereDate('donated_at', '>=', now()->subDays($days - 1)->toDateString())
            ->selectRaw('donated_at as d, sum(amount) as total')
            ->groupBy('d')
            ->pluck('total', 'd');

        $keluar = Disbursement::query()
            ->whereDate('disbursed_at', '>=', now()->subDays($days - 1)->toDateString())
            ->selectRaw('disbursed_at as d, sum(amount) as total')
            ->groupBy('d')
            ->pluck('total', 'd');

        $rows = [];
        $saldo = 0;

        for ($i = $days - 1; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $key = $date->toDateString();
            $in = (int) ($masuk[$key] ?? 0);
            $out = (int) ($keluar[$key] ?? 0);
            $saldo += $in - $out;

            $rows[] = [
                'date' => $key,
                'label' => $date->translatedFormat('d M Y'),
                'masuk' => $in,
                'keluar' => $out,
                'saldo' => $saldo,
            ];
        }

        return $rows;
    }

    /**
     * @return array{labels: array<int, string>, masuk: array<int, int>, keluar: array<int, int>, saldo: array<int, int>}
     */
    protected static function hourly(): array
    {
        $hourExpression = match (DB::connection()->getDriverName()) {
            'pgsql' => "to_char(created_at, 'HH24')",
            default => "strftime('%H', created_at)",
        };

        $masuk = Donation::approved()
            ->whereDate('created_at', today())
            ->selectRaw("CAST({$hourExpression} AS INTEGER) as h, sum(amount) as total")
            ->groupBy('h')
            ->pluck('total', 'h');

        $keluar = Disbursement::query()
            ->whereDate('created_at', today())
            ->selectRaw("CAST({$hourExpression} AS INTEGER) as h, sum(amount) as total")
            ->groupBy('h')
            ->pluck('total', 'h');

        $labels = [];
        $in = [];
        $out = [];
        $saldo = 0;

        for ($h = 0; $h <= 23; $h++) {
            $labels[] = sprintf('%02d.00', $h);
            $in[] = (int) ($masuk[$h] ?? 0);
            $out[] = (int) ($keluar[$h] ?? 0);
            $saldo += $in[$h] - $out[$h];
        }

        return ['labels' => $labels, 'masuk' => $in, 'keluar' => $out, 'saldo' => self::cumulative($in, $out)];
    }

    /**
     * @return array{labels: array<int, string>, masuk: array<int, int>, keluar: array<int, int>, saldo: array<int, int>}
     */
    protected static function daily(int $days): array
    {
        $rows = array_slice(self::recap($days), -$days);

        $labels = [];
        $in = [];
        $out = [];

        foreach ($rows as $row) {
            $labels[] = Carbon::parse($row['date'])->translatedFormat('d M');
            $in[] = $row['masuk'];
            $out[] = $row['keluar'];
        }

        return ['labels' => $labels, 'masuk' => $in, 'keluar' => $out, 'saldo' => self::cumulative($in, $out)];
    }

    /**
     * @param  array<int, int>  $in
     * @param  array<int, int>  $out
     * @return array<int, int>
     */
    protected static function cumulative(array $in, array $out): array
    {
        $saldo = 0;
        $result = [];

        foreach ($in as $i => $value) {
            $saldo += $value - ($out[$i] ?? 0);
            $result[] = $saldo;
        }

        return $result;
    }
}
