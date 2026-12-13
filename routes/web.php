<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CertificateController;
use App\Http\Controllers\CertificateTemplateController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\CustomerPortalController;
use App\Http\Controllers\CustomerRequestController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\InspectionController;
use App\Http\Controllers\InspectionTaskController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\IsoController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\QuotationController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\TraineeController;
use App\Http\Controllers\TrainingCertificateController;
use App\Http\Controllers\UserController;
use App\Http\Middleware\EnsureAdminAccess;
use App\Http\Middleware\EnsureCustomerPortalAccess;
use App\Http\Middleware\EnsureStaffErpAccess;
use Illuminate\Support\Facades\Route;

// Redirect root to /app (Apps Launcher) or login
Route::get('/', function () {
    if (! auth()->check()) {
        return redirect()->route('login');
    }

    return auth()->user()->isCustomer() ? redirect()->route('portal.dashboard') : redirect()->route('apps');
});

// Authentication
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Language Switcher Route (Arabic / English)
Route::get('/lang/{locale}', [LanguageController::class, 'switch'])->name('lang.switch');

// Public verification routes (QR Code scan destination & manual lookup)
Route::get('/verify/{uuid}', [CertificateController::class, 'verify'])->name('certificates.verify');
Route::get('/embed/certificate/{uuid?}', [CertificateController::class, 'embed'])->where('uuid', '.*')->name('certificates.embed');
Route::get('/verify-lookup', [CertificateController::class, 'verifyLookup'])->name('certificates.verify.lookup');
Route::get('/certificates/{certificate}/pdf', [CertificateController::class, 'pdf'])->where('certificate', '.*')->name('certificates.pdf');

// Public Training Certificate routes (QR Code scan, Embed & PDF)
Route::get('/verify/training/{uuid}', [TrainingCertificateController::class, 'verify'])->name('training-certificates.verify');
Route::get('/embed/training-certificate/{uuid?}', [TrainingCertificateController::class, 'embed'])->where('uuid', '.*')->name('training-certificates.embed');
Route::get('/training-certificates/{trainingCertificate}/pdf', [TrainingCertificateController::class, 'pdf'])->where('trainingCertificate', '.*')->name('training-certificates.pdf');

// Protected ERP routes
Route::middleware('auth')->group(function () {
    // Customer Self-Service Portal (/portal)
    Route::middleware(EnsureCustomerPortalAccess::class)->prefix('portal')->name('portal.')->group(function () {
        Route::get('/', [CustomerPortalController::class, 'dashboard'])->name('dashboard');
        Route::get('/certificates', [CustomerPortalController::class, 'certificates'])->name('certificates');
        Route::get('/certificates/{certificate}', [CustomerPortalController::class, 'showCertificate'])->name('certificates.show');
        Route::get('/training-certificates', [CustomerPortalController::class, 'trainingCertificates'])->name('training_certificates');
        Route::get('/invoices', [CustomerPortalController::class, 'invoices'])->name('invoices');
    });

    // Internal Staff ERP Routes (Customers & Inactive Users Blocked)
    Route::middleware(EnsureStaffErpAccess::class)->group(function () {
        // IsoOx-Style App Modules Launcher (/app)
        Route::get('/app', [DashboardController::class, 'apps'])->name('apps');
        Route::get('/apps', fn () => redirect()->route('apps'));

        // ERP Management Dashboard & Reports (/dashboard)
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // Customers CRM
        Route::resource('customers', CustomerController::class);

        // Inspection & Certificates & Studio
        Route::get('/certificates/template', [CertificateController::class, 'downloadTemplate'])->name('certificates.template');
        Route::post('/certificates/import', [CertificateController::class, 'import'])->name('certificates.import');
        Route::get('/certificates/expiring', [CertificateController::class, 'expiring'])->name('certificates.expiring');
        Route::get('/certificates/batch-stickers', [CertificateController::class, 'batchStickers'])->name('certificates.batch_stickers');
        Route::get('/certificates/{certificate}/sticker', [CertificateController::class, 'sticker'])->name('certificates.sticker');
        Route::resource('certificates', CertificateController::class);

        // Read-only template API for certificate creation
        Route::get('/certificate-templates/{certificateTemplate}/api', [CertificateTemplateController::class, 'apiData'])->name('certificate-templates.api');

        // Trainees CRM
        Route::resource('trainees', TraineeController::class);

        // Training Certificates Module
        Route::resource('training-certificates', TrainingCertificateController::class);

        // Field Inspection Tasks & Google Sheets Work Orders (/tasks)
        Route::resource('tasks', InspectionTaskController::class);
        Route::patch('/tasks/{task}/status', [InspectionTaskController::class, 'updateStatus'])->name('tasks.update_status');
        Route::post('/tasks/{task}/sync', [InspectionTaskController::class, 'syncNow'])->name('tasks.sync_now');
        Route::post('/tasks/sync-all', [InspectionTaskController::class, 'syncAll'])->name('tasks.sync_all');
        Route::get('/tasks/{task}/convert', [InspectionTaskController::class, 'convertToCertificate'])->name('tasks.convert');

        // Field Inspections & Mobile Checklist Flow (/inspections)
        Route::get('/inspections/start', [InspectionController::class, 'start'])->name('inspections.start');
        Route::get('/inspections/{inspection}/inspect', [InspectionController::class, 'inspect'])->name('inspections.inspect');
        Route::get('/inspections/{inspection}/sticker', [InspectionController::class, 'sticker'])->name('inspections.sticker');
        Route::post('/inspections/{inspection}/update-checklist', [InspectionController::class, 'updateChecklist'])->name('inspections.update_checklist');
        Route::post('/inspections/{inspection}/convert', [InspectionController::class, 'convertToCertificate'])->name('inspections.convert');
        Route::resource('inspections', InspectionController::class)->except(['create']);

        // Invoicing & Billing Module (/invoices)
        Route::get('/customers/{customer}/certificates-json', [InvoiceController::class, 'customerCertificates'])->name('customers.certificates_json');
        Route::resource('invoices', InvoiceController::class);

        // Customer Requests (طلب العميل)
        Route::post('/customer-requests/{customerRequest}/convert-to-quotation', [CustomerRequestController::class, 'convertToQuotation'])->name('customer-requests.convert-to-quotation');
        Route::resource('customer-requests', CustomerRequestController::class);

        // Quotations (عرض السعر)
        Route::post('/quotations/{quotation}/convert-to-work-order', [QuotationController::class, 'convertToWorkOrder'])->name('quotations.convert-to-work-order');
        Route::post('/quotations/{quotation}/convert-to-invoice', [QuotationController::class, 'convertToInvoice'])->name('quotations.convert-to-invoice');
        Route::resource('quotations', QuotationController::class);

        // ISO Integrated Management System (Safero ISO / IMS)
        Route::prefix('iso')->name('iso.')->group(function () {
            Route::get('/', [IsoController::class, 'index'])->name('index');
            Route::get('/standards', [IsoController::class, 'standards'])->name('standards');
            Route::post('/standards', [IsoController::class, 'storeStandard'])->name('standards.store');
            Route::patch('/standards/{standard}/toggle', [IsoController::class, 'toggleStandard'])->name('standards.toggle');

            Route::get('/procedures', [IsoController::class, 'procedures'])->name('procedures');
            Route::post('/procedures', [IsoController::class, 'storeProcedure'])->name('procedures.store');
            Route::put('/procedures/{procedure}', [IsoController::class, 'updateProcedure'])->name('procedures.update');
            Route::get('/procedures/{procedure}/pdf', [IsoController::class, 'procedurePdf'])->name('procedures.pdf');

            Route::get('/forms', [IsoController::class, 'forms'])->name('forms');
            Route::post('/forms/templates', [IsoController::class, 'storeFormTemplate'])->name('forms.store_template');
            Route::post('/forms/{template}/submit', [IsoController::class, 'submitForm'])->name('forms.submit');
            Route::get('/submissions/{submission}/pdf', [IsoController::class, 'submissionPdf'])->name('submissions.pdf');

            Route::get('/employees', [IsoController::class, 'employees'])->name('employees');

            Route::get('/alerts', [IsoController::class, 'alerts'])->name('alerts');
            Route::post('/alerts/rules', [IsoController::class, 'storeAlertRule'])->name('alerts.rules.store');
            Route::post('/alerts/rules/{rule}/toggle', [IsoController::class, 'toggleAlertRule'])->name('alerts.rules.toggle');

            Route::get('/audits', [IsoController::class, 'audits'])->name('audits');
            Route::post('/audits', [IsoController::class, 'storeAudit'])->name('audits.store');
            Route::post('/capas', [IsoController::class, 'storeCapa'])->name('capas.store');
            Route::patch('/capas/{capa}/status', [IsoController::class, 'updateCapaStatus'])->name('capas.status');

            Route::get('/risks', [IsoController::class, 'risks'])->name('risks');
            Route::post('/risks', [IsoController::class, 'storeRisk'])->name('risks.store');
            Route::post('/legal', [IsoController::class, 'storeLegal'])->name('legal.store');
            Route::post('/calibrations', [IsoController::class, 'storeCalibration'])->name('calibrations.store');
        });

        // Strictly Admin-Only Routes (Prevent Regular Users from Reaching Admin)
        Route::middleware(EnsureAdminAccess::class)->group(function () {
            // Customer Portal Account Management
            Route::post('/customers/{customer}/portal-account', [CustomerController::class, 'syncPortalAccount'])->name('customers.portal_account');

            // Certificate Studio (Templates & Equipment CMS Builder)
            Route::post('/certificate-templates/{certificateTemplate}/duplicate', [CertificateTemplateController::class, 'duplicate'])->name('certificate-templates.duplicate');
            Route::resource('certificate-templates', CertificateTemplateController::class);

            // Operational Expenses & Profit Analytics
            Route::resource('expenses', ExpenseController::class);
            Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');

            // User & Permission Management (Odoo Enterprise RBAC)
            Route::resource('users', UserController::class);
            Route::patch('/users/{user}/toggle-status', [UserController::class, 'toggleStatus'])->name('users.toggle_status');
            Route::resource('roles', RoleController::class)->only(['index', 'edit', 'update']);

            // Enterprise Platform Settings & Company Configuration (/settings)
            Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
            Route::post('/settings', [SettingController::class, 'update'])->name('settings.update');
            Route::post('/settings/invite-user', [SettingController::class, 'inviteUser'])->name('settings.invite_user');
            Route::post('/settings/test-google-sheets', [SettingController::class, 'testGoogleSheets'])->name('settings.test_google_sheets');

            // System Full Backup & Full Restore
            Route::post('/settings/backups/create', [SettingController::class, 'createBackup'])->name('settings.backups.create');
            Route::get('/settings/backups/{filename}/download', [SettingController::class, 'downloadBackup'])->name('settings.backups.download');
            Route::post('/settings/backups/restore', [SettingController::class, 'restoreBackup'])->name('settings.backups.restore');
            Route::delete('/settings/backups/{filename}', [SettingController::class, 'deleteBackup'])->name('settings.backups.destroy');
        });
    });
});

// Progressive Web App (PWA) Web Manifest
Route::get('/manifest.webmanifest', function () {
    $appName = setting('company_name_en', config('app.name', 'Safero ERP'));
    $appShortName = setting('company_name_en', 'Safero');
    $appIcon = setting('app_icon_path') ?: setting('favicon_path') ?: setting('logo_path', '/branding/safero_logo.jpg');
    $fullIconUrl = asset(ltrim($appIcon, '/'));

    return response()->json([
        'name' => $appName.' - Lifting Inspection & Certification',
        'short_name' => $appShortName,
        'description' => 'نظام الفحص الهندسي وإصدار شهادات المعايرة المعتمدة',
        'start_url' => route('apps'),
        'display' => 'standalone',
        'orientation' => 'portrait',
        'background_color' => '#ffffff',
        'theme_color' => '#0E4DA4',
        'icons' => [
            [
                'src' => $fullIconUrl,
                'sizes' => '192x192',
                'type' => 'image/png',
                'purpose' => 'any maskable',
            ],
            [
                'src' => $fullIconUrl,
                'sizes' => '512x512',
                'type' => 'image/png',
                'purpose' => 'any maskable',
            ],
        ],
    ])->header('Content-Type', 'application/manifest+json');
})->name('pwa.manifest');
