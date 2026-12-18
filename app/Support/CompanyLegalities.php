<?php

namespace App\Support;

use App\Models\WebsiteSetting;

class CompanyLegalities
{
    public const KEY = 'company_legalities';

    /** Keep the existing profile visible until the first save on each installation. */
    private const DEFAULTS = [
        ['label' => 'Akte Pendirian', 'value' => 'Notaris PUSPO ADI Cahyono, SH., M.Kn'],
        ['label' => 'Akte Perubahan', 'value' => 'Notaris AJI SUSANTO, S.H., M.KN'],
        ['label' => 'SK Kehakiman', 'value' => 'AHU-AH.01.09-0365633 TAHUN 2025'],
        ['label' => 'SIUP', 'value' => '510/054-DPMPTSP/PB/2026'],
        ['label' => 'NIB', 'value' => '1276000122694'],
        ['label' => 'SIUJK', 'value' => '050/SIUJK/DPMPSP/2026'],
        ['label' => 'Domisili', 'value' => '474.4/002/DW/2026'],
        ['label' => 'NPWP', 'value' => '74.277.430.0-953.000'],
    ];

    /** @return list<array{label: string, value: string}> */
    public static function rows(): array
    {
        return WebsiteSetting::getValue(self::KEY, self::DEFAULTS);
    }

    public static function save(array $rows): void
    {
        WebsiteSetting::updateOrCreate(['key' => self::KEY], [
            'group' => 'legalities',
            'label' => 'Legalitas Perusahaan',
            'type' => 'json',
            'value' => json_encode(array_values($rows), JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
        ]);
    }
}
