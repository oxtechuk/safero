<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use App\Models\CertificateTemplate;
use App\Models\Customer;
use App\Models\InspectionTask;
use App\Models\User;
use App\Services\CertificateImportService;
use App\Services\GoogleSheetsSyncService;
use App\Services\ImageOptimizationService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\View\View;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class CertificateController extends Controller
{
    public function index(Request $request): View
    {
        $query = Certificate::with('customer');

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('certificate_number', 'like', "%{$search}%")
                    ->orWhere('order_no', 'like', "%{$search}%")
                    ->orWhere('equipment_description', 'like', "%{$search}%")
                    ->orWhere('reference_standard', 'like', "%{$search}%")
                    ->orWhereHas('customer', function ($cq) use ($search) {
                        $cq->where('name', 'like', "%{$search}%");
                    });
            });
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        $certificates = $query->latest('id')->paginate(12)->withQueryString();

        return view('certificates.index', compact('certificates'));
    }

    public function create(Request $request): View
    {
        $customers = Customer::orderBy('name')->get();
        $selectedCustomerId = $request->input('customer_id');

        $type = $request->query('type', 'crane');
        if (! in_array($type, ['crane', 'accessory', 'general'])) {
            $type = 'crane';
        }

        $today = Carbon::today();
        $nextDue = Carbon::today()->addMonths(6)->subDay();

        $defaultCertNo = Certificate::generateNextNumber($today->toDateString());
        $defaultCraneChecklist = Certificate::defaultCraneChecklist();

        // Check if loading from Studio Template
        $activeTemplate = null;
        $templateHiddenFields = [];
        if ($templateId = $request->input('template_id')) {
            $activeTemplate = CertificateTemplate::find($templateId);
            if ($activeTemplate) {
                $type = $activeTemplate->equipment_type;
                $months = $activeTemplate->validity_months ?: 6;
                $nextDue = Carbon::today()->addMonths($months)->subDay();

                if (is_array($activeTemplate->hidden_fields)) {
                    $templateHiddenFields = $activeTemplate->hidden_fields;
                } else {
                    foreach (['swl', 'reference_standard', 'safety_factor', 'capacity', 'manufacturer', 'model', 'dimensions', 'length'] as $specField) {
                        if (blank($activeTemplate->{$specField})) {
                            $templateHiddenFields[] = $specField;
                        }
                    }
                }
            }
        }

        // Check if renewing from previous certificate
        $renewCertificate = null;
        if ($renewId = $request->input('renew_from')) {
            $renewCertificate = Certificate::with('customer')->find($renewId);
            if ($renewCertificate) {
                $type = $renewCertificate->equipment_type;
                $selectedCustomerId = $renewCertificate->customer_id;
                $nextDue = Carbon::today()->addMonths(6)->subDay();
            }
        }

        $templates = CertificateTemplate::active()->orderBy('name')->get();
        $inspectors = User::where('is_active', true)->orderBy('name')->get();

        return view('certificates.create', compact(
            'customers',
            'selectedCustomerId',
            'today',
            'nextDue',
            'defaultCertNo',
            'defaultCraneChecklist',
            'type',
            'templates',
            'activeTemplate',
            'templateHiddenFields',
            'renewCertificate',
            'inspectors'
        ));
    }

    public function expiring(Request $request): View
    {
        $today = Carbon::today();
        $query = Certificate::with('customer');

        // Filter by timeframe
        $timeframe = $request->input('timeframe', '30');
        if ($timeframe === 'expired') {
            $query->whereDate('next_examination_due_date', '<', $today);
        } elseif ($timeframe === '7') {
            $query->whereDate('next_examination_due_date', '>=', $today)
                ->whereDate('next_examination_due_date', '<=', $today->copy()->addDays(7));
        } elseif ($timeframe === '15') {
            $query->whereDate('next_examination_due_date', '>=', $today)
                ->whereDate('next_examination_due_date', '<=', $today->copy()->addDays(15));
        } elseif ($timeframe === '30') {
            $query->whereDate('next_examination_due_date', '>=', $today)
                ->whereDate('next_examination_due_date', '<=', $today->copy()->addDays(30));
        } elseif ($timeframe === '60') {
            $query->whereDate('next_examination_due_date', '>=', $today)
                ->whereDate('next_examination_due_date', '<=', $today->copy()->addDays(60));
        } elseif ($timeframe === 'all_expiring') {
            $query->whereDate('next_examination_due_date', '<=', $today->copy()->addDays(60));
        }

        if ($customerId = $request->input('customer_id')) {
            $query->where('customer_id', $customerId);
        }

        if ($type = $request->input('type')) {
            $query->where('equipment_type', $type);
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('certificate_number', 'like', "%{$search}%")
                    ->orWhere('equipment_description', 'like', "%{$search}%")
                    ->orWhere('order_no', 'like', "%{$search}%")
                    ->orWhereHas('customer', function ($cq) use ($search) {
                        $cq->where('name', 'like', "%{$search}%");
                    });
            });
        }

        $certificates = $query->orderBy('next_examination_due_date', 'asc')
            ->paginate(15)
            ->withQueryString();

        $customers = Customer::orderBy('name')->get();

        $stats = [
            'expired' => Certificate::whereDate('next_examination_due_date', '<', $today)->count(),
            'due_7' => Certificate::whereDate('next_examination_due_date', '>=', $today)
                ->whereDate('next_examination_due_date', '<=', $today->copy()->addDays(7))->count(),
            'due_30' => Certificate::whereDate('next_examination_due_date', '>=', $today)
                ->whereDate('next_examination_due_date', '<=', $today->copy()->addDays(30))->count(),
            'total_active' => Certificate::where('status', 'issued')->count(),
        ];

        return view('certificates.expiring', compact('certificates', 'customers', 'stats', 'timeframe', 'today'));
    }

    public function store(Request $request): RedirectResponse
    {
        if ($request->input('equipment_type') === 'crane' || ! $request->filled('quantity')) {
            $request->merge(['quantity' => $request->input('quantity', 1) ?: 1]);
        }

        $hiddenFieldsInput = $request->input('hidden_fields', []);
        if (is_array($hiddenFieldsInput)) {
            if (in_array('swl', $hiddenFieldsInput, true) && ! $request->filled('swl')) {
                $request->merge(['swl' => '—']);
            }
            if (in_array('reference_standard', $hiddenFieldsInput, true) && ! $request->filled('reference_standard')) {
                $request->merge(['reference_standard' => '—']);
            }
        }

        $validated = $request->validate([
            'template_id' => ['nullable', 'exists:certificate_templates,id'],
            'certificate_number' => ['required', 'string', 'max:50', 'unique:certificates,certificate_number'],
            'order_no' => ['nullable', 'string', 'max:50'],
            'customer_id' => ['required', 'exists:customers,id'],
            'examination_address' => ['required', 'string', 'max:255'],
            'thorough_examination_date' => ['required', 'date'],
            'next_examination_due_date' => ['required', 'date', 'after_or_equal:thorough_examination_date'],
            'reference_standard' => ['required', 'string', 'max:100'],
            'equipment_type' => ['nullable', 'string', 'max:50'],
            'equipment_description' => ['required', 'string', 'max:500'],
            'equipment_id_range' => ['nullable', 'string', 'max:100'],
            'date_of_manufacture' => ['nullable', 'string', 'max:50'],
            'dimensions' => ['nullable', 'string', 'max:255'],
            'swl' => ['required', 'string', 'max:100'],
            'quantity' => ['nullable', 'integer', 'min:1'],
            'manufacturer' => ['nullable', 'string', 'max:255'],
            'model' => ['nullable', 'string', 'max:255'],
            'capacity' => ['nullable', 'string', 'max:255'],
            'chassis_no' => ['nullable', 'string', 'max:255'],
            'main_wire' => ['nullable', 'string', 'max:255'],
            'hook_block' => ['nullable', 'string', 'max:255'],
            'load_test_cert_no' => ['nullable', 'string', 'max:255'],
            'date_of_load_test' => ['nullable', 'date'],
            'last_examination_date' => ['nullable', 'date'],
            'test_point' => ['nullable', 'string', 'max:255'],
            'safety_factor' => ['nullable', 'string', 'max:100'],
            'length' => ['nullable', 'string', 'max:100'],
            'checklist_items' => ['nullable', 'array'],
            'custom_specifications' => ['nullable', 'array'],
            'custom_specifications.*.name' => ['nullable', 'string', 'max:255'],
            'custom_specifications.*.type' => ['nullable', 'string', 'max:50'],
            'custom_specifications.*.value' => ['nullable', 'string', 'max:1000'],
            'hidden_fields' => ['nullable', 'array'],
            'hidden_fields.*' => ['string', 'max:100'],
            'is_first_examination_after_installation' => ['boolean'],
            'was_examination_within_6_months' => ['boolean'],
            'has_equipment_installed_correctly' => ['boolean'],
            'was_examination_within_12_months' => ['boolean'],
            'in_accordance_with_scheme' => ['boolean'],
            'after_exceptional_circumstances' => ['boolean'],
            'defect_identification' => ['nullable', 'string'],
            'is_defect_danger_to_process' => ['boolean'],
            'repair_particulars' => ['nullable', 'string'],
            'tests_carried_out' => ['required', 'string'],
            'is_safe_to_operate' => ['boolean'],
            'include_checklist' => ['nullable', 'boolean'],
            'inspector_id' => ['nullable', 'exists:users,id'],
            'issuer_name' => ['required', 'string', 'max:255'],
            'authenticator_name' => ['required', 'string', 'max:255'],
            'status' => ['required', 'in:issued,draft,revoked'],
            'equipment_photos' => ['nullable', 'array', 'max:10'],
            'equipment_photos.*' => ['image', 'mimes:jpeg,png,jpg,webp', 'max:4096'],
            'print_photos_in_certificate' => ['nullable', 'boolean'],
            'print_photos_in_invoice' => ['nullable', 'boolean'],
        ]);

        $validated['uuid'] = (string) Str::uuid();
        $validated['created_by'] = Auth::id();
        $validated['quantity'] = (int) ($validated['quantity'] ?? 1);
        $validated['include_checklist'] = $request->boolean('include_checklist');
        $validated['print_photos_in_certificate'] = $request->boolean('print_photos_in_certificate', false);
        $validated['print_photos_in_invoice'] = $request->boolean('print_photos_in_invoice', false);
        $validated['equipment_photos'] = $this->handleEquipmentPhotosUpload($request);
        $validated['defect_identification'] = $validated['defect_identification'] ?? 'NONE';
        $validated['repair_particulars'] = $validated['repair_particulars'] ?? 'NONE';
        $validated['equipment_type'] = $validated['equipment_type'] ?? 'general';
        $validated['hidden_fields'] = array_values(array_filter($validated['hidden_fields'] ?? []));
        $validated['custom_specifications'] = array_values(array_filter(
            $validated['custom_specifications'] ?? [],
            fn ($item) => is_array($item) && ! blank($item['name'] ?? ($item['label'] ?? null))
        ));

        if ($validated['equipment_type'] === 'crane' && empty($validated['checklist_items'])) {
            $validated['checklist_items'] = Certificate::defaultCraneChecklist();
        }

        $certificate = Certificate::create($validated);

        if ($request->filled('template_id')) {
            CertificateTemplate::where('id', $request->input('template_id'))->increment('usage_count');
        }

        if ($request->filled('task_id')) {
            $task = InspectionTask::find($request->input('task_id'));
            if ($task) {
                $task->update([
                    'certificate_id' => $certificate->id,
                    'status' => 'completed',
                ]);
                GoogleSheetsSyncService::syncTask($task);
            }
        }

        return redirect()->route('certificates.show', $certificate)
            ->with('success', 'تم إنشاء شهادة الفحص بنجاح برقم: '.$certificate->certificate_number);
    }

    public function show(Certificate $certificate): View
    {
        $certificate->load('customer');
        $verifyUrl = $certificate->verification_url;

        $qrCodeSvg = base64_encode(QrCode::format('svg')->size(130)->margin(1)->generate($verifyUrl));

        return view('certificates.show', compact('certificate', 'qrCodeSvg', 'verifyUrl'));
    }

    /**
     * Printable Equipment Inspection Sticker Tag.
     */
    public function sticker(Certificate $certificate): View
    {
        $certificate->load(['customer', 'inspection']);
        $verifyUrl = $certificate->verification_url;
        $qrCodeSvg = base64_encode(QrCode::format('svg')->size(220)->margin(0)->generate($verifyUrl));

        $inspection = $certificate->inspection;

        return view('inspections.sticker', compact('certificate', 'inspection', 'qrCodeSvg', 'verifyUrl'));
    }

    /**
     * Batch Printable Stickers for Multiple Selected Certificates (Grouped 4 per A4 sheet 2x2).
     */
    public function batchStickers(Request $request): View|RedirectResponse
    {
        $rawIds = $request->input('ids', '');
        $ids = array_filter(array_map('intval', explode(',', (string) $rawIds)));

        if (empty($ids)) {
            return redirect()->route('certificates.index')
                ->with('error', 'يرجى تحديد شهادة واحدة على الأقل لطباعة الاستيكرات.');
        }

        $certificates = Certificate::with(['customer', 'inspection'])
            ->whereIn('id', $ids)
            ->get();

        if ($certificates->isEmpty()) {
            return redirect()->route('certificates.index')
                ->with('error', 'لم يتم العثور على الشهادات المحددة.');
        }

        // Prepare each certificate with its own dynamic data and QR Code
        $stickers = $certificates->map(function ($cert) {
            $verifyUrl = $cert->verification_url;
            $qrCodeSvg = base64_encode(QrCode::format('svg')->size(220)->margin(0)->generate($verifyUrl));

            $equipmentId = $cert->doc_number
                ?? ($cert->equipment_id_range
                ?? ($cert->chassis_no
                ?? ($cert->serial_no
                ?? ($cert->certificate_number ?? 'EQ-001'))));

            $equipmentType = filled($cert->equipment_description)
                ? $cert->equipment_description
                : (filled($cert->equipment_name)
                    ? $cert->equipment_name
                    : ($cert->equipment_type ?? 'Lifting Equipment'));

            $inspectionDate = $cert->thorough_examination_date
                ? Carbon::parse($cert->thorough_examination_date)->format('d/m/Y')
                : ($cert->examination_date ? Carbon::parse($cert->examination_date)->format('d/m/Y') : date('d/m/Y'));

            $nextDate = $cert->next_examination_due_date
                ? Carbon::parse($cert->next_examination_due_date)->format('d/m/Y')
                : date('d/m/Y', strtotime('+1 year'));

            $isSafe = $cert->is_safe_to_operate ?? true;
            $resultText = $isSafe ? 'PASS' : 'FAIL';
            $resultColor = $isSafe ? 'text-[#16A34A]' : 'text-[#DC2626]';

            return [
                'cert' => $cert,
                'equipmentId' => $equipmentId,
                'equipmentType' => $equipmentType,
                'inspectionDate' => $inspectionDate,
                'nextDate' => $nextDate,
                'isSafe' => $isSafe,
                'resultText' => $resultText,
                'resultColor' => $resultColor,
                'qrCodeSvg' => $qrCodeSvg,
                'verifyUrl' => $verifyUrl,
            ];
        });

        // Group into sheets of 4 stickers each (A4 2x2 layout)
        $sheets = $stickers->chunk(4);

        $phone = setting('sticker_phone', setting('company_phone', '01508367666'));
        $website = setting('sticker_website', setting('company_website', 'www.safero-eg.com'));
        $templateImg = setting('sticker_template_path', '/branding/sticker_template.png');

        return view('certificates.batch_stickers', compact('stickers', 'sheets', 'phone', 'website', 'templateImg'));
    }

    public function edit(Certificate $certificate): View
    {
        $customers = Customer::orderBy('name')->get();
        $craneChecklist = $certificate->checklist_items ?: Certificate::defaultCraneChecklist();
        $inspectors = User::where('is_active', true)->orderBy('name')->get();

        return view('certificates.edit', compact('certificate', 'customers', 'craneChecklist', 'inspectors'));
    }

    public function update(Request $request, Certificate $certificate): RedirectResponse
    {
        if ($request->input('equipment_type') === 'crane' || ! $request->filled('quantity')) {
            $request->merge(['quantity' => $request->input('quantity', $certificate->quantity ?: 1) ?: 1]);
        }

        $validated = $request->validate([
            'certificate_number' => ['required', 'string', 'max:50', 'unique:certificates,certificate_number,'.$certificate->id],
            'order_no' => ['nullable', 'string', 'max:50'],
            'customer_id' => ['required', 'exists:customers,id'],
            'examination_address' => ['required', 'string', 'max:255'],
            'thorough_examination_date' => ['required', 'date'],
            'next_examination_due_date' => ['required', 'date'],
            'reference_standard' => ['required', 'string', 'max:100'],
            'equipment_type' => ['nullable', 'string', 'max:50'],
            'equipment_description' => ['required', 'string', 'max:500'],
            'equipment_id_range' => ['nullable', 'string', 'max:100'],
            'date_of_manufacture' => ['nullable', 'string', 'max:50'],
            'dimensions' => ['nullable', 'string', 'max:255'],
            'swl' => ['required', 'string', 'max:100'],
            'quantity' => ['nullable', 'integer', 'min:1'],
            'manufacturer' => ['nullable', 'string', 'max:255'],
            'model' => ['nullable', 'string', 'max:255'],
            'capacity' => ['nullable', 'string', 'max:255'],
            'chassis_no' => ['nullable', 'string', 'max:255'],
            'main_wire' => ['nullable', 'string', 'max:255'],
            'hook_block' => ['nullable', 'string', 'max:255'],
            'load_test_cert_no' => ['nullable', 'string', 'max:255'],
            'date_of_load_test' => ['nullable', 'date'],
            'last_examination_date' => ['nullable', 'date'],
            'test_point' => ['nullable', 'string', 'max:255'],
            'safety_factor' => ['nullable', 'string', 'max:100'],
            'length' => ['nullable', 'string', 'max:100'],
            'checklist_items' => ['nullable', 'array'],
            'custom_specifications' => ['nullable', 'array'],
            'custom_specifications.*.name' => ['nullable', 'string', 'max:255'],
            'custom_specifications.*.type' => ['nullable', 'string', 'max:50'],
            'custom_specifications.*.value' => ['nullable', 'string', 'max:1000'],
            'hidden_fields' => ['nullable', 'array'],
            'hidden_fields.*' => ['string', 'max:100'],
            'is_first_examination_after_installation' => ['boolean'],
            'was_examination_within_6_months' => ['boolean'],
            'has_equipment_installed_correctly' => ['boolean'],
            'was_examination_within_12_months' => ['boolean'],
            'in_accordance_with_scheme' => ['boolean'],
            'after_exceptional_circumstances' => ['boolean'],
            'defect_identification' => ['nullable', 'string'],
            'is_defect_danger_to_process' => ['boolean'],
            'repair_particulars' => ['nullable', 'string'],
            'tests_carried_out' => ['required', 'string'],
            'is_safe_to_operate' => ['boolean'],
            'include_checklist' => ['nullable', 'boolean'],
            'inspector_id' => ['nullable', 'exists:users,id'],
            'issuer_name' => ['required', 'string', 'max:255'],
            'authenticator_name' => ['required', 'string', 'max:255'],
            'status' => ['required', 'in:issued,draft,revoked'],
            'equipment_photos' => ['nullable', 'array', 'max:10'],
            'equipment_photos.*' => ['image', 'mimes:jpeg,png,jpg,webp', 'max:4096'],
            'print_photos_in_certificate' => ['nullable', 'boolean'],
            'print_photos_in_invoice' => ['nullable', 'boolean'],
            'remove_photos' => ['nullable', 'array'],
        ]);

        $validated['include_checklist'] = $request->boolean('include_checklist');
        $validated['print_photos_in_certificate'] = $request->boolean('print_photos_in_certificate', false);
        $validated['print_photos_in_invoice'] = $request->boolean('print_photos_in_invoice', false);
        $validated['equipment_photos'] = $this->handleEquipmentPhotosUpload($request, $certificate->equipment_photos ?? []);

        if (($validated['equipment_type'] ?? $certificate->equipment_type) === 'crane' && empty($validated['checklist_items']) && empty($certificate->checklist_items)) {
            $validated['checklist_items'] = Certificate::defaultCraneChecklist();
        }

        $certificate->update($validated);

        return redirect()->route('certificates.show', $certificate)
            ->with('success', 'تم تحديث بيانات الشهادة بنجاح.');
    }

    public function destroy(Certificate $certificate): RedirectResponse
    {
        abort_unless(auth()->user()?->hasPermissionTo('certificates.delete'), 403, __('غير مصرح لك بحذف شهادات الفحص.'));

        $certificate->delete();

        return redirect()->route('certificates.index')
            ->with('success', 'تم حذف الشهادة بنجاح.');
    }

    public function pdf(Request $request, string|Certificate $certificate): Response|BinaryFileResponse
    {
        if (is_string($certificate)) {
            $raw = trim(urldecode($certificate));
            $variants = array_unique(array_filter([
                $raw,
                strtoupper($raw),
                str_replace('-', '/', $raw),
                str_replace('/', '-', $raw),
                str_starts_with(strtoupper($raw), 'SAF/') ? substr($raw, 4) : 'SAF/'.$raw,
                str_starts_with(strtoupper($raw), 'SAF-') ? substr($raw, 4) : 'SAF-'.$raw,
            ]));

            $found = is_numeric($raw)
                ? Certificate::where('id', (int) $raw)->orWhereIn('certificate_number', $variants)->first()
                : Certificate::whereIn('certificate_number', $variants)->orWhere('uuid', $raw)->first();

            if (! $found) {
                abort(404, 'Certificate not found.');
            }

            $certificate = $found;
        }

        $certificate->load(['customer', 'inspector']);
        $verifyUrl = $certificate->verification_url;
        $qrCodeSvg = base64_encode(QrCode::format('svg')->size(130)->margin(0)->generate($verifyUrl));

        $resolveDataUri = function (?string $settingKey, string $defaultRelPath): array {
            $path = null;
            $configured = $settingKey ? setting($settingKey) : null;
            if ($configured) {
                $candidate = public_path(ltrim($configured, '/\\'));
                if (file_exists($candidate)) {
                    $path = $candidate;
                }
            }
            if (! $path) {
                $candidate = public_path(ltrim($defaultRelPath, '/\\'));
                if (file_exists($candidate)) {
                    $path = $candidate;
                }
            }

            if ($path && file_exists($path)) {
                $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
                $mime = match ($ext) {
                    'svg' => 'image/svg+xml',
                    'png' => 'image/png',
                    'jpg', 'jpeg' => 'image/jpeg',
                    'webp' => 'image/webp',
                    default => 'image/jpeg',
                };
                $content = file_get_contents($path);
                $b64 = base64_encode($content);

                return [
                    'uri' => 'data:'.$mime.';base64,'.$b64,
                    'base64' => $b64,
                    'mime' => $mime,
                ];
            }

            return ['uri' => '', 'base64' => '', 'mime' => ''];
        };

        $resolveFilePath = function (?string $rawPath): ?array {
            if (! $rawPath) {
                return null;
            }
            $clean = public_path(ltrim($rawPath, '/\\'));
            if (! file_exists($clean)) {
                return null;
            }
            $ext = strtolower(pathinfo($clean, PATHINFO_EXTENSION));
            $mime = match ($ext) {
                'svg' => 'image/svg+xml',
                'png' => 'image/png',
                'jpg', 'jpeg' => 'image/jpeg',
                'webp' => 'image/webp',
                default => 'image/jpeg',
            };
            $content = file_get_contents($clean);
            $b64 = base64_encode($content);

            return [
                'uri' => 'data:'.$mime.';base64,'.$b64,
                'base64' => $b64,
                'mime' => $mime,
            ];
        };

        $bgInfo = $resolveDataUri('letterhead_bg_path', 'branding/cert_inspect_bg.jpg');
        $logoInfo = $resolveDataUri('logo_path', 'branding/safero_logo.jpg');
        $stampInfo = $resolveDataUri('stamp_path', 'branding/stamp.svg');

        // Resolve inspector signature: check certificate inspector relation first, then fallback to setting
        $inspectorSignInfo = null;
        if ($certificate->inspector && $certificate->inspector->signature_path) {
            $inspectorSignInfo = $resolveFilePath($certificate->inspector->signature_path);
        }
        if (! $inspectorSignInfo && $certificate->issuer_name) {
            $matchedUser = User::where('name', $certificate->issuer_name)->first();
            if ($matchedUser && $matchedUser->signature_path) {
                $inspectorSignInfo = $resolveFilePath($matchedUser->signature_path);
            }
        }
        $engSignInfo = $inspectorSignInfo ?: $resolveDataUri('engineer_signature_path', 'branding/eng_signature.svg');
        $dirSignInfo = $resolveDataUri('director_signature_path', 'branding/director_signature.svg');

        $includeChecklist = $request->has('checklist')
            ? $request->boolean('checklist')
            : ($certificate->include_checklist ?? true);

        $includePhotos = (bool) ($certificate->print_photos_in_certificate && ! empty($certificate->equipment_photos));
        $equipmentPhotosDataUris = [];
        if ($includePhotos) {
            foreach ($certificate->equipment_photos as $photoPath) {
                $cleanPhotoPath = public_path(ltrim((string) $photoPath, '/\\'));
                if (file_exists($cleanPhotoPath)) {
                    $optimizedPhoto = ImageOptimizationService::toPdfDataUri($cleanPhotoPath, 1000, 1100, 76);
                    if ($optimizedPhoto && ! empty($optimizedPhoto['uri'])) {
                        $equipmentPhotosDataUris[] = $optimizedPhoto['uri'];

                        continue;
                    }
                }

                $resolvedPhoto = $resolveFilePath($photoPath);
                if ($resolvedPhoto && ! empty($resolvedPhoto['uri'])) {
                    $equipmentPhotosDataUris[] = $resolvedPhoto['uri'];
                }
            }
        }

        $isDownload = $request->boolean('download') || $request->has('dl');
        $forceRefresh = $request->boolean('refresh');
        $filename = 'Safero-Certificate-'.Str::slug($certificate->certificate_number).'.pdf';

        // 1. Check pre-rendered PDF binary disk cache for instant streaming (25ms vs 1200ms)
        $cacheDir = storage_path('app/pdf_cache');
        if (! is_dir($cacheDir)) {
            @mkdir($cacheDir, 0755, true);
        }

        $cacheKey = 'cert_v6_'.$certificate->id.'_'.$certificate->updated_at?->timestamp.'_'.($includeChecklist ? '1' : '0').'_'.($includePhotos ? '1' : '0').'_'.substr(md5($verifyUrl), 0, 8).'.pdf';
        $cachedFilePath = $cacheDir.'/'.$cacheKey;

        if (! $forceRefresh && file_exists($cachedFilePath) && filesize($cachedFilePath) > 1000) {
            $disposition = $isDownload ? 'attachment' : 'inline';

            return response()->file($cachedFilePath, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => "{$disposition}; filename=\"{$filename}\"",
                'X-PDF-Cache' => 'HIT',
                'X-Frame-Options' => 'ALLOWALL',
                'Content-Security-Policy' => 'frame-ancestors *',
            ]);
        }

        $pdf = Pdf::loadView('certificates.pdf', [
            'certificate' => $certificate,
            'includeChecklist' => $includeChecklist,
            'equipmentPhotosDataUris' => $equipmentPhotosDataUris,
            'qrCodeSvg' => $qrCodeSvg,
            'verifyUrl' => $verifyUrl,
            'bgDataUri' => $bgInfo['uri'],
            'bgBase64' => $bgInfo['base64'],
            'logoDataUri' => $logoInfo['uri'],
            'logoBase64' => $logoInfo['base64'],
            'stampDataUri' => $stampInfo['uri'],
            'stampBase64' => $stampInfo['base64'],
            'stampMime' => $stampInfo['mime'],
            'engSignDataUri' => $engSignInfo['uri'],
            'engSignBase64' => $engSignInfo['base64'],
            'engSignMime' => $engSignInfo['mime'],
            'dirSignDataUri' => $dirSignInfo['uri'],
            'dirSignBase64' => $dirSignInfo['base64'],
            'dirSignMime' => $dirSignInfo['mime'],
        ])->setPaper('a4', 'portrait')
            ->setOption('defaultFont', 'DejaVu Sans')
            ->setOption('isFontSubsettingEnabled', true)
            ->setOption('dpi', 96)
            ->setOption('isRemoteEnabled', true)
            ->setOption('isHtml5ParserEnabled', true);

        // 2. Render PDF binary once, cache to disk, and stream the exact same bytes
        $output = $pdf->output();
        if (is_dir($cacheDir) && is_writable($cacheDir)) {
            @file_put_contents($cachedFilePath, $output);
        }

        $disposition = $isDownload ? 'attachment' : 'inline';

        return response($output, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => "{$disposition}; filename=\"{$filename}\"",
            'X-PDF-Cache' => 'MISS',
            'X-Frame-Options' => 'ALLOWALL',
            'Content-Security-Policy' => 'frame-ancestors *',
        ]);
    }

    public function verify(string $uuid): View
    {
        $certificate = Certificate::with('customer')
            ->where('uuid', $uuid)
            ->firstOrFail();

        $verifyUrl = route('certificates.verify', ['uuid' => $certificate->uuid]);
        $qrCodeSvg = base64_encode(QrCode::format('svg')->size(130)->margin(1)->generate($verifyUrl));

        return view('certificates.verify', compact('certificate', 'qrCodeSvg'));
    }

    public function embed(Request $request, ?string $uuid = null): Response
    {
        $raw = trim((string) ($uuid ?: $request->query('cert') ?: $request->query('number') ?: $request->query('uuid')));
        if ($raw === '') {
            abort(404, 'Certificate identifier is required.');
        }

        $raw = urldecode($raw);

        $variants = array_unique(array_filter([
            $raw,
            strtoupper($raw),
            str_replace('-', '/', $raw),
            str_replace('/', '-', $raw),
            str_starts_with(strtoupper($raw), 'SAF/') ? substr($raw, 4) : 'SAF/'.$raw,
            str_starts_with(strtoupper($raw), 'SAF-') ? substr($raw, 4) : 'SAF-'.$raw,
        ]));

        $certificate = Certificate::with('customer')
            ->whereIn('certificate_number', $variants)
            ->orWhere('uuid', $raw)
            ->firstOrFail();

        $verifyUrl = $certificate->verification_url;
        $qrCodeSvg = base64_encode(QrCode::format('svg')->size(110)->margin(1)->generate($verifyUrl));

        return response()
            ->view('certificates.embed', compact('certificate', 'qrCodeSvg', 'verifyUrl'))
            ->header('X-Frame-Options', 'ALLOWALL')
            ->header('Content-Security-Policy', 'frame-ancestors *');
    }

    public function verifyLookup(Request $request): View
    {
        $search = $request->input('number');
        $certificate = null;
        $searched = false;

        if ($search) {
            $searched = true;
            $certificate = Certificate::with('customer')
                ->where('certificate_number', trim($search))
                ->orWhere('uuid', trim($search))
                ->first();
        }

        return view('certificates.verify-lookup', compact('certificate', 'searched', 'search'));
    }

    public function downloadTemplate(CertificateImportService $importService): Response
    {
        $csv = $importService->generateTemplateCsv();
        $filename = 'safero_certificates_import_template_'.now()->format('Ymd').'.csv';

        return response($csv, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ]);
    }

    public function import(Request $request, CertificateImportService $importService): RedirectResponse
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:csv,txt,xlsx', 'max:15360'],
        ], [
            'file.required' => 'يرجى اختيار ملف الإكسيل أو الـ CSV أولاً.',
            'file.mimes' => 'صيغة الملف غير مدعومة. يرجى رفع ملف بصيغة .xlsx أو .csv أو .txt.',
            'file.max' => 'حجم الملف يتجاوز الحد الأقصى المسموح به (15 ميجابايت).',
        ]);

        $result = $importService->import($request->file('file'), auth()->id());

        $msg = "تم استيراد {$result['imported']} شهادة فحص بنجاح!";
        if ($result['skipped'] > 0) {
            $msg .= " (تم تخطي {$result['skipped']} سطر).";
        }

        if (! empty($result['errors'])) {
            return redirect()->route('certificates.index')
                ->with('success', $msg)
                ->with('import_warnings', array_slice($result['errors'], 0, 5));
        }

        return redirect()->route('certificates.index')->with('success', $msg);
    }

    /**
     * Store uploaded equipment photos in public/uploads/certificates and merge with retained photos.
     *
     * @param  array<int, string>  $existingPhotos
     * @return array<int, string>
     */
    private function handleEquipmentPhotosUpload(Request $request, array $existingPhotos = []): array
    {
        $removeList = $request->input('remove_photos', []);
        $photos = array_values(array_filter(
            $existingPhotos,
            fn (string $path) => ! in_array($path, $removeList, true)
        ));

        if ($request->hasFile('equipment_photos')) {
            $uploadDir = public_path('uploads/certificates');
            if (! is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            foreach ($request->file('equipment_photos') as $file) {
                if (! $file->isValid()) {
                    continue;
                }

                $filename = ImageOptimizationService::saveOptimizedUpload(
                    $file,
                    $uploadDir,
                    'equip_'.Str::uuid(),
                    1200,
                    1200,
                    78
                );
                $photos[] = '/uploads/certificates/'.$filename;
            }
        }

        return $photos;
    }
}
