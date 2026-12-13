<?php

namespace Database\Seeders;

use App\Models\IsoAlertRule;
use App\Models\IsoAudit;
use App\Models\IsoCalibrationAsset;
use App\Models\IsoCapa;
use App\Models\IsoFormTemplate;
use App\Models\IsoJobDescription;
use App\Models\IsoLegalRequirement;
use App\Models\IsoPolicy;
use App\Models\IsoProcedure;
use App\Models\IsoRisk;
use App\Models\IsoStandard;
use App\Models\IsoWorkInstruction;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class IsoModulesSeeder extends Seeder
{
    public function run(): void
    {
        $catalogPath = database_path('seeders/data/iso_catalog.json');
        $catalog = file_exists($catalogPath)
            ? json_decode((string) file_get_contents($catalogPath), true)
            : [];

        // 1. Standards (5 core ISO standards)
        foreach ($catalog['standards'] ?? [] as $std) {
            $clauses = array_map(fn ($c) => [
                'clause' => $c['clause'] ?? '',
                'title_ar' => $c['titleAr'] ?? ($c['title_ar'] ?? ''),
            ], $std['clauses'] ?? []);

            IsoStandard::updateOrCreate(
                ['code' => $std['id'] ?? $std['code']],
                [
                    'name_ar' => $std['nameAr'] ?? $std['code'],
                    'name_en' => $std['nameEn'] ?? $std['code'],
                    'version' => $std['version'] ?? '2026',
                    'scope' => $std['scope'] ?? '',
                    'accent_hex' => '#0E4DA4',
                    'is_core' => (bool) ($std['isCore'] ?? true),
                    'is_active' => (bool) ($std['isActive'] ?? true),
                    'clauses' => $clauses,
                ]
            );
        }

        // 2. Policies (11 official policies)
        foreach ($catalog['policies'] ?? [] as $pol) {
            IsoPolicy::updateOrCreate(
                ['code' => $pol['code']],
                [
                    'title' => $pol['title'],
                    'standards' => $pol['standards'] ?? [],
                    'owner' => $pol['owner'] ?? 'الإدارة العليا',
                    'effective_date' => $pol['effectiveDate'] ?? now()->startOfYear()->toDateString(),
                    'summary' => $pol['summary'] ?? '',
                    'commitments' => $pol['commitments'] ?? [],
                ]
            );
        }

        // 3. Procedures (43 controlled procedures)
        foreach ($catalog['procedures'] ?? [] as $proc) {
            IsoProcedure::updateOrCreate(
                ['code' => $proc['code']],
                [
                    'title' => $proc['title'],
                    'package_type' => $proc['packageType'] ?? 'shared',
                    'category' => $proc['category'] ?? 'إجراء عام',
                    'standards' => $proc['standards'] ?? [],
                    'clauses' => $proc['clauses'] ?? [],
                    'version' => $proc['version'] ?? '01',
                    'issue_date' => $proc['issueDate'] ?? now()->startOfYear()->toDateString(),
                    'review_date' => $proc['reviewDate'] ?? now()->addYear()->toDateString(),
                    'owner_role' => $proc['ownerRole'] ?? 'ممثل الإدارة',
                    'status' => $proc['status'] ?? 'active',
                    'purpose' => $proc['purpose'] ?? '',
                    'scope' => $proc['scope'] ?? '',
                    'steps' => $proc['steps'] ?? [],
                    'controls' => $proc['controls'] ?? [],
                    'linked_forms' => $proc['linkedForms'] ?? [],
                    'kpis' => $proc['kpis'] ?? [],
                ]
            );
        }

        // 4. Work Instructions (12 field & technical work instructions)
        foreach ($catalog['work_instructions'] ?? [] as $wi) {
            IsoWorkInstruction::updateOrCreate(
                ['code' => $wi['code']],
                [
                    'title' => $wi['title'],
                    'linked_procedure' => $wi['linkedProcedure'] ?? null,
                    'department' => $wi['department'] ?? null,
                    'standards' => $wi['standards'] ?? [],
                    'safety_notes' => $wi['safetyNotes'] ?? null,
                    'steps' => $wi['steps'] ?? [],
                ]
            );
        }

        // 5. Digital Forms Catalog (94 forms with dynamic schemas)
        foreach ($catalog['forms'] ?? [] as $frm) {
            IsoFormTemplate::updateOrCreate(
                ['code' => $frm['code']],
                [
                    'title' => $frm['title'],
                    'department' => $frm['department'] ?? 'الجودة ونظام الإدارة',
                    'linked_procedure' => $frm['linkedProcedure'] ?? null,
                    'retention_period' => $frm['retentionPeriod'] ?? '5 سنوات',
                    'standards' => $frm['standards'] ?? [],
                    'description' => $frm['description'] ?? '',
                    'fields' => $frm['fields'] ?? [],
                    'is_active' => true,
                ]
            );
        }

        // 6. Full Operational & HR Catalog (Job Descriptions, Alert Rules, Audits, CAPAs, Calibrations, Legal, Risks)
        $opsPath = database_path('seeders/data/iso_ops_catalog.json');
        $ops = file_exists($opsPath)
            ? json_decode((string) file_get_contents($opsPath), true)
            : [];

        foreach ($ops['job_descriptions'] ?? [] as $jd) {
            IsoJobDescription::updateOrCreate(
                ['code' => $jd['code']],
                [
                    'title' => $jd['title'],
                    'department' => $jd['department'] ?? 'عام',
                    'reports_to' => $jd['reportsTo'] ?? null,
                    'education' => $jd['education'] ?? null,
                    'experience' => $jd['experience'] ?? null,
                    'responsibilities' => $jd['responsibilities'] ?? [],
                    'competencies' => $jd['competencies'] ?? [],
                    'linked_procedures' => $jd['linkedProcedures'] ?? [],
                ]
            );
        }

        foreach ($ops['alert_rules'] ?? [] as $rule) {
            IsoAlertRule::updateOrCreate(
                ['rule_code' => $rule['id']],
                [
                    'title' => $rule['title'],
                    'module' => $rule['module'] ?? 'audit',
                    'frequency_label' => $rule['frequencyLabel'] ?? null,
                    'lead_days' => (int) ($rule['leadDays'] ?? 14),
                    'enabled' => (bool) ($rule['enabled'] ?? true),
                    'severity' => $rule['severity'] ?? 'warning',
                    'procedure_ref' => $rule['procedureRef'] ?? null,
                ]
            );
        }

        foreach ($ops['audits'] ?? [] as $aud) {
            IsoAudit::updateOrCreate(
                ['audit_number' => $aud['code']],
                [
                    'title' => $aud['title'],
                    'standard_code' => $aud['standards'][0] ?? 'ISO9001',
                    'audit_type' => $aud['auditType'] ?? 'internal',
                    'audit_date' => $aud['scheduledDate'] ?? now()->toDateString(),
                    'status' => in_array($aud['status'] ?? '', ['planned', 'in_progress', 'completed', 'report_pending']) ? $aud['status'] : 'planned',
                    'findings_summary' => sprintf(
                        'الإدارة: %s | رئيس الفريق: %s | كبرى: %d | صغرى: %d | ملاحظات: %d',
                        $aud['department'] ?? '-',
                        $aud['leadAuditor'] ?? '-',
                        (int) ($aud['findingsMajor'] ?? 0),
                        (int) ($aud['findingsMinor'] ?? 0),
                        (int) ($aud['observations'] ?? 0)
                    ),
                ]
            );
        }

        foreach ($ops['capas'] ?? [] as $capa) {
            IsoCapa::updateOrCreate(
                ['capa_number' => $capa['code']],
                [
                    'title' => Str::limit($capa['description'] ?? $capa['code'], 180),
                    'source' => $capa['sourceType'] ?? 'audit',
                    'severity' => $capa['severity'] ?? 'minor',
                    'standard_code' => $capa['standards'][0] ?? 'ISO9001',
                    'clause' => $capa['sourceRef'] ?? null,
                    'due_date' => $capa['dueDate'] ?? null,
                    'status' => $capa['status'] ?? 'open',
                    'root_cause' => $capa['rootCause'] ?? null,
                    'corrective_action' => $capa['correctiveAction'] ?? null,
                ]
            );
        }

        foreach ($ops['calibrations'] ?? [] as $cal) {
            $nextDate = $cal['nextCalibrationDate'] ?? null;
            $status = 'valid';
            if ($nextDate) {
                $days = now()->diffInDays($nextDate, false);
                $status = $days < 0 ? 'overdue' : ($days <= 30 ? 'due_soon' : 'valid');
            }

            IsoCalibrationAsset::updateOrCreate(
                ['asset_code' => $cal['assetCode']],
                [
                    'name' => $cal['name'],
                    'serial_number' => $cal['serialNumber'] ?? null,
                    'calibration_lab' => $cal['provider'] ?? null,
                    'last_calibration_date' => $cal['lastCalibrationDate'] ?? null,
                    'next_calibration_date' => $nextDate,
                    'status' => $status,
                    'notes' => trim(($cal['department'] ?? '').' — '.($cal['location'] ?? '')),
                ]
            );
        }

        foreach ($ops['legal'] ?? [] as $leg) {
            IsoLegalRequirement::updateOrCreate(
                ['code' => $leg['code']],
                [
                    'title' => $leg['title'],
                    'authority' => $leg['authority'] ?? null,
                    'standard_code' => $leg['standards'][0] ?? 'ISO9001',
                    'issue_date' => $leg['lastReviewedDate'] ?? null,
                    'expiry_date' => $leg['nextReviewDate'] ?? null,
                    'status' => $leg['complianceStatus'] ?? 'compliant',
                    'notes' => $leg['notes'] ?? null,
                ]
            );
        }

        foreach ($ops['risks'] ?? [] as $rsk) {
            $likelihood = (int) ($rsk['likelihood'] ?? 2);
            $severity = (int) ($rsk['severity'] ?? 2);

            IsoRisk::updateOrCreate(
                ['risk_code' => $rsk['code']],
                [
                    'title' => $rsk['title'],
                    'category' => $rsk['category'] ?? 'operational',
                    'standard_code' => $rsk['standards'][0] ?? 'ISO9001',
                    'likelihood' => $likelihood,
                    'severity' => $severity,
                    'risk_score' => $likelihood * $severity,
                    'mitigation_plan' => trim(($rsk['existingControls'] ?? '')."\n".($rsk['actionPlan'] ?? '')),
                    'status' => 'active',
                    'review_date' => $rsk['reviewDate'] ?? now()->addMonths(6)->toDateString(),
                ]
            );
        }
    }
}
