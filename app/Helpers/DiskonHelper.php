<?php

namespace App\Helpers;

class DiskonHelper
{
    /**
     * Hitung diskon otomatis berdasarkan subtotal
     * Diskon Rp 10.000 untuk minimal belanja Rp 200.000
     *
     * @param float $subtotal
     * @return array
     */
    public static function hitungDiskonOtomatis(float $subtotal): array
    {
        $minBelanja = 200000; // Minimal belanja Rp 200.000
        $diskonNominal = 10000; // Diskon Rp 10.000

        if ($subtotal >= $minBelanja) {
            return [
                'diskon' => $diskonNominal,
                'keterangan' => 'Diskon Rp 10.000 (min. belanja Rp 200.000)',
                'subtotal_setelah_diskon' => $subtotal - $diskonNominal
            ];
        }

        return [
            'diskon' => 0,
            'keterangan' => null,
            'subtotal_setelah_diskon' => $subtotal
        ];
    }

    /**
     * Format diskon untuk ditampilkan
     *
     * @param int $diskon
     * @return string|null
     */
    public static function formatDiskon(int $diskon): ?string
    {
        if ($diskon <= 0) {
            return null;
        }
        return '- Rp ' . number_format($diskon, 0, ',', '.');
    }
}