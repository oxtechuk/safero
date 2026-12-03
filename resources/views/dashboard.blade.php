@extends('layouts.app')

@section('title', __('التقارير ولوحة المؤشرات'))

@section('content')
@php
    $kpis = $analytics['kpis'];
    $charts = $analytics['charts'];
    $topCustomers = $analytics['top_customers'];
    $currency = setting('app_currency', 'EGP');

    $chartPayload = [
        'labels' => $charts['labels'],
        'financial' => $charts['financial'],
        'operations' => $charts['operations'],
        'equipment' => [
            'labels' => [__('أوناش (Crane)'), __('مهمات رفع (Accessory)'), __('معدات عامة (General)')],
            'data' => [
                $charts['equipment_dist']['crane'] ?? 0,
                $charts['equipment_dist']['accessory'] ?? 0,
                $charts['equipment_dist']['general'] ?? 0,
            ],
        ],
        'invoiceStatus' => [
            'labels' => [__('مدفوع بالكامل'), __('سداد جزئي'), __('معلق / غير مدفوع')],
            'data' => [
                $charts['invoice_status_dist']['paid'] ?? 0,
                $charts['invoice_status_dist']['partial'] ?? 0,
                $charts['invoice_status_dist']['unpaid'] ?? 0,
            ],
        ],
        'taskStatus' => [
            'labels' => [__('مجدولة'), __('قيد الفحص'), __('مكتملة'), __('معتمدة')],
            'data' => [
                $charts['task_status_dist']['scheduled'] ?? 0,
                $charts['task_status_dist']['in_progress'] ?? 0,
                $charts['task_status_dist']['completed'] ?? 0,
                $charts['task_status_dist']['certified'] ?? 0,
            ],
        ],
        'i18n' => [
            'revenue' => __('الإيرادات'),
            'expenses' => __('المصروفات'),
            'profit' => __('صافي الربح'),
            'certificates' => __('شهادات الفحص'),
            'training' => __('شهادات التدريب'),
            'tasks' => __('مهام الفحص'),
            'quotations' => __('عروض الأسعار'),
        ],
    ];
@endphp

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6 pb-10">

    <!-- 1. Executive Header + Timeframe Filter Bar -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-2xs p-4 sm:p-5 space-y-4">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 border-b border-slate-100 pb-4">
            <div class="flex items-center gap-3">
                <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-[#0E4DA4] to-[#083370] text-white flex items-center justify-center shadow-sm shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                </div>
                <div>
                    <h1 class="text-lg sm:text-xl font-black text-slate-900">{{ __('التقارير التحليلية ولوحة المؤشرات') }}</h1>
                    <p class="text-xs text-slate-500">{{ __('متابعة الإيرادات والمصروفات والشهادات والأداء التشغيلي عبر رسوم بيانية تفاعلية') }}</p>
                </div>
            </div>

            <div class="flex items-center gap-2 flex-wrap print:hidden">
                <a href="{{ route('certificates.create') }}"
                   class="px-3.5 py-2 rounded-xl bg-[#0E4DA4] hover:bg-[#0a3a7d] text-white text-xs font-bold shadow-xs transition flex items-center gap-1.5">
                    <span>+ {{ __('شهادة فحص جديدة') }}</span>
                </a>
                <a href="{{ route('invoices.create') }}"
                   class="px-3.5 py-2 rounded-xl bg-[#006837] hover:bg-[#00522c] text-white text-xs font-bold shadow-xs transition flex items-center gap-1.5">
                    <span>+ {{ __('فاتورة جديدة') }}</span>
                </a>
                <button type="button" onclick="window.print()"
                        class="px-3.5 py-2 rounded-xl border border-slate-200 bg-slate-50 hover:bg-slate-100 text-slate-700 text-xs font-bold transition flex items-center gap-1.5">
                    <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                    <span>{{ __('طباعة التقرير') }}</span>
                </button>
            </div>
        </div>

        <!-- Timeframe Selector Form (Year / Half Year / Month) -->
        <form method="GET" action="{{ route('dashboard') }}" class="flex flex-wrap items-center justify-between gap-3 bg-slate-50/80 rounded-xl p-3 border border-slate-200/80 print:hidden">
            <div class="flex flex-wrap items-center gap-2">
                <span class="text-xs font-extrabold text-slate-700 ml-1">{{ __('نطاق التقرير:') }}</span>
                <button type="submit" name="period" value="year"
                        class="px-3.5 py-1.5 rounded-lg text-xs font-bold transition {{ $period === 'year' ? 'bg-[#0E4DA4] text-white shadow-xs' : 'bg-white text-slate-700 border border-slate-200 hover:bg-slate-100' }}">
                    {{ __('سنوي (12 شهر)') }}
                </button>
                <button type="submit" name="period" value="half_year"
                        class="px-3.5 py-1.5 rounded-lg text-xs font-bold transition {{ $period === 'half_year' ? 'bg-[#0E4DA4] text-white shadow-xs' : 'bg-white text-slate-700 border border-slate-200 hover:bg-slate-100' }}">
                    {{ __('نصف سنوي (6 شهور)') }}
                </button>
                <button type="submit" name="period" value="month"
                        class="px-3.5 py-1.5 rounded-lg text-xs font-bold transition {{ $period === 'month' ? 'bg-[#0E4DA4] text-white shadow-xs' : 'bg-white text-slate-700 border border-slate-200 hover:bg-slate-100' }}">
                    {{ __('شهري (يومي)') }}
                </button>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                @if($period === 'month')
                    <label for="dash_month" class="text-xs font-bold text-slate-600">{{ __('الشهر:') }}</label>
                    <input type="month" id="dash_month" name="month" value="{{ $selectedMonth }}"
                           onchange="this.form.submit()"
                           class="px-3 py-1.5 rounded-lg border border-slate-300 bg-white text-xs font-bold text-slate-800 font-en outline-none focus:border-[#0E4DA4]">
                @elseif($period === 'half_year')
                    <label for="dash_half" class="text-xs font-bold text-slate-600">{{ __('النصف:') }}</label>
                    <select id="dash_half" name="half" onchange="this.form.submit()"
                            class="px-3 py-1.5 rounded-lg border border-slate-300 bg-white text-xs font-bold text-slate-800 outline-none focus:border-[#0E4DA4]">
                        <option value="1" @selected($selectedHalf === 1)>{{ __('النصف الأول (يناير - يونيو)') }}</option>
                        <option value="2" @selected($selectedHalf === 2)>{{ __('النصف الثاني (يوليو - ديسمبر)') }}</option>
                    </select>
                    <select name="year" onchange="this.form.submit()"
                            class="px-3 py-1.5 rounded-lg border border-slate-300 bg-white text-xs font-bold text-slate-800 font-en outline-none focus:border-[#0E4DA4]">
                        @foreach($availableYears as $yr)
                            <option value="{{ $yr }}" @selected($selectedYear === $yr)>{{ $yr }}</option>
                        @endforeach
                    </select>
                @else
                    <label for="dash_year" class="text-xs font-bold text-slate-600">{{ __('السنة:') }}</label>
                    <select id="dash_year" name="year" onchange="this.form.submit()"
                            class="px-3 py-1.5 rounded-lg border border-slate-300 bg-white text-xs font-bold text-slate-800 font-en outline-none focus:border-[#0E4DA4]">
                        @foreach($availableYears as $yr)
                            <option value="{{ $yr }}" @selected($selectedYear === $yr)>{{ $yr }}</option>
                        @endforeach
                    </select>
                @endif
            </div>
        </form>
    </div>

    <!-- 2. Executive KPI Cards with Period Delta Badges -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Revenue -->
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-2xs space-y-2 relative overflow-hidden">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-slate-500">{{ __('إجمالي الإيرادات') }}</span>
                @if(!is_null($kpis['revenue_delta']))
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold font-en {{ $kpis['revenue_delta'] >= 0 ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }}">
                        {{ $kpis['revenue_delta'] >= 0 ? '+' : '' }}{{ $kpis['revenue_delta'] }}%
                    </span>
                @endif
            </div>
            <div class="text-2xl font-black text-[#0E4DA4] font-en">
                {{ number_format($kpis['revenue'], 2) }} <span class="text-xs font-bold text-slate-400">{{ $currency }}</span>
            </div>
            <div class="flex items-center justify-between text-[11px] text-slate-500 pt-1 border-t border-slate-100">
                <span>{{ __('المحصل فعلياً:') }} <strong class="text-emerald-700 font-en">{{ number_format($kpis['collected'], 2) }}</strong></span>
                <span class="font-bold text-slate-700 font-en">{{ $kpis['collection_rate'] }}%</span>
            </div>
        </div>

        <!-- Expenses & Net Profit -->
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-2xs space-y-2">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-slate-500">{{ __('صافي الربح') }}</span>
                @if(!is_null($kpis['expenses_delta']))
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold font-en {{ $kpis['expenses_delta'] <= 0 ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                        {{ __('مصروفات:') }} {{ $kpis['expenses_delta'] >= 0 ? '+' : '' }}{{ $kpis['expenses_delta'] }}%
                    </span>
                @endif
            </div>
            <div class="text-2xl font-black font-en {{ $kpis['net_profit'] >= 0 ? 'text-[#006837]' : 'text-rose-600' }}">
                {{ number_format($kpis['net_profit'], 2) }} <span class="text-xs font-bold text-slate-400">{{ $currency }}</span>
            </div>
            <div class="flex items-center justify-between text-[11px] text-slate-500 pt-1 border-t border-slate-100">
                <span>{{ __('المصروفات:') }} <strong class="text-rose-600 font-en">{{ number_format($kpis['expenses'], 2) }}</strong></span>
                <span>{{ __('المتبقي:') }} <strong class="text-amber-700 font-en">{{ number_format($kpis['remaining'], 2) }}</strong></span>
            </div>
        </div>

        <!-- Certificates Productivity -->
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-2xs space-y-2">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-slate-500">{{ __('الشهادات الصادرة') }}</span>
                @if(!is_null($kpis['certificates_delta']))
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold font-en {{ $kpis['certificates_delta'] >= 0 ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }}">
                        {{ $kpis['certificates_delta'] >= 0 ? '+' : '' }}{{ $kpis['certificates_delta'] }}%
                    </span>
                @endif
            </div>
            <div class="text-2xl font-black text-slate-900 font-en">
                {{ $kpis['certificates_count'] + $kpis['training_count'] }}
                <span class="text-xs font-bold text-slate-400">{{ __('شهادة') }}</span>
            </div>
            <div class="flex items-center justify-between text-[11px] text-slate-500 pt-1 border-t border-slate-100">
                <span>{{ __('فحص:') }} <strong class="text-[#0E4DA4] font-en">{{ $kpis['certificates_count'] }}</strong></span>
                <span>{{ __('تدريب:') }} <strong class="text-[#006837] font-en">{{ $kpis['training_count'] }}</strong></span>
            </div>
        </div>

        <!-- Operations & Alerts -->
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-2xs space-y-2">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-slate-500">{{ __('المهام والتنبيهات') }}</span>
                @if($kpis['due_soon'] > 0)
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold bg-amber-100 text-amber-800">
                        {{ $kpis['due_soon'] }} {{ __('تنتهي قريباً') }}
                    </span>
                @endif
            </div>
            <div class="text-2xl font-black text-slate-900 font-en">
                {{ $kpis['tasks_count'] }}
                <span class="text-xs font-bold text-slate-400">{{ __('مهمة فحص') }}</span>
            </div>
            <div class="flex items-center justify-between text-[11px] text-slate-500 pt-1 border-t border-slate-100">
                <span>{{ __('عروض أسعار:') }} <strong class="text-slate-800 font-en">{{ $kpis['quotations_count'] }}</strong></span>
                <span>{{ __('طلبات معلقة:') }} <strong class="text-purple-700 font-en">{{ $kpis['pending_requests'] }}</strong></span>
            </div>
        </div>
    </div>

    <!-- 3. Primary Charts Row: Curves (Line/Area) + Grouped Bars -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
        <!-- Financial Curves Chart -->
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-2xs space-y-3">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-sm font-extrabold text-slate-900">{{ __('منحنى الأداء المالي (الإيرادات والمصروفات والربح)') }}</h2>
                    <p class="text-[11px] text-slate-500">{{ __('مقارنة التدفقات المالية عبر الفترة المحددة') }}</p>
                </div>
                <span class="px-2.5 py-1 rounded-lg bg-blue-50 text-[#0E4DA4] text-[10px] font-bold font-en">Line / Area</span>
            </div>
            <div class="h-72 relative">
                <canvas id="financialLineChart"></canvas>
            </div>
        </div>

        <!-- Operational Grouped Bar Chart -->
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-2xs space-y-3">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-sm font-extrabold text-slate-900">{{ __('أعمدة الإنتاجية والنشاط التشغيلي') }}</h2>
                    <p class="text-[11px] text-slate-500">{{ __('توزيع الشهادات والمهام وعروض الأسعار') }}</p>
                </div>
                <span class="px-2.5 py-1 rounded-lg bg-emerald-50 text-[#006837] text-[10px] font-bold font-en">Grouped Bar</span>
            </div>
            <div class="h-72 relative">
                <canvas id="operationsBarChart"></canvas>
            </div>
        </div>
    </div>

    <!-- 4. Geometric Distribution Charts Row (Doughnut + Polar Area + Horizontal Bar) -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
        <!-- Doughnut: Equipment Types -->
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-2xs space-y-3">
            <div class="flex items-center justify-between">
                <h2 class="text-sm font-extrabold text-slate-900">{{ __('توزيع أنواع المعدات المفحوصة') }}</h2>
                <span class="text-[10px] font-bold text-slate-400 font-en">Doughnut</span>
            </div>
            <div class="h-60 relative flex items-center justify-center">
                <canvas id="equipmentDoughnutChart"></canvas>
            </div>
        </div>

        <!-- Polar Area: Invoice Collection Status -->
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-2xs space-y-3">
            <div class="flex items-center justify-between">
                <h2 class="text-sm font-extrabold text-slate-900">{{ __('حالة تحصيل الفواتير') }}</h2>
                <span class="text-[10px] font-bold text-slate-400 font-en">Polar Area</span>
            </div>
            <div class="h-60 relative flex items-center justify-center">
                <canvas id="invoicePolarChart"></canvas>
            </div>
        </div>

        <!-- Horizontal Bar: Field Task Statuses -->
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-2xs space-y-3">
            <div class="flex items-center justify-between">
                <h2 class="text-sm font-extrabold text-slate-900">{{ __('حالات مهام الفحص الميداني') }}</h2>
                <span class="text-[10px] font-bold text-slate-400 font-en">Status Bars</span>
            </div>
            <div class="h-60 relative flex items-center justify-center">
                <canvas id="taskStatusBarChart"></canvas>
            </div>
        </div>
    </div>

    <!-- 5. Executive Summary Tables: Top Customers & Expiring Certificates -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
        <!-- Top 5 Customers -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-2xs overflow-hidden">
            <div class="px-5 py-3.5 border-b border-slate-100 flex items-center justify-between">
                <h2 class="text-sm font-extrabold text-slate-900">{{ __('أعلى 5 عملاء خلال الفترة') }}</h2>
                <a href="{{ route('customers.index') }}" class="text-xs font-bold text-[#0E4DA4] hover:underline">{{ __('عرض العملاء') }}</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-xs text-right">
                    <thead class="bg-slate-50 text-slate-500 font-bold border-b border-slate-100">
                        <tr>
                            <th class="px-4 py-2.5">{{ __('العميل') }}</th>
                            <th class="px-4 py-2.5 text-center">{{ __('الشهادات') }}</th>
                            <th class="px-4 py-2.5 text-center">{{ __('الفواتير') }}</th>
                            <th class="px-4 py-2.5 text-left">{{ __('الإجمالي') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($topCustomers as $tc)
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-4 py-2.5 font-bold text-slate-800">
                                    @if($tc['id'])
                                        <a href="{{ route('customers.show', $tc['id']) }}" class="hover:text-[#0E4DA4]">{{ $tc['name'] }}</a>
                                    @else
                                        {{ $tc['name'] }}
                                    @endif
                                </td>
                                <td class="px-4 py-2.5 text-center font-en font-bold text-[#0E4DA4]">{{ $tc['certificates_count'] }}</td>
                                <td class="px-4 py-2.5 text-center font-en text-slate-600">{{ $tc['invoices_count'] }}</td>
                                <td class="px-4 py-2.5 text-left font-en font-extrabold text-[#006837]">{{ number_format($tc['total_amount'], 2) }} {{ $currency }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-8 text-center text-slate-400">{{ __('لا توجد بيانات مالية في هذه الفترة') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Expiring Soon Certificates -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-2xs overflow-hidden">
            <div class="px-5 py-3.5 border-b border-slate-100 flex items-center justify-between">
                <h2 class="text-sm font-extrabold text-slate-900">{{ __('شهادات تنتهي صلاحيتها خلال 30 يوماً') }}</h2>
                <a href="{{ route('certificates.index') }}" class="text-xs font-bold text-[#0E4DA4] hover:underline">{{ __('سجل الشهادات') }}</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-xs text-right">
                    <thead class="bg-slate-50 text-slate-500 font-bold border-b border-slate-100">
                        <tr>
                            <th class="px-4 py-2.5">{{ __('رقم الشهادة') }}</th>
                            <th class="px-4 py-2.5">{{ __('العميل') }}</th>
                            <th class="px-4 py-2.5 text-center">{{ __('تاريخ الانتهاء') }}</th>
                            <th class="px-4 py-2.5 text-left">{{ __('إجراء') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($expiringCertificates as $expCert)
                            <tr class="hover:bg-amber-50/40">
                                <td class="px-4 py-2.5 font-mono font-bold text-[#0E4DA4]">
                                    <a href="{{ route('certificates.show', $expCert) }}" class="hover:underline">{{ $expCert->certificate_number }}</a>
                                </td>
                                <td class="px-4 py-2.5 text-slate-700 font-semibold">{{ $expCert->customer?->name ?? '—' }}</td>
                                <td class="px-4 py-2.5 text-center font-en font-bold text-amber-700">{{ $expCert->next_examination_due_date?->format('Y-m-d') }}</td>
                                <td class="px-4 py-2.5 text-left">
                                    <a href="{{ route('certificates.create', ['renew_from' => $expCert->id]) }}"
                                       class="px-2.5 py-1 rounded-lg bg-amber-100 hover:bg-amber-200 text-amber-900 font-bold text-[10px] transition">
                                        {{ __('تجديد') }}
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-8 text-center text-slate-400">{{ __('لا توجد شهادات قريبة من الانتهاء حالياً') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const payload = @json($chartPayload);
    if (typeof window.Chart === 'undefined') {
        return;
    }

    Chart.defaults.font.family = "'Cairo', 'Poppins', sans-serif";
    Chart.defaults.color = '#475569';

    // 1. Financial Line / Area Chart
    const finCtx = document.getElementById('financialLineChart');
    if (finCtx) {
        new Chart(finCtx, {
            type: 'line',
            data: {
                labels: payload.labels,
                datasets: [
                    {
                        label: payload.i18n.revenue,
                        data: payload.financial.revenues,
                        borderColor: '#0E4DA4',
                        backgroundColor: 'rgba(14, 77, 164, 0.12)',
                        borderWidth: 2.5,
                        tension: 0.35,
                        fill: true,
                        pointRadius: 3,
                    },
                    {
                        label: payload.i18n.expenses,
                        data: payload.financial.expenses,
                        borderColor: '#E11D48',
                        backgroundColor: 'rgba(225, 29, 72, 0.08)',
                        borderWidth: 2,
                        tension: 0.35,
                        fill: true,
                        pointRadius: 3,
                    },
                    {
                        label: payload.i18n.profit,
                        data: payload.financial.profits,
                        borderColor: '#006837',
                        backgroundColor: 'rgba(0, 104, 55, 0.10)',
                        borderWidth: 2.5,
                        tension: 0.35,
                        fill: false,
                        borderDash: [5, 4],
                        pointRadius: 3,
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                plugins: { legend: { position: 'bottom', labels: { boxWidth: 12, font: { size: 11, weight: 'bold' } } } },
                scales: {
                    y: { beginAtZero: true, grid: { color: '#F1F5F9' } },
                    x: { grid: { display: false } }
                }
            }
        });
    }

    // 2. Operational Grouped Bar Chart
    const opCtx = document.getElementById('operationsBarChart');
    if (opCtx) {
        new Chart(opCtx, {
            type: 'bar',
            data: {
                labels: payload.labels,
                datasets: [
                    { label: payload.i18n.certificates, data: payload.operations.certificates, backgroundColor: '#0E4DA4', borderRadius: 6 },
                    { label: payload.i18n.training, data: payload.operations.training, backgroundColor: '#006837', borderRadius: 6 },
                    { label: payload.i18n.tasks, data: payload.operations.tasks, backgroundColor: '#F59E0B', borderRadius: 6 },
                    { label: payload.i18n.quotations, data: payload.operations.quotations, backgroundColor: '#7C3AED', borderRadius: 6 }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { position: 'bottom', labels: { boxWidth: 12, font: { size: 11, weight: 'bold' } } } },
                scales: {
                    y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: '#F1F5F9' } },
                    x: { grid: { display: false } }
                }
            }
        });
    }

    // 3. Equipment Doughnut Chart
    const eqCtx = document.getElementById('equipmentDoughnutChart');
    if (eqCtx) {
        new Chart(eqCtx, {
            type: 'doughnut',
            data: {
                labels: payload.equipment.labels,
                datasets: [{
                    data: payload.equipment.data,
                    backgroundColor: ['#0E4DA4', '#006837', '#F59E0B'],
                    borderWidth: 2,
                    borderColor: '#FFFFFF'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '62%',
                plugins: { legend: { position: 'bottom', labels: { boxWidth: 12, font: { size: 11, weight: 'bold' } } } }
            }
        });
    }

    // 4. Invoice Collection Polar Area Chart
    const invCtx = document.getElementById('invoicePolarChart');
    if (invCtx) {
        new Chart(invCtx, {
            type: 'polarArea',
            data: {
                labels: payload.invoiceStatus.labels,
                datasets: [{
                    data: payload.invoiceStatus.data,
                    backgroundColor: ['rgba(0, 104, 55, 0.78)', 'rgba(245, 158, 11, 0.78)', 'rgba(225, 29, 72, 0.78)'],
                    borderWidth: 1.5,
                    borderColor: '#FFFFFF'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { position: 'bottom', labels: { boxWidth: 12, font: { size: 11, weight: 'bold' } } } }
            }
        });
    }

    // 5. Task Status Horizontal Bar Chart
    const taskCtx = document.getElementById('taskStatusBarChart');
    if (taskCtx) {
        new Chart(taskCtx, {
            type: 'bar',
            data: {
                labels: payload.taskStatus.labels,
                datasets: [{
                    data: payload.taskStatus.data,
                    backgroundColor: ['#3B82F6', '#F59E0B', '#10B981', '#7C3AED'],
                    borderRadius: 6
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    x: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: '#F1F5F9' } },
                    y: { grid: { display: false } }
                }
            }
        });
    }
});
</script>
@endsection
