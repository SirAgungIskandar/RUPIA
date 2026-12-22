<?php

namespace App\Models;

use Illuminate\Support\Str;

/**
 * Model khusus halaman Dashboard (/dashboard) untuk fitur Tabungan untuk Meraih Impian.
 * Data sementara disimpan di session Laravel aktif (key: dashboard_tabungan_impian).
 * Digunakan oleh App\Http\Controllers\dashboardController.
 */
class DashboardTabunganImpian
{
    public const SESSION_KEY = 'dashboard_tabungan_impian';

    /**
     * Ambil seluruh daftar target tabungan impian milik sesi saat ini.
     *
     * @return array<int, array{id: string, nama: string, target: int, terkumpul: int, tenggat: ?string, dibuat_pada: string}>
     */
    public static function all(): array
    {
        $items = session(self::SESSION_KEY, []);

        return is_array($items) ? array_values($items) : [];
    }

    /**
     * Ringkasan total tabungan impian.
     *
     * @return array{total_target: int, total_terkumpul: int, sisa_total: int, persen_total: int, jumlah_target: int, jumlah_tercapai: int}
     */
    public static function ringkasan(array $items): array
    {
        $totalTarget = 0;
        $totalTerkumpul = 0;
        $jumlahTercapai = 0;

        foreach ($items as $item) {
            $target = (int) ($item['target'] ?? 0);
            $terkumpul = (int) ($item['terkumpul'] ?? 0);
            $totalTarget += $target;
            $totalTerkumpul += $terkumpul;

            if ($target > 0 && $terkumpul >= $target) {
                $jumlahTercapai++;
            }
        }

        $persenTotal = $totalTarget > 0
            ? (int) min(100, round(($totalTerkumpul / $totalTarget) * 100))
            : 0;

        return [
            'total_target' => $totalTarget,
            'total_terkumpul' => $totalTerkumpul,
            'sisa_total' => max(0, $totalTarget - $totalTerkumpul),
            'persen_total' => $persenTotal,
            'jumlah_target' => count($items),
            'jumlah_tercapai' => $jumlahTercapai,
        ];
    }

    public static function create(string $nama, int $target, int $setoranAwal = 0, ?string $tenggat = null): array
    {
        $items = self::all();

        $baru = [
            'id' => (string) Str::uuid(),
            'nama' => trim($nama),
            'target' => $target,
            'terkumpul' => max(0, $setoranAwal),
            'tenggat' => $tenggat ?: null,
            'dibuat_pada' => now()->toDateString(),
        ];

        array_unshift($items, $baru);
        session([self::SESSION_KEY => $items]);

        return $baru;
    }

    public static function setor(string $id, int $nominal): ?array
    {
        $items = self::all();
        $updated = null;

        foreach ($items as &$item) {
            if (($item['id'] ?? '') === $id) {
                $item['terkumpul'] = (int) ($item['terkumpul'] ?? 0) + $nominal;
                $updated = $item;
                break;
            }
        }
        unset($item);

        if ($updated !== null) {
            session([self::SESSION_KEY => $items]);
        }

        return $updated;
    }

    public static function delete(string $id): bool
    {
        $items = self::all();
        $awal = count($items);

        $sisa = array_values(array_filter(
            $items,
            fn (array $item) => ($item['id'] ?? '') !== $id
        ));

        if (count($sisa) === $awal) {
            return false;
        }

        session([self::SESSION_KEY => $sisa]);

        return true;
    }

    public static function parseNominal(mixed $raw): ?int
    {
        $text = trim((string) $raw);

        if ($text === '' || str_contains($text, '-')) {
            return null;
        }

        $digits = preg_replace('/\D+/', '', $text);

        if ($digits === null || $digits === '') {
            return null;
        }

        return (int) $digits;
    }
}
