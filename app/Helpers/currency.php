<?php

if (!function_exists('humerhat_usd_rate')) {
    function humerhat_usd_rate(): int
    {
        return (int) config('humerhat.usd_to_idr_rate', 16200);
    }
}

if (!function_exists('humerhat_settlement_fee_percent')) {
    function humerhat_settlement_fee_percent(): float
    {
        return (float) config('humerhat.settlement_fee_percent', 3.5);
    }
}

if (!function_exists('humerhat_currency')) {
    function humerhat_currency(): string
    {
        $currency = strtoupper((string) session('currency', 'IDR'));
        return in_array($currency, ['IDR', 'USD'], true) ? $currency : 'IDR';
    }
}

if (!function_exists('humerhat_convert_price')) {
    function humerhat_convert_price(int $priceIdr, ?string $currency = null): float|int
    {
        $currency = $currency ?? humerhat_currency();

        if ($currency === 'USD') {
            return round($priceIdr / max(1, humerhat_usd_rate()), 2);
        }

        return $priceIdr;
    }
}

if (!function_exists('humerhat_format_price')) {
    function humerhat_format_price(int $priceIdr, ?string $currency = null): string
    {
        $currency = $currency ?? humerhat_currency();
        $amount = humerhat_convert_price($priceIdr, $currency);

        if ($currency === 'USD') {
            return '$' . number_format((float) $amount, 2, '.', ',');
        }

        return 'Rp ' . number_format((int) $amount, 0, ',', '.');
    }
}

if (!function_exists('humerhat_estimate_idr_payout')) {
    function humerhat_estimate_idr_payout(float $amountUsd): array
    {
        $grossIdr = $amountUsd * humerhat_usd_rate();
        $feeIdr = $grossIdr * (humerhat_settlement_fee_percent() / 100);
        $netIdr = $grossIdr - $feeIdr;

        return [
            'gross_idr' => (int) round($grossIdr),
            'fee_idr'   => (int) round($feeIdr),
            'net_idr'   => (int) round($netIdr),
        ];
    }
}