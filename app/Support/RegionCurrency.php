<?php

if (!function_exists('dj_countries')) {
    function dj_countries(): array
    {
        return [
            'ID' => ['code' => 'ID', 'name' => 'Indonesia'],
            'SG' => ['code' => 'SG', 'name' => 'Singapore'],
            'MY' => ['code' => 'MY', 'name' => 'Malaysia'],
            'JP' => ['code' => 'JP', 'name' => 'Japan'],
            'US' => ['code' => 'US', 'name' => 'United States'],
        ];
    }
}

if (!function_exists('dj_currencies')) {
    function dj_currencies(): array
    {
        return [
            'IDR' => ['code' => 'IDR', 'label' => 'IDR - Indonesian Rupiah', 'rate' => 1],
            'USD' => ['code' => 'USD', 'label' => 'USD - US Dollar', 'rate' => 16000],
        ];
    }
}

if (!function_exists('current_country')) {
    function current_country(): array
    {
        $code = session('dj_country', 'ID');
        $countries = dj_countries();

        return $countries[$code] ?? $countries['ID'];
    }
}

if (!function_exists('current_currency')) {
    function current_currency(): string
    {
        $code = session('dj_currency', 'IDR');

        return array_key_exists($code, dj_currencies()) ? $code : 'IDR';
    }
}

if (!function_exists('format_price')) {
    function format_price(int|float $amountInIdr): string
    {
        if (current_currency() === 'USD') {
            return '$' . number_format($amountInIdr / 16000, 2, '.', ',') . ' USD';
        }

        return 'Rp ' . number_format($amountInIdr, 0, ',', '.');
    }
}

if (!function_exists('dj_flag_svg')) {
    function dj_flag_svg(string $code): string
    {
        return match ($code) {
            'SG' => '<svg width="22" height="15" viewBox="0 0 22 15" style="border:1px solid #E2DDD5;border-radius:2px;"><rect width="22" height="7.5" fill="#EF3340"/><rect y="7.5" width="22" height="7.5" fill="#FFFFFF"/><circle cx="6.2" cy="3.8" r="2.1" fill="#FFFFFF"/><circle cx="7.1" cy="3.8" r="1.7" fill="#EF3340"/></svg>',
            'MY' => '<svg width="22" height="15" viewBox="0 0 22 15" style="border:1px solid #E2DDD5;border-radius:2px;"><rect width="22" height="15" fill="#FFFFFF"/><rect width="22" height="2.2" fill="#CC0001"/><rect y="4.4" width="22" height="2.2" fill="#CC0001"/><rect y="8.8" width="22" height="2.2" fill="#CC0001"/><rect y="13" width="22" height="2" fill="#CC0001"/><rect width="11" height="8.5" fill="#010066"/><circle cx="5.5" cy="4.2" r="2.2" fill="#FFCC00"/></svg>',
            'JP' => '<svg width="22" height="15" viewBox="0 0 22 15" style="border:1px solid #E2DDD5;border-radius:2px;"><rect width="22" height="15" fill="#FFFFFF"/><circle cx="11" cy="7.5" r="3.6" fill="#BC002D"/></svg>',
            'US' => '<svg width="22" height="15" viewBox="0 0 22 15" style="border:1px solid #E2DDD5;border-radius:2px;"><rect width="22" height="15" fill="#FFFFFF"/><rect width="22" height="2.2" fill="#B22234"/><rect y="4.4" width="22" height="2.2" fill="#B22234"/><rect y="8.8" width="22" height="2.2" fill="#B22234"/><rect y="13" width="22" height="2" fill="#B22234"/><rect width="10.5" height="8.5" fill="#3C3B6E"/></svg>',
            default => '<svg width="22" height="15" viewBox="0 0 22 15" style="border:1px solid #E2DDD5;border-radius:2px;"><rect width="22" height="7.5" fill="#CE1126"/><rect y="7.5" width="22" height="7.5" fill="#FFFFFF"/></svg>',
        };
    }
}