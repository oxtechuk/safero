<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\InspectionTask;
use App\Models\Setting;
use App\Models\User;
use App\Services\GoogleSheetsSyncService;
use App\Services\ImageOptimizationService;
use App\Services\SystemBackupService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Throwable;

class SettingController extends Controller
{
    /**
     * Display the Enterprise Settings Management Page.
     */
    public function index(Request $request): View
    {
        $requestedTab = $request->get('tab', 'general');
        $activeTab = in_array($requestedTab, ['users', 'localization'], true) ? 'general' : $requestedTab;
        $groupedSettings = Setting::getAllGrouped();
        $users = User::orderBy('id')->get();
        $userCount = $users->count();
        $backups = (new SystemBackupService)->listBackups();

        // IsoOx 17/18 Menu Items definition (Image 1 Technical -> Menu Items)
        $menuItems = [
            [
                'id' => 1,
                'name_ar' => 'شاشة التطبيقات والمديولات',
                'name_en' => 'Apps Launcher',
                'parent' => 'Root',
                'route' => 'apps',
                'url' => route('apps'),
                'icon' => 'branding/IsoOx-icons/apps.svg',
                'sequence' => 10,
                'is_active' => true,
                'badge' => 'Core',
            ],
            [
                'id' => 2,
                'name_ar' => 'شهادات الفحص والمعايرة',
                'name_en' => 'Inspection Certificates',
                'parent' => 'Quality Control',
                'route' => 'certificates.index',
                'url' => route('certificates.index'),
                'icon' => 'branding/IsoOx-icons/quality_control.svg',
                'sequence' => 20,
                'is_active' => true,
                'badge' => 'Module',
            ],
            [
                'id' => 3,
                'name_ar' => 'فحص الأوناش والروافع (LOLER)',
                'name_en' => 'Lifting Appliances (Cranes)',
                'parent' => 'Inspection Certificates',
                'route' => 'certificates.create?type=crane',
                'url' => route('certificates.create', ['type' => 'crane']),
                'icon' => 'branding/IsoOx-icons/fleet.svg',
                'sequence' => 21,
                'is_active' => true,
                'badge' => 'Model Form',
            ],
            [
                'id' => 4,
                'name_ar' => 'مهمات الرفع والحبال',
                'name_en' => 'Lifting Accessories & Slings',
                'parent' => 'Inspection Certificates',
                'route' => 'certificates.create?type=accessory',
                'url' => route('certificates.create', ['type' => 'accessory']),
                'icon' => 'branding/IsoOx-icons/maintenance.svg',
                'sequence' => 22,
                'is_active' => true,
                'badge' => 'Model Form',
            ],
            [
                'id' => 5,
                'name_ar' => 'معدات عامة وباليتات',
                'name_en' => 'General Cargo Units & Pallets',
                'parent' => 'Inspection Certificates',
                'route' => 'certificates.create?type=general',
                'url' => route('certificates.create', ['type' => 'general']),
                'icon' => 'branding/IsoOx-icons/repair.svg',
                'sequence' => 23,
                'is_active' => true,
                'badge' => 'Model Form',
            ],
            [
                'id' => 6,
                'name_ar' => 'شهادات التدريب المعتمدة',
                'name_en' => 'Training Certificates',
                'parent' => 'Certification',
                'route' => 'training-certificates.index',
                'url' => route('training-certificates.index'),
                'icon' => 'branding/IsoOx-icons/industry_certification.svg',
                'sequence' => 30,
                'is_active' => true,
                'badge' => 'Module',
            ],
            [
                'id' => 7,
                'name_ar' => 'قاعدة بيانات المتدربين',
                'name_en' => 'Trainees CRM',
                'parent' => 'Training Certificates',
                'route' => 'trainees.index',
                'url' => route('trainees.index'),
                'icon' => 'branding/IsoOx-icons/contacts.svg',
                'sequence' => 31,
                'is_active' => true,
                'badge' => 'Model View',
            ],
            [
                'id' => 8,
                'name_ar' => 'دليل الشركات والعملاء',
                'name_en' => 'Customers CRM',
                'parent' => 'CRM',
                'route' => 'customers.index',
                'url' => route('customers.index'),
                'icon' => 'branding/IsoOx-icons/crm.svg',
                'sequence' => 40,
                'is_active' => true,
                'badge' => 'Module',
            ],
            [
                'id' => 9,
                'name_ar' => 'لوحة المؤشرات والتحليلات',
                'name_en' => 'Analytics & Dashboard',
                'parent' => 'Reporting',
                'route' => 'dashboard',
                'url' => route('dashboard'),
                'icon' => 'branding/IsoOx-icons/board.svg',
                'sequence' => 50,
                'is_active' => true,
                'badge' => 'Dashboard',
            ],
            [
                'id' => 10,
                'name_ar' => 'بوابة التحقق الذكي QR',
                'name_en' => 'Public QR Verifier',
                'parent' => 'Security & Compliance',
                'route' => 'certificates.verify.lookup',
                'url' => route('certificates.verify.lookup'),
                'icon' => 'branding/IsoOx-icons/approvals.svg',
                'sequence' => 60,
                'is_active' => true,
                'badge' => 'Portal',
            ],
            [
                'id' => 11,
                'name_ar' => 'إعدادات النظام والشركة',
                'name_en' => 'General Settings',
                'parent' => 'Configuration',
                'route' => 'settings.index',
                'url' => route('settings.index'),
                'icon' => 'branding/IsoOx-icons/settings.svg',
                'sequence' => 100,
                'is_active' => true,
                'badge' => 'System',
            ],
        ];

        return view('settings.index', compact('groupedSettings', 'activeTab', 'users', 'userCount', 'menuItems', 'backups'));
    }

    /**
     * Save and update company & platform settings.
     */
    public function update(Request $request): RedirectResponse
    {
        $request->validate([
            'company_name_ar' => 'nullable|string|max:255',
            'company_name_en' => 'nullable|string|max:255',
            'company_tagline' => 'nullable|string|max:500',
            'company_address' => 'nullable|string|max:500',
            'company_phone' => 'nullable|string|max:50',
            'company_email' => 'nullable|email|max:100',
            'company_website' => 'nullable|url|max:255',
            'company_cr' => 'nullable|string|max:100',
            'company_tax_id' => 'nullable|string|max:100',
            'accreditation_body' => 'nullable|string|max:100',
            'accreditation_number' => 'nullable|string|max:100',
            'certificate_prefix' => 'nullable|string|max:20',
            'certificate_validity_months' => 'nullable|integer|min:1|max:60',
            'default_inspector_name' => 'nullable|string|max:150',
            'default_authenticator_name' => 'nullable|string|max:150',
            'app_locale' => 'nullable|in:ar,en',
            'app_direction' => 'nullable|in:rtl,ltr',
            'app_timezone' => 'nullable|string|max:100',
            'app_currency' => 'nullable|string|max:10',
            'default_tax_rate' => 'nullable|numeric|min:0|max:100',
            'bank_name' => 'nullable|string|max:255',
            'bank_branch' => 'nullable|string|max:255',
            'bank_account_name' => 'nullable|string|max:255',
            'bank_account_number' => 'nullable|string|max:100',
            'bank_iban' => 'nullable|string|max:100',
            'bank_swift' => 'nullable|string|max:50',
            'instapay_address' => 'nullable|string|max:150',
            'show_bank_details_on_invoice' => 'nullable|boolean',
            'show_bank_details_on_quotation' => 'nullable|boolean',
            'show_tafqeet_on_invoice' => 'nullable|boolean',
            'show_stamp_on_invoice' => 'nullable|boolean',
            'invoice_prefix' => 'nullable|string|max:20',
            'invoice_due_days' => 'nullable|integer|min:0|max:365',
            'invoice_default_payment_method' => 'nullable|string|in:cash,bank_transfer,cheque,other',
            'invoice_signatory_title' => 'nullable|string|max:255',
            'invoice_default_terms' => 'nullable|string|max:1000',
            'invoice_default_notes' => 'nullable|string|max:1000',
            'quotation_prefix' => 'nullable|string|max:20',
            'quotation_validity_days' => 'nullable|integer|min:1|max:365',
            'quotation_default_payment_terms' => 'nullable|string|max:500',
            'quotation_default_terms' => 'nullable|string|max:2000',
            'saas_enabled' => 'nullable|boolean',
            'saas_allow_registration' => 'nullable|boolean',
            'google_sheets_webhook_url' => 'nullable|url|max:500',
            'google_sheet_id' => 'nullable|string|max:200',
            'wordpress_verify_url' => 'nullable|url|max:255',
            'sticker_phone' => 'nullable|string|max:50',
            'sticker_website' => 'nullable|string|max:150',
            'sticker_tagline' => 'nullable|string|max:255',
            'logo_file' => 'nullable|file|mimes:jpeg,png,jpg,svg,webp|max:5120',
            'stamp_file' => 'nullable|file|mimes:jpeg,png,jpg,svg,webp|max:5120',
            'letterhead_bg_file' => 'nullable|file|mimes:jpeg,png,jpg,webp|max:10240',
            'training_bg_file' => 'nullable|file|mimes:jpeg,png,jpg,webp|max:10240',
            'remove_training_bg' => 'nullable|boolean',
            'sticker_template_file' => 'nullable|file|mimes:jpeg,png,jpg,webp,pdf|max:10240',
            'eng_sign_file' => 'nullable|file|mimes:jpeg,png,jpg,svg,webp|max:5120',
            'dir_sign_file' => 'nullable|file|mimes:jpeg,png,jpg,svg,webp|max:5120',
        ]);

        // 1. Text & Config Settings
        $integerKeys = ['certificate_validity_months', 'invoice_due_days', 'quotation_validity_days'];
        $fields = [
            'company' => ['company_name_ar', 'company_name_en', 'company_tagline', 'company_address', 'company_phone', 'company_email', 'company_website', 'company_cr', 'company_tax_id'],
            'billing' => [
                'bank_name',
                'bank_branch',
                'bank_account_name',
                'bank_account_number',
                'bank_iban',
                'bank_swift',
                'instapay_address',
                'invoice_prefix',
                'invoice_due_days',
                'invoice_default_payment_method',
                'invoice_signatory_title',
                'invoice_default_terms',
                'invoice_default_notes',
                'quotation_prefix',
                'quotation_validity_days',
                'quotation_default_payment_terms',
                'quotation_default_terms',
            ],
            'certificates' => [
                'accreditation_body',
                'accreditation_number',
                'certificate_prefix',
                'certificate_validity_months',
                'default_inspector_name',
                'default_authenticator_name',
                'training_instructor_name',
                'training_manager_name',
                'training_accreditation_text',
            ],
            'branding' => ['sticker_phone', 'sticker_website', 'sticker_tagline'],
            'localization' => ['app_locale', 'app_direction', 'app_timezone', 'app_currency', 'default_tax_rate'],
            'saas' => ['saas_enabled', 'saas_allow_registration'],
            'integrations' => ['google_sheets_webhook_url', 'google_sheet_id', 'wordpress_verify_url'],
        ];

        foreach ($fields as $group => $keys) {
            foreach ($keys as $key) {
                if ($request->has($key)) {
                    $value = $request->input($key);
                    if ($key === 'training_accreditation_text') {
                        $value = trim((string) ($value ?? ''));
                    }
                    $type = in_array($key, $integerKeys, true) ? 'integer' : 'string';
                    Setting::set($key, $value, $group, $type);
                }
            }
        }

        // Checkbox Booleans (when unchecked or checked)
        if ($request->has('_billing_booleans_present')) {
            Setting::set('show_bank_details_on_invoice', $request->boolean('show_bank_details_on_invoice') ? '1' : '0', 'billing', 'boolean');
            Setting::set('show_bank_details_on_quotation', $request->boolean('show_bank_details_on_quotation') ? '1' : '0', 'billing', 'boolean');
            Setting::set('show_tafqeet_on_invoice', $request->boolean('show_tafqeet_on_invoice') ? '1' : '0', 'billing', 'boolean');
            Setting::set('show_stamp_on_invoice', $request->boolean('show_stamp_on_invoice') ? '1' : '0', 'billing', 'boolean');
        }
        Setting::set('saas_enabled', $request->boolean('saas_enabled') ? '1' : '0', 'saas', 'boolean');
        Setting::set('saas_allow_registration', $request->boolean('saas_allow_registration') ? '1' : '0', 'saas', 'boolean');

        // Automatic direction based on locale if not explicitly passed
        if ($request->filled('app_locale')) {
            $dir = $request->input('app_locale') === 'ar' ? 'rtl' : 'ltr';
            Setting::set('app_direction', $dir, 'localization', 'string');
        }

        // 2. Handle File Uploads (Branding Assets)
        $brandingDir = public_path('branding');
        if (! file_exists($brandingDir)) {
            mkdir($brandingDir, 0755, true);
        }

        // Logo
        if ($request->hasFile('logo_file') && $request->file('logo_file')->isValid()) {
            $file = $request->file('logo_file');
            $ext = $file->getClientOriginalExtension() ?: 'png';
            $filename = 'company_logo_'.time().'.'.$ext;
            $file->move($brandingDir, $filename);
            Setting::set('logo_path', '/branding/'.$filename, 'branding', 'image');
        }

        // Official Stamp
        if ($request->hasFile('stamp_file') && $request->file('stamp_file')->isValid()) {
            $file = $request->file('stamp_file');
            $ext = $file->getClientOriginalExtension() ?: 'svg';
            $filename = 'company_stamp_'.time().'.'.$ext;
            $file->move($brandingDir, $filename);
            Setting::set('stamp_path', '/branding/'.$filename, 'branding', 'image');
        }

        // Certificate Letterhead Background
        if ($request->hasFile('letterhead_bg_file') && $request->file('letterhead_bg_file')->isValid()) {
            $file = $request->file('letterhead_bg_file');
            $filename = ImageOptimizationService::saveOptimizedUpload($file, $brandingDir, 'cert_inspect_bg', 1240, 1754, 76);
            Setting::set('letterhead_bg_path', '/branding/'.$filename, 'branding', 'image');
        }

        // Training Certificate Background
        if ($request->boolean('remove_training_bg')) {
            Setting::set('training_bg_path', '', 'branding', 'image');
        } elseif ($request->hasFile('training_bg_file') && $request->file('training_bg_file')->isValid()) {
            $file = $request->file('training_bg_file');
            $filename = ImageOptimizationService::saveOptimizedUpload($file, $brandingDir, 'cert_training_bg_'.time(), 1400, 1000, 78);
            Setting::set('training_bg_path', '/branding/'.$filename, 'branding', 'image');
        }

        // Equipment Inspection Sticker Template Background
        if ($request->hasFile('sticker_template_file') && $request->file('sticker_template_file')->isValid()) {
            $file = $request->file('sticker_template_file');
            $ext = strtolower($file->getClientOriginalExtension() ?: 'png');
            if ($ext === 'pdf') {
                $filename = 'sticker_template_'.time().'.pdf';
                $file->move($brandingDir, $filename);
            } else {
                $filename = ImageOptimizationService::saveOptimizedUpload($file, $brandingDir, 'sticker_template_'.time(), 1200, 1200, 78, true);
            }
            Setting::set('sticker_template_path', '/branding/'.$filename, 'branding', 'image');
        }

        // Engineer Signature
        if ($request->hasFile('eng_sign_file') && $request->file('eng_sign_file')->isValid()) {
            $file = $request->file('eng_sign_file');
            $ext = $file->getClientOriginalExtension() ?: 'svg';
            $filename = 'eng_signature_'.time().'.'.$ext;
            $file->move($brandingDir, $filename);
            Setting::set('engineer_signature_path', '/branding/'.$filename, 'branding', 'image');
        }

        // Director Signature
        if ($request->hasFile('dir_sign_file') && $request->file('dir_sign_file')->isValid()) {
            $file = $request->file('dir_sign_file');
            $ext = $file->getClientOriginalExtension() ?: 'svg';
            $filename = 'director_signature_'.time().'.'.$ext;
            $file->move($brandingDir, $filename);
            Setting::set('director_signature_path', '/branding/'.$filename, 'branding', 'image');
        }

        // Training Instructor Signature
        if ($request->boolean('remove_training_instructor_sign')) {
            Setting::set('training_instructor_signature_path', '', 'branding', 'image');
        } elseif ($request->hasFile('training_instructor_sign_file') && $request->file('training_instructor_sign_file')->isValid()) {
            $file = $request->file('training_instructor_sign_file');
            $ext = $file->getClientOriginalExtension() ?: 'png';
            $filename = 'training_instructor_signature_'.time().'.'.$ext;
            $file->move($brandingDir, $filename);
            Setting::set('training_instructor_signature_path', '/branding/'.$filename, 'branding', 'image');
        }

        // Training Manager Signature
        if ($request->boolean('remove_training_manager_sign')) {
            Setting::set('training_manager_signature_path', '', 'branding', 'image');
        } elseif ($request->hasFile('training_manager_sign_file') && $request->file('training_manager_sign_file')->isValid()) {
            $file = $request->file('training_manager_sign_file');
            $ext = $file->getClientOriginalExtension() ?: 'png';
            $filename = 'training_manager_signature_'.time().'.'.$ext;
            $file->move($brandingDir, $filename);
            Setting::set('training_manager_signature_path', '/branding/'.$filename, 'branding', 'image');
        }

        // Training Certificate Stamp
        if ($request->boolean('remove_training_stamp')) {
            Setting::set('training_stamp_path', '', 'branding', 'image');
        } elseif ($request->hasFile('training_stamp_file') && $request->file('training_stamp_file')->isValid()) {
            $file = $request->file('training_stamp_file');
            $ext = $file->getClientOriginalExtension() ?: 'png';
            $filename = 'training_stamp_'.time().'.'.$ext;
            $file->move($brandingDir, $filename);
            Setting::set('training_stamp_path', '/branding/'.$filename, 'branding', 'image');
        }

        // Favicon File
        if ($request->hasFile('favicon_file') && $request->file('favicon_file')->isValid()) {
            $file = $request->file('favicon_file');
            $ext = $file->getClientOriginalExtension() ?: 'png';
            $filename = 'favicon_'.time().'.'.$ext;
            $file->move($brandingDir, $filename);
            Setting::set('favicon_path', '/branding/'.$filename, 'branding', 'image');
        }

        // Mobile App PWA Icon
        if ($request->hasFile('app_icon_file') && $request->file('app_icon_file')->isValid()) {
            $file = $request->file('app_icon_file');
            $ext = $file->getClientOriginalExtension() ?: 'png';
            $filename = 'app_icon_'.time().'.'.$ext;
            $file->move($brandingDir, $filename);
            Setting::set('app_icon_path', '/branding/'.$filename, 'branding', 'image');
        }

        Setting::clearCache();

        $activeTab = $request->input('_tab', 'general');

        return redirect()->route('settings.index', ['tab' => $activeTab])
            ->with('success', 'تم حفظ إعدادات الشركة والنظام وتحديث الهوية بنجاح.');
    }

    /**
     * Invite a new user to the platform (Matches Image 1 Users section).
     */
    public function inviteUser(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => 'required|email|max:150',
            'role' => 'nullable|string|in:inspector,admin,manager,viewer',
        ]);

        $email = $request->input('email');

        // Check if user already exists
        if (User::where('email', $email)->exists()) {
            return redirect()->route('settings.index', ['tab' => 'users'])
                ->with('error', "المستخدم ذو البريد ({$email}) موجود بالفعل في النظام.");
        }

        // Create the invited user with a temporary secure random password
        $name = Str::before($email, '@');
        $name = ucwords(str_replace(['.', '_', '-'], ' ', $name));

        User::create([
            'name' => $name,
            'email' => $email,
            'password' => bcrypt(Str::random(16)),
        ]);

        return redirect()->route('settings.index', ['tab' => 'users'])
            ->with('success', "تم إرسال دعوة الانضمام وإنشاء حساب للمستخدم ({$email}) بنجاح.");
    }

    /**
     * Test active connection with Google Sheets.
     */
    public function testGoogleSheets(): RedirectResponse
    {
        $task = InspectionTask::latest()->first();

        if (! $task) {
            $customer = Customer::first();
            if (! $customer) {
                return redirect()->route('settings.index', ['tab' => 'google_sheets'])
                    ->with('error', 'يرجى تسجيل عميل واحد على الأقل أولاً لإجراء اختبار المزامنة.');
            }

            $task = InspectionTask::create([
                'task_number' => InspectionTask::generateNextTaskNumber(),
                'title_ar' => 'اختبار مزامنة Google Sheets',
                'title_en' => 'Google Sheets Sync Test',
                'customer_id' => $customer->id,
                'equipment_type' => 'crane',
                'scheduled_date' => now(),
                'due_date' => now()->addDays(2),
                'status' => 'scheduled',
                'priority' => 'normal',
                'checklist_items' => InspectionTask::defaultChecklist('crane'),
                'notes' => 'مهمة تجريبية لاختبار ربط وتزامن جداول بيانات Google Sheets',
            ]);
        }

        $result = GoogleSheetsSyncService::syncTask($task);

        if ($result['success']) {
            return redirect()->route('settings.index', ['tab' => 'google_sheets'])
                ->with('status', 'تم الاتصال واختبار المزامنة مع Google Sheets بنجاح: '.$result['message']);
        }

        return redirect()->route('settings.index', ['tab' => 'google_sheets'])
            ->with('error', 'فشل اختبار المزامنة: '.$result['message']);
    }

    /**
     * Create a full or database-only system backup ZIP.
     */
    public function createBackup(Request $request, SystemBackupService $backupService): RedirectResponse
    {
        $validated = $request->validate([
            'scope' => ['nullable', 'in:full,db_only'],
        ]);

        try {
            $result = $backupService->createBackup($validated['scope'] ?? 'full');

            return redirect()->route('settings.index', ['tab' => 'backup'])
                ->with('success', 'تم إنشاء النسخة الاحتياطية بنجاح: '.$result['filename']);
        } catch (Throwable $e) {
            return redirect()->route('settings.index', ['tab' => 'backup'])
                ->withErrors(['backup' => 'فشل إنشاء النسخة الاحتياطية: '.$e->getMessage()]);
        }
    }

    /**
     * Download a stored backup ZIP archive.
     */
    public function downloadBackup(string $filename, SystemBackupService $backupService): BinaryFileResponse|RedirectResponse
    {
        $path = $backupService->getBackupPath($filename);
        if (! $path) {
            return redirect()->route('settings.index', ['tab' => 'backup'])
                ->withErrors(['backup' => 'ملف النسخة الاحتياطية غير موجود.']);
        }

        return response()->download($path, basename($path));
    }

    /**
     * Restore the system from a stored backup or an uploaded ZIP file.
     */
    public function restoreBackup(Request $request, SystemBackupService $backupService): RedirectResponse
    {
        $request->validate([
            'backup_file' => ['nullable', 'file', 'mimes:zip', 'max:204800'],
            'existing_filename' => ['nullable', 'string', 'max:255'],
        ]);

        $tempPath = null;
        try {
            if ($request->hasFile('backup_file')) {
                $uploaded = $request->file('backup_file');
                $tempPath = storage_path('app/backups/tmp_restore_'.Str::uuid().'.zip');
                $uploaded->move(dirname($tempPath), basename($tempPath));
                $targetZip = $tempPath;
            } elseif ($request->filled('existing_filename')) {
                $targetZip = $backupService->getBackupPath((string) $request->input('existing_filename'));
                if (! $targetZip) {
                    return redirect()->route('settings.index', ['tab' => 'backup'])
                        ->withErrors(['backup' => 'النسخة المحددة غير موجودة على السيرفر.']);
                }
            } else {
                return redirect()->route('settings.index', ['tab' => 'backup'])
                    ->withErrors(['backup' => 'يرجى اختيار نسخة محفوظة أو رفع ملف نسخة احتياطية (.zip).']);
            }

            $summary = $backupService->restoreFromZip($targetZip, true);

            return redirect()->route('settings.index', ['tab' => 'backup'])
                ->with('success', "تم الاسترداد الكامل بنجاح! (الملفات المستعادة: {$summary['restored_files']} | نسخة الأمان الاحتياطية: {$summary['safety_backup']})");
        } catch (Throwable $e) {
            return redirect()->route('settings.index', ['tab' => 'backup'])
                ->withErrors(['backup' => 'فشل الاسترداد: '.$e->getMessage()]);
        } finally {
            if ($tempPath && file_exists($tempPath)) {
                @unlink($tempPath);
            }
        }
    }

    /**
     * Delete a stored backup file.
     */
    public function deleteBackup(string $filename, SystemBackupService $backupService): RedirectResponse
    {
        $deleted = $backupService->deleteBackup($filename);

        return redirect()->route('settings.index', ['tab' => 'backup'])
            ->with($deleted ? 'success' : 'error', $deleted ? 'تم حذف النسخة الاحتياطية بنجاح.' : 'تعذر حذف الملف.');
    }
}
