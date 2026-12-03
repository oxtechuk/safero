<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use App\Models\Customer;
use App\Models\CustomerRequest;
use App\Models\Expense;
use App\Models\Inspection;
use App\Models\InspectionTask;
use App\Models\Invoice;
use App\Models\Quotation;
use App\Models\Trainee;
use App\Models\TrainingCertificate;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * IsoOx-Style Main Apps Launcher (/app)
     */
    public function apps(): View
    {
        $stats = $this->getStats();
        $modules = $this->getModulesList($stats);

        return view('apps', compact('stats', 'modules'));
    }

    /**
     * ERP Management Dashboard & Reports (/dashboard)
     */
    public function index(Request $request): View
    {
        $period = (string) $request->query('period', 'year');
        if (! in_array($period, ['year', 'half_year', 'month'], true)) {
            $period = 'year';
        }

        $selectedYear = (int) $request->query('year', now()->year);
        if ($selectedYear < 2020 || $selectedYear > 2100) {
            $selectedYear = now()->year;
        }

        $selectedHalf = (int) $request->query('half', now()->month <= 6 ? 1 : 2);
        if (! in_array($selectedHalf, [1, 2], true)) {
            $selectedHalf = 1;
        }

        $selectedMonth = (string) $request->query('month', now()->format('Y-m'));
        if (! preg_match('/^\d{4}-\d{2}$/', $selectedMonth)) {
            $selectedMonth = now()->format('Y-m');
        }

        $analytics = $this->buildAnalytics($period, $selectedYear, $selectedHalf, $selectedMonth);

        $availableYears = range(max(2024, now()->year - 3), now()->year + 1);

        $expiringCertificates = Certificate::with('customer')
            ->where('status', 'issued')
            ->whereBetween('next_examination_due_date', [now()->startOfDay(), now()->addDays(30)->endOfDay()])
            ->orderBy('next_examination_due_date')
            ->take(6)
            ->get();

        $recentCertificates = Certificate::with('customer')
            ->latest('id')
            ->take(5)
            ->get();

        $recentTrainingCertificates = TrainingCertificate::with('trainee')
            ->latest('id')
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'period',
            'selectedYear',
            'selectedHalf',
            'selectedMonth',
            'availableYears',
            'analytics',
            'expiringCertificates',
            'recentCertificates',
            'recentTrainingCertificates'
        ));
    }

    /**
     * Build timeframe-filtered KPIs, series, and distributions compatible with MySQL & SQLite.
     *
     * @return array<string, mixed>
     */
    protected function buildAnalytics(string $period, int $year, int $half, string $month): array
    {
        $isEn = app()->getLocale() === 'en';
        $cacheKey = "safero_analytics_{$period}_{$year}_{$half}_{$month}_".($isEn ? 'en' : 'ar');

        return Cache::remember($cacheKey, 120, function () use ($period, $year, $half, $month, $isEn) {
            if ($period === 'month') {
                $monthStart = Carbon::createFromFormat('Y-m', $month)->startOfMonth();
                $startDate = $monthStart->copy()->startOfDay();
                $endDate = $monthStart->copy()->endOfMonth()->endOfDay();
                $prevStart = $monthStart->copy()->subMonth()->startOfMonth()->startOfDay();
                $prevEnd = $monthStart->copy()->subMonth()->endOfMonth()->endOfDay();
                $bucketFormat = 'Y-m-d';

                $buckets = [];
                $cursor = $startDate->copy();
                while ($cursor->lte($endDate)) {
                    $key = $cursor->format('Y-m-d');
                    $buckets[$key] = $cursor->format('d');
                    $cursor->addDay();
                }
            } elseif ($period === 'half_year') {
                $startMonth = $half === 1 ? 1 : 7;
                $endMonth = $half === 1 ? 6 : 12;
                $startDate = Carbon::create($year, $startMonth, 1)->startOfDay();
                $endDate = Carbon::create($year, $endMonth, 1)->endOfMonth()->endOfDay();

                if ($half === 1) {
                    $prevStart = Carbon::create($year - 1, 7, 1)->startOfDay();
                    $prevEnd = Carbon::create($year - 1, 12, 1)->endOfMonth()->endOfDay();
                } else {
                    $prevStart = Carbon::create($year, 1, 1)->startOfDay();
                    $prevEnd = Carbon::create($year, 6, 1)->endOfMonth()->endOfDay();
                }

                $bucketFormat = 'Y-m';
                $buckets = $this->buildMonthBuckets($startDate, $endDate, $isEn);
            } else {
                $startDate = Carbon::create($year, 1, 1)->startOfDay();
                $endDate = Carbon::create($year, 12, 31)->endOfDay();
                $prevStart = Carbon::create($year - 1, 1, 1)->startOfDay();
                $prevEnd = Carbon::create($year - 1, 12, 31)->endOfDay();

                $bucketFormat = 'Y-m';
                $buckets = $this->buildMonthBuckets($startDate, $endDate, $isEn);
            }

            // 1. Fetch filtered records (selecting only needed columns)
            $invoices = Invoice::with('customer:id,name')
                ->whereBetween('invoice_date', [$startDate->toDateString(), $endDate->toDateString()])
                ->get(['id', 'customer_id', 'invoice_date', 'total_amount', 'paid_amount', 'remaining_balance', 'payment_status']);

            $prevInvoicesTotal = (float) Invoice::whereBetween('invoice_date', [$prevStart->toDateString(), $prevEnd->toDateString()])
                ->sum('total_amount');

            $expenses = Expense::whereBetween('expense_date', [$startDate->toDateString(), $endDate->toDateString()])
                ->get(['id', 'expense_date', 'amount', 'category']);

            $prevExpensesTotal = (float) Expense::whereBetween('expense_date', [$prevStart->toDateString(), $prevEnd->toDateString()])
                ->sum('amount');

            $certificates = Certificate::whereBetween('thorough_examination_date', [$startDate->toDateString(), $endDate->toDateString()])
                ->get(['id', 'customer_id', 'thorough_examination_date', 'equipment_type', 'status']);

            $prevCertificatesCount = Certificate::whereBetween('thorough_examination_date', [$prevStart->toDateString(), $prevEnd->toDateString()])
                ->count();

            $trainingCerts = TrainingCertificate::whereBetween('issue_date', [$startDate->toDateString(), $endDate->toDateString()])
                ->get(['id', 'issue_date', 'status']);

            $prevTrainingCount = TrainingCertificate::whereBetween('issue_date', [$prevStart->toDateString(), $prevEnd->toDateString()])
                ->count();

            $tasks = InspectionTask::whereBetween('scheduled_date', [$startDate->toDateString(), $endDate->toDateString()])
                ->get(['id', 'scheduled_date', 'status']);

            $quotations = Quotation::whereBetween('quotation_date', [$startDate->toDateString(), $endDate->toDateString()])
                ->get(['id', 'quotation_date', 'status', 'total_amount']);

            // 2. Initialize time-series buckets
            $revSeries = array_fill_keys(array_keys($buckets), 0.0);
            $expSeries = array_fill_keys(array_keys($buckets), 0.0);
            $profitSeries = array_fill_keys(array_keys($buckets), 0.0);

            $certSeries = array_fill_keys(array_keys($buckets), 0);
            $trainSeries = array_fill_keys(array_keys($buckets), 0);
            $taskSeries = array_fill_keys(array_keys($buckets), 0);
            $quoteSeries = array_fill_keys(array_keys($buckets), 0);

            foreach ($invoices as $inv) {
                if ($inv->invoice_date) {
                    $k = Carbon::parse($inv->invoice_date)->format($bucketFormat);
                    if (isset($revSeries[$k])) {
                        $revSeries[$k] += (float) $inv->total_amount;
                    }
                }
            }

            foreach ($expenses as $exp) {
                if ($exp->expense_date) {
                    $k = Carbon::parse($exp->expense_date)->format($bucketFormat);
                    if (isset($expSeries[$k])) {
                        $expSeries[$k] += (float) $exp->amount;
                    }
                }
            }

            foreach (array_keys($buckets) as $k) {
                $profitSeries[$k] = round($revSeries[$k] - $expSeries[$k], 2);
                $revSeries[$k] = round($revSeries[$k], 2);
                $expSeries[$k] = round($expSeries[$k], 2);
            }

            foreach ($certificates as $cert) {
                if ($cert->thorough_examination_date) {
                    $k = Carbon::parse($cert->thorough_examination_date)->format($bucketFormat);
                    if (isset($certSeries[$k])) {
                        $certSeries[$k]++;
                    }
                }
            }

            foreach ($trainingCerts as $tc) {
                if ($tc->issue_date) {
                    $k = Carbon::parse($tc->issue_date)->format($bucketFormat);
                    if (isset($trainSeries[$k])) {
                        $trainSeries[$k]++;
                    }
                }
            }

            foreach ($tasks as $t) {
                if ($t->scheduled_date) {
                    $k = Carbon::parse($t->scheduled_date)->format($bucketFormat);
                    if (isset($taskSeries[$k])) {
                        $taskSeries[$k]++;
                    }
                }
            }

            foreach ($quotations as $q) {
                if ($q->quotation_date) {
                    $k = Carbon::parse($q->quotation_date)->format($bucketFormat);
                    if (isset($quoteSeries[$k])) {
                        $quoteSeries[$k]++;
                    }
                }
            }

            // 3. Geometric / Distribution Breakdowns
            $equipmentDist = [
                'crane' => $certificates->where('equipment_type', 'crane')->count(),
                'accessory' => $certificates->where('equipment_type', 'accessory')->count(),
                'general' => $certificates->whereNotIn('equipment_type', ['crane', 'accessory'])->count(),
            ];

            $invoiceStatusDist = [
                'paid' => $invoices->where('payment_status', 'paid')->count(),
                'partial' => $invoices->where('payment_status', 'partial')->count(),
                'unpaid' => $invoices->where('payment_status', 'unpaid')->count(),
            ];

            $taskStatusDist = [
                'scheduled' => $tasks->where('status', 'scheduled')->count(),
                'in_progress' => $tasks->where('status', 'in_progress')->count(),
                'completed' => $tasks->where('status', 'completed')->count(),
                'certified' => $tasks->where('status', 'certified')->count(),
            ];

            // 4. KPIs & Deltas
            $totalRevenue = round((float) $invoices->sum('total_amount'), 2);
            $totalCollected = round((float) $invoices->sum('paid_amount'), 2);
            $totalRemaining = round((float) $invoices->sum('remaining_balance'), 2);
            $totalExpenses = round((float) $expenses->sum('amount'), 2);
            $netProfit = round($totalRevenue - $totalExpenses, 2);

            $calcDelta = static function (float $current, float $previous): ?float {
                if ($previous <= 0) {
                    return $current > 0 ? 100.0 : null;
                }

                return round((($current - $previous) / $previous) * 100, 1);
            };

            // 5. Top 5 Customers in period
            $topCustomers = $invoices
                ->groupBy('customer_id')
                ->map(function ($group) use ($certificates) {
                    $first = $group->first();
                    $custId = $first->customer_id;

                    return [
                        'id' => $custId,
                        'name' => $first->customer?->name ?? '—',
                        'invoices_count' => $group->count(),
                        'total_amount' => round((float) $group->sum('total_amount'), 2),
                        'paid_amount' => round((float) $group->sum('paid_amount'), 2),
                        'certificates_count' => $certificates->where('customer_id', $custId)->count(),
                    ];
                })
                ->sortByDesc('total_amount')
                ->take(5)
                ->values();

            return [
                'kpis' => [
                    'revenue' => $totalRevenue,
                    'revenue_delta' => $calcDelta($totalRevenue, $prevInvoicesTotal),
                    'collected' => $totalCollected,
                    'remaining' => $totalRemaining,
                    'collection_rate' => $totalRevenue > 0 ? round(($totalCollected / $totalRevenue) * 100, 1) : 0,
                    'expenses' => $totalExpenses,
                    'expenses_delta' => $calcDelta($totalExpenses, $prevExpensesTotal),
                    'net_profit' => $netProfit,
                    'certificates_count' => $certificates->count(),
                    'certificates_delta' => $calcDelta((float) $certificates->count(), (float) $prevCertificatesCount),
                    'training_count' => $trainingCerts->count(),
                    'training_delta' => $calcDelta((float) $trainingCerts->count(), (float) $prevTrainingCount),
                    'tasks_count' => $tasks->count(),
                    'quotations_count' => $quotations->count(),
                    'total_customers' => Customer::count(),
                    'due_soon' => Certificate::where('status', 'issued')
                        ->whereBetween('next_examination_due_date', [now(), now()->addDays(30)])
                        ->count(),
                    'pending_requests' => CustomerRequest::where('status', 'pending')->count(),
                ],
                'charts' => [
                    'labels' => array_values($buckets),
                    'financial' => [
                        'revenues' => array_values($revSeries),
                        'expenses' => array_values($expSeries),
                        'profits' => array_values($profitSeries),
                    ],
                    'operations' => [
                        'certificates' => array_values($certSeries),
                        'training' => array_values($trainSeries),
                        'tasks' => array_values($taskSeries),
                        'quotations' => array_values($quoteSeries),
                    ],
                    'equipment_dist' => $equipmentDist,
                    'invoice_status_dist' => $invoiceStatusDist,
                    'task_status_dist' => $taskStatusDist,
                ],
                'top_customers' => $topCustomers,
            ];
        });
    }

    /**
     * @return array<string, string>
     */
    protected function buildMonthBuckets(Carbon $start, Carbon $end, bool $isEn): array
    {
        $arMonths = [
            1 => 'يناير', 2 => 'فبراير', 3 => 'مارس', 4 => 'أبريل',
            5 => 'مايو', 6 => 'يونيو', 7 => 'يوليو', 8 => 'أغسطس',
            9 => 'سبتمبر', 10 => 'أكتوبر', 11 => 'نوفمبر', 12 => 'ديسمبر',
        ];

        $buckets = [];
        $cursor = $start->copy()->startOfMonth();
        while ($cursor->lte($end)) {
            $key = $cursor->format('Y-m');
            $buckets[$key] = $isEn ? $cursor->format('M') : ($arMonths[$cursor->month] ?? $cursor->format('M'));
            $cursor->addMonth();
        }

        return $buckets;
    }

    /**
     * @return array<string, int>
     */
    protected function getStats(): array
    {
        return Cache::remember('safero_dashboard_stats', 300, function () {
            return [
                'total_customers' => Customer::count(),
                'total_certificates' => Certificate::count(),
                'total_inspections' => Inspection::count(),
                'total_invoices' => Invoice::count(),
                'total_quotations' => Quotation::count(),
                'total_customer_requests' => CustomerRequest::count(),
                'total_revenue' => (float) Invoice::sum('total_amount'),
                'total_trainees' => Trainee::count(),
                'total_training_certificates' => TrainingCertificate::count(),
                'valid_certificates' => Certificate::where('status', 'issued')
                    ->where('is_safe_to_operate', true)
                    ->where('next_examination_due_date', '>=', now())
                    ->count(),
                'due_soon' => Certificate::where('status', 'issued')
                    ->whereBetween('next_examination_due_date', [now(), now()->addDays(30)])
                    ->count(),
            ];
        });
    }

    /**
     * @param  array<string, int>  $stats
     * @return array<int, array<string, mixed>>
     */
    protected function getModulesList(array $stats): array
    {
        return [
            [
                'id' => 'start_inspection',
                'name' => 'بدء فحص ميداني',
                'name_en' => 'Start Inspection',
                'description' => 'بدء فحص وتعبئة شيك ليست المعدات من الموبايل وإنشاء الشهادة تلقائياً',
                'icon' => 'clipboard-document-check',
                'color' => '#006837',
                'bg_light' => '#E8F7EC',
                'route' => route('inspections.start'),
                'count' => $stats['total_inspections'],
                'count_label' => 'فحص',
                'active' => true,
                'category' => 'actions',
            ],
            [
                'id' => 'invoices',
                'name' => 'الفواتير والحسابات',
                'name_en' => 'Invoices & Billing',
                'description' => 'إصدار فواتير الفحص للعملاء وتحديد الأسعار والخصومات والمدفوع والمتبقي',
                'icon' => 'currency-dollar',
                'color' => '#0E4DA4',
                'bg_light' => '#E6F2FF',
                'route' => route('invoices.index'),
                'count' => $stats['total_invoices'],
                'count_label' => 'فاتورة',
                'active' => true,
                'category' => 'financial',
            ],
            [
                'id' => 'profit_reports',
                'name' => 'تقرير وفهم الأرباح',
                'name_en' => 'Profit Analytics',
                'description' => 'مؤشرات الأداء المالي، الإيرادات المحصلة، المستحقات المعلقة، وتحليلات الفحص',
                'icon' => 'chart-bar',
                'color' => '#16a34a',
                'bg_light' => '#ecfdf5',
                'route' => route('reports.index'),
                'count' => null,
                'count_label' => 'تقارير فورية',
                'active' => true,
                'category' => 'analytics',
            ],
            [
                'id' => 'training_certificates',
                'name' => 'شهادات التدريب',
                'name_en' => 'Training Certs',
                'description' => 'إصدار شهادات الدورات التدريبية المعتمدة للمتدربين مع كود QR مخصص',
                'icon' => 'academic-cap',
                'color' => '#006837',
                'bg_light' => '#E8F7EC',
                'route' => route('training-certificates.index'),
                'count' => $stats['total_training_certificates'],
                'count_label' => 'شهادة',
                'active' => true,
                'category' => 'training',
            ],
            [
                'id' => 'trainees',
                'name' => 'سجل المتدربين',
                'name_en' => 'Trainees CRM',
                'description' => 'قاعدة بيانات المتدربين والجهات التابعين لها وسجل الدورات',
                'icon' => 'user-group',
                'color' => '#0E4DA4',
                'bg_light' => '#E6F2FF',
                'route' => route('trainees.index'),
                'count' => $stats['total_trainees'],
                'count_label' => 'متدرب',
                'active' => true,
                'category' => 'crm',
            ],
            [
                'id' => 'certificates',
                'name' => 'شهادات الفحص والمعايرة',
                'name_en' => 'Inspection Certs',
                'description' => 'تقارير فحص معدات الرفع ومطابقة معايير LOLER و ISO المعتمدة',
                'icon' => 'document-check',
                'color' => '#0E4DA4',
                'bg_light' => '#E6F2FF',
                'route' => route('certificates.index'),
                'count' => $stats['total_certificates'],
                'count_label' => 'شهادة',
                'active' => true,
                'category' => 'inspection',
            ],
            [
                'id' => 'customers',
                'name' => 'إدارة العملاء',
                'name_en' => 'Customers CRM',
                'description' => 'سجل الشركات والمصانع والموانئ ومواقع الفحص والاتصال',
                'icon' => 'users',
                'color' => '#22A447',
                'bg_light' => '#E8F7EC',
                'route' => route('customers.index'),
                'count' => $stats['total_customers'],
                'count_label' => 'عميل',
                'active' => true,
                'category' => 'crm',
            ],
            [
                'id' => 'new_training',
                'name' => 'إصدار شهادة تدريب',
                'name_en' => 'New Training',
                'description' => 'إصدار شهادة إتمام دورة تدريبية جديدة فوراً',
                'icon' => 'plus-circle',
                'color' => '#006837',
                'bg_light' => '#E8F7EC',
                'route' => route('training-certificates.create'),
                'count' => null,
                'count_label' => 'جديد',
                'active' => true,
                'category' => 'actions',
            ],
            [
                'id' => 'new_certificate',
                'name' => 'إصدار شهادة فحص',
                'name_en' => 'New Inspection',
                'description' => 'إدخال فحص معدة جديد وتوليد الـ PDF والأختام فوراً',
                'icon' => 'plus-circle',
                'color' => '#0E4DA4',
                'bg_light' => '#E6F2FF',
                'route' => route('certificates.create'),
                'count' => null,
                'count_label' => 'جديد',
                'active' => true,
                'category' => 'actions',
            ],
            [
                'id' => 'verify',
                'name' => 'أداة التحقق',
                'name_en' => 'Verify Tool',
                'description' => 'بوابة فحص ومطابقة صحة الشهادات وأكواد QR الرسمية',
                'icon' => 'shield-check',
                'color' => '#22A447',
                'bg_light' => '#E8F7EC',
                'route' => route('certificates.verify.lookup'),
                'count' => null,
                'count_label' => 'أداة فورية',
                'active' => true,
                'category' => 'tools',
            ],
            [
                'id' => 'dashboard_stats',
                'name' => 'لوحة الإحصائيات',
                'name_en' => 'Analytics',
                'description' => 'مؤشرات الأداء التشغيلية ومواعيد انتهاء الشهادات',
                'icon' => 'chart-pie',
                'color' => '#d97706',
                'bg_light' => '#fffbeb',
                'route' => route('dashboard'),
                'count' => null,
                'count_label' => 'تقارير',
                'active' => true,
                'category' => 'tools',
            ],
            [
                'id' => 'environmental',
                'name' => 'الدراسات البيئية',
                'name_en' => 'Environmental',
                'description' => 'حساب البصمة الكربونية وخدمات الحياد والاستدامة',
                'icon' => 'leaf',
                'color' => '#16a34a',
                'bg_light' => '#ecfdf5',
                'route' => 'javascript:void(0)',
                'count' => 'قريباً',
                'count_label' => '',
                'active' => false,
                'category' => 'future',
            ],
            [
                'id' => 'consultations',
                'name' => 'الاستشارات الهندسية',
                'name_en' => 'Consultations',
                'description' => 'تقييم السلامة وبناء القدرات المهنية المعتمدة',
                'icon' => 'academic-cap',
                'color' => '#d97706',
                'bg_light' => '#fffbeb',
                'route' => 'javascript:void(0)',
                'count' => 'قريباً',
                'count_label' => '',
                'active' => false,
                'category' => 'future',
            ],
            [
                'id' => 'studio',
                'name' => 'استوديو الشهادات',
                'name_en' => 'Cert Studio',
                'description' => 'تخصيص قوالب الشهادات والشورت كود ورموز QR',
                'icon' => 'document-check',
                'color' => '#c026d3',
                'bg_light' => '#fdf4ff',
                'route' => 'javascript:void(0)',
                'count' => 'قريباً',
                'count_label' => '',
                'active' => false,
                'category' => 'future',
            ],
            [
                'id' => 'settings',
                'name' => 'إعدادات النظام',
                'name_en' => 'Settings',
                'description' => 'إعدادات السيرفر والربط بموقع الشركة وتراخيص النظام',
                'icon' => 'cog',
                'color' => '#475569',
                'bg_light' => '#f1f5f9',
                'route' => 'javascript:void(0)',
                'count' => 'الإعدادات',
                'count_label' => '',
                'active' => false,
                'category' => 'system',
            ],
        ];
    }
}
