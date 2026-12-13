<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use App\Models\Customer;
use App\Models\InspectionTask;
use App\Models\IsoAlertRule;
use App\Models\IsoAudit;
use App\Models\IsoCalibrationAsset;
use App\Models\IsoCapa;
use App\Models\IsoFormSubmission;
use App\Models\IsoFormTemplate;
use App\Models\IsoJobDescription;
use App\Models\IsoLegalRequirement;
use App\Models\IsoPolicy;
use App\Models\IsoProcedure;
use App\Models\IsoRisk;
use App\Models\IsoStandard;
use App\Models\IsoWorkInstruction;
use App\Models\TrainingCertificate;
use App\Models\User;
use App\Services\IsoAlertService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class IsoController extends Controller
{
    public function index(): View
    {
        $standards = IsoStandard::orderBy('id')->get();
        $alerts = IsoAlertService::getAlerts();

        $stats = [
            'standards_active' => $standards->where('is_active', true)->count(),
            'procedures_count' => IsoProcedure::count(),
            'policies_count' => IsoPolicy::count(),
            'templates_count' => IsoFormTemplate::where('is_active', true)->count(),
            'submissions_count' => IsoFormSubmission::count(),
            'audits_count' => IsoAudit::count(),
            'open_capas' => IsoCapa::whereIn('status', ['open', 'in_progress'])->count(),
            'active_risks' => IsoRisk::where('status', 'active')->count(),
            'calibration_due' => IsoCalibrationAsset::whereNotNull('next_calibration_date')
                ->where('next_calibration_date', '<=', now()->addDays(30))
                ->count(),
        ];

        $recentSubmissions = IsoFormSubmission::with(['template', 'customer', 'submitter'])
            ->latest('id')
            ->take(5)
            ->get();

        $openCapas = IsoCapa::with(['customer', 'assignee'])
            ->whereIn('status', ['open', 'in_progress'])
            ->latest('id')
            ->take(5)
            ->get();

        return view('iso.index', compact('standards', 'alerts', 'stats', 'recentSubmissions', 'openCapas'));
    }

    public function standards(): View
    {
        $standards = IsoStandard::orderBy('id')->get();

        return view('iso.standards', compact('standards'));
    }

    public function storeStandard(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:50', 'unique:iso_standards,code'],
            'name_ar' => ['required', 'string', 'max:255'],
            'name_en' => ['required', 'string', 'max:255'],
            'version' => ['nullable', 'string', 'max:60'],
            'scope' => ['nullable', 'string', 'max:1000'],
        ]);

        IsoStandard::create([
            'code' => strtoupper(trim($validated['code'])),
            'name_ar' => $validated['name_ar'],
            'name_en' => $validated['name_en'],
            'version' => $validated['version'] ?: '2026',
            'scope' => $validated['scope'] ?? '',
            'accent_hex' => '#0E4DA4',
            'is_core' => false,
            'is_active' => true,
            'clauses' => [
                ['clause' => '4', 'title_ar' => 'سياق المنظمة والأطراف المعنية'],
                ['clause' => '5', 'title_ar' => 'القيادة والالتزام'],
                ['clause' => '6', 'title_ar' => 'التخطيط للمخاطر والأهداف'],
                ['clause' => '7', 'title_ar' => 'الدعم والموارد والكفاءة'],
                ['clause' => '8', 'title_ar' => 'التشغيل وضبط العمليات'],
                ['clause' => '9', 'title_ar' => 'تقييم الأداء والتدقيق الداخلي'],
                ['clause' => '10', 'title_ar' => 'التحسين المستمر وCAPA'],
            ],
        ]);

        return redirect()->route('iso.standards')->with('success', __('تمت إضافة المواصفة القياسية بنجاح.'));
    }

    public function toggleStandard(IsoStandard $standard): RedirectResponse
    {
        $standard->update(['is_active' => ! $standard->is_active]);

        return redirect()->route('iso.standards')->with('success', __('تم تحديث حالة المواصفة.'));
    }

    public function procedures(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $package = trim((string) $request->query('package', ''));
        $standard = trim((string) $request->query('standard', ''));

        $query = IsoProcedure::with('ownerUser')->orderBy('code');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                    ->orWhere('title', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%");
            });
        }

        if ($package !== '') {
            $query->where('package_type', $package);
        }

        if ($standard !== '') {
            $query->whereJsonContains('standards', $standard);
        }

        $procedures = $query->get();
        $policies = IsoPolicy::orderBy('code')->get();
        $workInstructions = IsoWorkInstruction::orderBy('code')->get();
        $standards = IsoStandard::where('is_active', true)->get();
        $users = User::where('is_active', true)->orderBy('name')->get(['id', 'name']);

        return view('iso.procedures', compact('procedures', 'policies', 'workInstructions', 'standards', 'users', 'search', 'package', 'standard'));
    }

    public function storeProcedure(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:40', 'unique:iso_procedures,code'],
            'title' => ['required', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:100'],
            'version' => ['nullable', 'string', 'max:20'],
            'review_date' => ['nullable', 'date'],
            'owner_user_id' => ['nullable', 'exists:users,id'],
            'purpose' => ['nullable', 'string'],
            'scope' => ['nullable', 'string'],
            'steps_text' => ['nullable', 'string'],
            'standards' => ['nullable', 'array'],
        ]);

        $steps = array_values(array_filter(array_map('trim', explode("\n", (string) ($validated['steps_text'] ?? '')))));

        IsoProcedure::create([
            'code' => strtoupper(trim($validated['code'])),
            'title' => $validated['title'],
            'package_type' => 'specialized',
            'category' => $validated['category'] ?: 'إجراء تشغيلي',
            'standards' => $validated['standards'] ?? ['ISO9001'],
            'version' => $validated['version'] ?: '01',
            'issue_date' => now()->toDateString(),
            'review_date' => $validated['review_date'] ?: now()->addYear()->toDateString(),
            'owner_user_id' => $validated['owner_user_id'] ?? null,
            'owner_role' => $validated['owner_user_id'] ? User::find($validated['owner_user_id'])?->name : 'ممثل الإدارة',
            'status' => 'active',
            'purpose' => $validated['purpose'] ?? '',
            'scope' => $validated['scope'] ?? '',
            'steps' => $steps,
        ]);

        return redirect()->route('iso.procedures')->with('success', __('تم حفظ الإجراء المعتمد بنجاح.'));
    }

    public function updateProcedure(Request $request, IsoProcedure $procedure): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:100'],
            'version' => ['nullable', 'string', 'max:30'],
            'status' => ['nullable', 'in:active,draft,archived'],
            'owner_role' => ['nullable', 'string', 'max:120'],
            'owner_user_id' => ['nullable', 'exists:users,id'],
            'review_date' => ['nullable', 'date'],
            'purpose' => ['nullable', 'string'],
            'scope' => ['nullable', 'string'],
            'steps_text' => ['nullable', 'string'],
            'controls_text' => ['nullable', 'string'],
            'kpis_text' => ['nullable', 'string'],
        ]);

        $parseLines = static fn (?string $text): array => array_values(
            array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string) $text) ?: []))
        );

        $ownerRole = $validated['owner_role'] ?? $procedure->owner_role;
        if (! empty($validated['owner_user_id']) && empty($validated['owner_role'])) {
            $ownerRole = User::find($validated['owner_user_id'])?->name ?? $ownerRole;
        }

        $procedure->update([
            'title' => $validated['title'],
            'category' => ($validated['category'] ?? null) ?: $procedure->category,
            'version' => ($validated['version'] ?? null) ?: $procedure->version,
            'status' => ($validated['status'] ?? null) ?: $procedure->status,
            'owner_user_id' => $validated['owner_user_id'] ?? $procedure->owner_user_id,
            'owner_role' => $ownerRole,
            'review_date' => ($validated['review_date'] ?? null) ?: $procedure->review_date,
            'purpose' => $validated['purpose'] ?? '',
            'scope' => $validated['scope'] ?? '',
            'steps' => $parseLines($validated['steps_text'] ?? ''),
            'controls' => $parseLines($validated['controls_text'] ?? ''),
            'kpis' => $parseLines($validated['kpis_text'] ?? ''),
        ]);

        return redirect()->route('iso.procedures')->with('success', __('تم تحديث نص وبيانات الإجراء (:code) بنجاح.', ['code' => $procedure->code]));
    }

    public function procedurePdf(IsoProcedure $procedure): Response
    {
        $procedure->load('ownerUser');
        $pdf = Pdf::loadView('iso.pdf.procedure', compact('procedure'))
            ->setPaper('a4', 'portrait')
            ->setOption('defaultFont', 'DejaVu Sans')
            ->setOption('isFontSubsettingEnabled', true)
            ->setOption('dpi', 96);

        return response($pdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="'.Str::slug($procedure->code).'.pdf"',
        ]);
    }

    public function forms(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $department = trim((string) $request->query('department', ''));

        $tplQuery = IsoFormTemplate::where('is_active', true)->orderBy('code');
        if ($search !== '') {
            $tplQuery->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                    ->orWhere('title', 'like', "%{$search}%")
                    ->orWhere('linked_procedure', 'like', "%{$search}%");
            });
        }
        if ($department !== '') {
            $tplQuery->where('department', $department);
        }

        $templates = $tplQuery->get();
        $departments = IsoFormTemplate::where('is_active', true)
            ->whereNotNull('department')
            ->distinct()
            ->orderBy('department')
            ->pluck('department');

        $submissions = IsoFormSubmission::with(['template', 'customer', 'certificate', 'inspectionTask', 'submitter'])
            ->latest('id')
            ->paginate(20)
            ->withQueryString();

        $customers = Customer::orderBy('name')->get(['id', 'name']);
        $tasks = InspectionTask::latest('id')->take(40)->get(['id', 'task_number', 'title_ar']);
        $certificates = Certificate::latest('id')->take(40)->get(['id', 'certificate_number']);

        return view('iso.forms', compact('templates', 'departments', 'submissions', 'customers', 'tasks', 'certificates', 'search', 'department'));
    }

    public function storeFormTemplate(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:40', 'unique:iso_form_templates,code'],
            'title' => ['required', 'string', 'max:255'],
            'department' => ['nullable', 'string', 'max:120'],
            'linked_procedure' => ['nullable', 'string', 'max:40'],
            'retention_period' => ['nullable', 'string', 'max:60'],
            'description' => ['nullable', 'string'],
            'fields' => ['required', 'array', 'min:1'],
            'fields.*.label' => ['required', 'string', 'max:255'],
            'fields.*.type' => ['required', 'in:text,textarea,select,date,number,checkbox-group,risk-matrix'],
        ]);

        $fields = [];
        foreach ($validated['fields'] as $idx => $f) {
            $fields[] = [
                'key' => 'field_'.($idx + 1),
                'label' => $f['label'],
                'type' => $f['type'],
                'required' => true,
                'options' => $f['type'] === 'select' || $f['type'] === 'checkbox-group'
                    ? ['مطابق', 'غير مطابق', 'لا ينطبق']
                    : null,
            ];
        }

        IsoFormTemplate::create([
            'code' => strtoupper(trim($validated['code'])),
            'title' => $validated['title'],
            'department' => ($validated['department'] ?? null) ?: 'الجودة ونظام الإدارة',
            'linked_procedure' => $validated['linked_procedure'] ?? null,
            'retention_period' => ($validated['retention_period'] ?? null) ?: '5 سنوات',
            'standards' => ['ISO9001'],
            'description' => $validated['description'] ?? '',
            'fields' => $fields,
            'is_active' => true,
        ]);

        return redirect()->route('iso.forms')->with('success', __('تم تصميم وحفظ النموذج الرقمي الجديد بنجاح.'));
    }

    public function submitForm(Request $request, IsoFormTemplate $template): RedirectResponse
    {
        $validated = $request->validate([
            'customer_id' => ['nullable', 'exists:customers,id'],
            'inspection_task_id' => ['nullable', 'exists:inspection_tasks,id'],
            'certificate_id' => ['nullable', 'exists:certificates,id'],
            'submission_date' => ['required', 'date'],
            'data' => ['required', 'array'],
            'signature_data' => ['nullable', 'string'],
            'notes' => ['nullable', 'string'],
        ]);

        DB::transaction(function () use ($template, $validated) {
            $nextNo = sprintf('%s-%s-%04d', $template->code, now()->format('Ym'), IsoFormSubmission::count() + 1);

            IsoFormSubmission::create([
                'submission_number' => $nextNo,
                'template_id' => $template->id,
                'customer_id' => $validated['customer_id'] ?? null,
                'inspection_task_id' => $validated['inspection_task_id'] ?? null,
                'certificate_id' => $validated['certificate_id'] ?? null,
                'submitted_by' => Auth::id(),
                'submission_date' => $validated['submission_date'],
                'status' => 'approved',
                'data' => $validated['data'],
                'signature_data' => $validated['signature_data'] ?? null,
                'notes' => $validated['notes'] ?? null,
            ]);
        });

        return redirect()->route('iso.forms')->with('success', __('تم حفظ السجل الرقمي وربطه بالنظام بنجاح.'));
    }

    public function submissionPdf(IsoFormSubmission $submission): Response
    {
        $submission->load(['template', 'customer', 'certificate', 'inspectionTask', 'submitter']);
        $pdf = Pdf::loadView('iso.pdf.submission', compact('submission'))
            ->setPaper('a4', 'portrait')
            ->setOption('defaultFont', 'DejaVu Sans')
            ->setOption('isFontSubsettingEnabled', true)
            ->setOption('dpi', 96);

        return response($pdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="'.Str::slug($submission->submission_number).'.pdf"',
        ]);
    }

    public function audits(): View
    {
        $audits = IsoAudit::with(['leadAuditor', 'customer'])->latest('audit_date')->get();
        $capas = IsoCapa::with(['customer', 'certificate', 'inspectionTask', 'assignee', 'audit'])
            ->latest('id')
            ->get();

        $standards = IsoStandard::where('is_active', true)->get();
        $customers = Customer::orderBy('name')->get(['id', 'name']);
        $certificates = Certificate::latest('id')->take(40)->get(['id', 'certificate_number']);
        $tasks = InspectionTask::latest('id')->take(40)->get(['id', 'task_number', 'title_ar']);
        $users = User::where('is_active', true)->orderBy('name')->get(['id', 'name']);

        return view('iso.audits', compact('audits', 'capas', 'standards', 'customers', 'certificates', 'tasks', 'users'));
    }

    public function storeAudit(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'standard_code' => ['nullable', 'string', 'max:50'],
            'audit_type' => ['required', 'in:internal,external,supplier,customer'],
            'audit_date' => ['required', 'date'],
            'lead_auditor_id' => ['nullable', 'exists:users,id'],
            'customer_id' => ['nullable', 'exists:customers,id'],
            'score' => ['nullable', 'integer', 'min:0', 'max:100'],
            'findings_summary' => ['nullable', 'string'],
        ]);

        IsoAudit::create([
            'audit_number' => 'AUD-'.now()->format('Ym').'-'.str_pad((string) (IsoAudit::count() + 1), 3, '0', STR_PAD_LEFT),
            'title' => $validated['title'],
            'standard_code' => $validated['standard_code'] ?? 'ISO9001',
            'audit_type' => $validated['audit_type'],
            'audit_date' => $validated['audit_date'],
            'lead_auditor_id' => $validated['lead_auditor_id'] ?? Auth::id(),
            'customer_id' => $validated['customer_id'] ?? null,
            'status' => $validated['score'] !== null ? 'completed' : 'planned',
            'score' => $validated['score'] ?? null,
            'findings_summary' => $validated['findings_summary'] ?? null,
        ]);

        return redirect()->route('iso.audits')->with('success', __('تم تسجيل خطة/تقرير التدقيق بنجاح.'));
    }

    public function storeCapa(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'source' => ['required', 'in:audit,customer_complaint,inspection,incident'],
            'severity' => ['required', 'in:minor,major,observation,critical'],
            'standard_code' => ['nullable', 'string', 'max:50'],
            'clause' => ['nullable', 'string', 'max:40'],
            'audit_id' => ['nullable', 'exists:iso_audits,id'],
            'customer_id' => ['nullable', 'exists:customers,id'],
            'certificate_id' => ['nullable', 'exists:certificates,id'],
            'inspection_task_id' => ['nullable', 'exists:inspection_tasks,id'],
            'assigned_to' => ['nullable', 'exists:users,id'],
            'due_date' => ['nullable', 'date'],
            'root_cause' => ['nullable', 'string'],
            'corrective_action' => ['nullable', 'string'],
            'preventive_action' => ['nullable', 'string'],
        ]);

        IsoCapa::create(array_merge($validated, [
            'capa_number' => 'CAPA-'.now()->format('Ym').'-'.str_pad((string) (IsoCapa::count() + 1), 3, '0', STR_PAD_LEFT),
            'status' => 'open',
        ]));

        return redirect()->route('iso.audits')->with('success', __('تم فتح سجل عدم المطابقة والإجراء التصحيحي (CAPA) بنجاح.'));
    }

    public function updateCapaStatus(Request $request, IsoCapa $capa): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:open,in_progress,verified,closed'],
        ]);

        $capa->status = $validated['status'];
        $capa->closed_at = $validated['status'] === 'closed' ? now() : null;
        $capa->save();

        return redirect()->route('iso.audits')->with('success', __('تم تحديث حالة الـ CAPA بنجاح.'));
    }

    public function risks(): View
    {
        $risks = IsoRisk::with('owner')->latest('risk_score')->get();
        $legalItems = IsoLegalRequirement::orderBy('expiry_date')->get();
        $calibrations = IsoCalibrationAsset::with('assignee')->orderBy('next_calibration_date')->get();
        $standards = IsoStandard::where('is_active', true)->get();
        $users = User::where('is_active', true)->orderBy('name')->get(['id', 'name']);

        return view('iso.risks', compact('risks', 'legalItems', 'calibrations', 'standards', 'users'));
    }

    public function storeRisk(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:100'],
            'standard_code' => ['nullable', 'string', 'max:50'],
            'likelihood' => ['required', 'integer', 'min:1', 'max:5'],
            'severity' => ['required', 'integer', 'min:1', 'max:5'],
            'mitigation_plan' => ['nullable', 'string'],
            'owner_user_id' => ['nullable', 'exists:users,id'],
            'review_date' => ['nullable', 'date'],
        ]);

        $score = (int) $validated['likelihood'] * (int) $validated['severity'];

        IsoRisk::create(array_merge($validated, [
            'risk_code' => 'RSK-'.str_pad((string) (IsoRisk::count() + 1), 3, '0', STR_PAD_LEFT),
            'risk_score' => $score,
            'status' => 'active',
        ]));

        return redirect()->route('iso.risks')->with('success', __('تمت إضافة الخطر إلى سجل المخاطر بنجاح.'));
    }

    public function storeLegal(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:40', 'unique:iso_legal_requirements,code'],
            'title' => ['required', 'string', 'max:255'],
            'authority' => ['nullable', 'string', 'max:255'],
            'standard_code' => ['nullable', 'string', 'max:50'],
            'issue_date' => ['nullable', 'date'],
            'expiry_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string'],
        ]);

        $status = 'compliant';
        if (! empty($validated['expiry_date'])) {
            $exp = now()->parse($validated['expiry_date']);
            if ($exp->lt(now()->startOfDay())) {
                $status = 'expired';
            } elseif ($exp->lte(now()->addDays(30))) {
                $status = 'expiring_soon';
            }
        }

        IsoLegalRequirement::create(array_merge($validated, ['status' => $status]));

        return redirect()->route('iso.risks')->with('success', __('تم حفظ المتطلب القانوني/الاعتماد بنجاح.'));
    }

    public function storeCalibration(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'asset_code' => ['required', 'string', 'max:40', 'unique:iso_calibration_assets,asset_code'],
            'name' => ['required', 'string', 'max:255'],
            'serial_number' => ['nullable', 'string', 'max:100'],
            'manufacturer' => ['nullable', 'string', 'max:120'],
            'calibration_lab' => ['nullable', 'string', 'max:255'],
            'certificate_number' => ['nullable', 'string', 'max:100'],
            'last_calibration_date' => ['nullable', 'date'],
            'next_calibration_date' => ['required', 'date'],
            'assigned_to' => ['nullable', 'exists:users,id'],
            'notes' => ['nullable', 'string'],
        ]);

        $nextDate = now()->parse($validated['next_calibration_date']);
        $status = $nextDate->lt(now()->startOfDay())
            ? 'expired'
            : ($nextDate->lte(now()->addDays(30)) ? 'due_soon' : 'valid');

        IsoCalibrationAsset::create(array_merge($validated, ['status' => $status]));

        return redirect()->route('iso.risks')->with('success', __('تم تسجيل جهاز الفحص ومعايرته بنجاح.'));
    }

    public function employees(): View
    {
        $employees = User::where('is_active', true)
            ->where('role', '!=', 'customer')
            ->orderBy('name')
            ->get()
            ->map(function (User $user) {
                $trainingCerts = TrainingCertificate::where('instructor_id', $user->id)
                    ->orWhere('trainee_name', 'like', '%'.$user->name.'%')
                    ->latest('issue_date')
                    ->take(5)
                    ->get();

                $ownedProcedures = IsoProcedure::where('owner_user_id', $user->id)->get(['id', 'code', 'title']);
                $openCapas = IsoCapa::where('assigned_to', $user->id)->whereIn('status', ['open', 'in_progress'])->count();
                $assets = IsoCalibrationAsset::where('assigned_to', $user->id)->get(['id', 'asset_code', 'name', 'status']);

                return [
                    'user' => $user,
                    'training_certs' => $trainingCerts,
                    'procedures' => $ownedProcedures,
                    'open_capas' => $openCapas,
                    'assets' => $assets,
                ];
            });

        $jobDescriptions = IsoJobDescription::orderBy('code')->get();

        return view('iso.employees', compact('employees', 'jobDescriptions'));
    }

    public function alerts(): View
    {
        $rules = IsoAlertRule::orderBy('module')->orderBy('rule_code')->get();
        $alerts = IsoAlertService::getAlerts();

        return view('iso.alerts', compact('rules', 'alerts'));
    }

    public function toggleAlertRule(IsoAlertRule $rule): RedirectResponse
    {
        $rule->update(['enabled' => ! $rule->enabled]);

        return redirect()->route('iso.alerts')->with('success', __('تم تحديث حالة قاعدة التنبيه بنجاح.'));
    }

    public function storeAlertRule(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'rule_code' => ['required', 'string', 'max:60', 'unique:iso_alert_rules,rule_code'],
            'title' => ['required', 'string', 'max:255'],
            'module' => ['required', 'string', 'max:60'],
            'frequency_label' => ['nullable', 'string', 'max:120'],
            'lead_days' => ['required', 'integer', 'min:1', 'max:365'],
            'severity' => ['required', 'in:info,warning,critical'],
            'procedure_ref' => ['nullable', 'string', 'max:40'],
        ]);

        IsoAlertRule::create(array_merge($validated, ['enabled' => true]));

        return redirect()->route('iso.alerts')->with('success', __('تم إضافة قاعدة التنبيه الجديدة بنجاح.'));
    }
}
