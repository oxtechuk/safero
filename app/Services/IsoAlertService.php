<?php

namespace App\Services;

use App\Models\IsoCalibrationAsset;
use App\Models\IsoCapa;
use App\Models\IsoLegalRequirement;
use App\Models\IsoProcedure;

class IsoAlertService
{
    /**
     * Compute real-time ISO compliance alerts across calibration, CAPA, procedures, and legal items.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function getAlerts(): array
    {
        $alerts = [];
        $today = now()->startOfDay();
        $soon = now()->addDays(30)->endOfDay();

        // 1. Calibration assets expired or due within 30 days
        $calAssets = IsoCalibrationAsset::whereNotNull('next_calibration_date')
            ->where('next_calibration_date', '<=', $soon)
            ->orderBy('next_calibration_date')
            ->get();

        foreach ($calAssets as $asset) {
            $isExpired = $asset->next_calibration_date->lt($today);
            $alerts[] = [
                'type' => 'calibration',
                'severity' => $isExpired ? 'critical' : 'warning',
                'title' => $isExpired
                    ? __('معايرة جهاز منتهية:').' '.$asset->name
                    : __('معايرة جهاز تنتهي قريباً:').' '.$asset->name,
                'meta' => $asset->asset_code.' • '.$asset->next_calibration_date->format('Y-m-d'),
                'route' => route('iso.risks'),
            ];
        }

        // 2. Overdue open CAPAs
        $overdueCapas = IsoCapa::whereIn('status', ['open', 'in_progress'])
            ->whereNotNull('due_date')
            ->where('due_date', '<', $today)
            ->orderBy('due_date')
            ->get();

        foreach ($overdueCapas as $capa) {
            $alerts[] = [
                'type' => 'capa',
                'severity' => 'critical',
                'title' => __('إجراء تصحيحي متأخر (CAPA):').' '.$capa->title,
                'meta' => $capa->capa_number.' • '.$capa->due_date->format('Y-m-d'),
                'route' => route('iso.audits'),
            ];
        }

        // 3. Procedures due for review within 30 days
        $reviewProcs = IsoProcedure::where('status', 'active')
            ->whereNotNull('review_date')
            ->where('review_date', '<=', $soon)
            ->orderBy('review_date')
            ->get();

        foreach ($reviewProcs as $proc) {
            $alerts[] = [
                'type' => 'procedure',
                'severity' => $proc->review_date->lt($today) ? 'critical' : 'warning',
                'title' => __('إجراء حان موعد مراجعته:').' '.$proc->title,
                'meta' => $proc->code.' • '.$proc->review_date->format('Y-m-d'),
                'route' => route('iso.procedures'),
            ];
        }

        // 4. Legal requirements expiring within 30 days
        $legalDue = IsoLegalRequirement::whereNotNull('expiry_date')
            ->where('expiry_date', '<=', $soon)
            ->orderBy('expiry_date')
            ->get();

        foreach ($legalDue as $leg) {
            $alerts[] = [
                'type' => 'legal',
                'severity' => $leg->expiry_date->lt($today) ? 'critical' : 'warning',
                'title' => __('متطلب قانوني / اعتماد قارب على الانتهاء:').' '.$leg->title,
                'meta' => $leg->code.' • '.$leg->expiry_date->format('Y-m-d'),
                'route' => route('iso.risks'),
            ];
        }

        return $alerts;
    }
}
