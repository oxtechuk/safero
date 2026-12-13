@extends('layouts.app')

@section('title', __('ملف العميل الشامل') . ' - ' . $customer->name)

@section('content')
<div x-data="{ tab: 'overview' }" class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8 py-4 space-y-5">

    <!-- ================= 1. TOP BREADCRUMB & QUICK ACTIONS ================= -->
    <div class="bg-white rounded-xl border border-slate-200 p-4 sm:p-5 shadow-2xs flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div class="flex items-start gap-3">
            <a href="{{ route('customers.index') }}" class="p-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-600 transition shrink-0">
                <svg class="w-4 h-4 rtl:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </a>
            <div>
                <div class="flex items-center gap-2 text-xs text-slate-400">
                    <a href="{{ route('customers.index') }}" class="hover:text-[#0E4DA4]">{{ __('دليل العملاء') }}</a>
                    <span>/</span>
                    <span class="font-mono text-slate-500">#{{ $customer->id }}</span>
                    <span>&bull;</span>
                    <span>{{ __('تاريخ التسجيل:') }} <strong class="font-mono text-slate-600">{{ $customer->created_at?->format('Y-m-d') }}</strong></span>
                </div>
                <h1 class="text-lg sm:text-2xl font-black text-slate-900 mt-0.5">{{ $customer->name }}</h1>
                <div class="flex items-center gap-3 text-xs text-slate-500 mt-1 flex-wrap">
                    @if($customer->contact_person)
                        <span>{{ __('المسؤول:') }} <strong class="text-slate-800">{{ $customer->contact_person }}</strong></span>
                    @endif
                    @if($customer->phone)
                        <span class="font-mono" dir="ltr">{{ $customer->phone }}</span>
                    @endif
                    @if($customer->tax_id)
                        <span class="font-mono">{{ __('ضريبي:') }} {{ $customer->tax_id }}</span>
                    @endif
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="flex items-center gap-2 flex-wrap">
            <a href="{{ route('customer-requests.create', ['customer_id' => $customer->id]) }}"
               class="px-3 py-1.5 rounded-lg bg-amber-600 hover:bg-amber-700 text-white font-bold text-xs shadow-xs transition">
                {{ __('+ طلب عميل') }}
            </a>
            <a href="{{ route('quotations.create', ['customer_id' => $customer->id]) }}"
               class="px-3 py-1.5 rounded-lg bg-[#0E4DA4] hover:bg-[#0a3a7d] text-white font-bold text-xs shadow-xs transition">
                {{ __('+ عرض سعر') }}
            </a>
            <a href="{{ route('inspections.start', ['customer_id' => $customer->id]) }}"
               class="px-3 py-1.5 rounded-lg bg-[#006837] hover:bg-[#00522c] text-white font-bold text-xs shadow-xs transition">
                {{ __('+ بدء فحص') }}
            </a>
            <a href="{{ route('invoices.create', ['customer_id' => $customer->id]) }}"
               class="px-3 py-1.5 rounded-lg bg-[#0E4DA4] hover:bg-[#0a3a7d] text-white font-bold text-xs shadow-xs transition">
                {{ __('+ إنشاء فاتورة') }}
            </a>
            <a href="{{ route('customers.edit', $customer) }}"
               class="px-3 py-1.5 rounded-lg border border-slate-200 hover:bg-slate-50 text-slate-700 font-bold text-xs transition">
                {{ __('تعديل') }}
            </a>
            @if(auth()->user()?->hasPermissionTo('customers.delete'))
                <form action="{{ route('customers.destroy', $customer) }}" method="POST" class="inline" onsubmit="return confirm('{{ __('هل أنت متأكد من حذف هذا العميل؟') }}');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-3 py-1.5 rounded-lg border border-red-200 bg-red-50 hover:bg-red-600 text-red-600 hover:text-white font-bold text-xs transition cursor-pointer">
                        {{ __('حذف') }}
                    </button>
                </form>
            @endif
        </div>
    </div>

    <!-- ================= 2. ODOO-STYLE SMART KPI CARDS ================= -->
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
        <!-- Total Invoiced -->
        <button type="button" @click="tab = 'invoices'" class="text-start bg-white rounded-xl border border-slate-200 p-3.5 hover:border-[#0E4DA4] transition shadow-2xs cursor-pointer">
            <span class="text-[11px] font-bold text-slate-400 block">{{ __('إجمالي الفواتير') }}</span>
            <span class="text-base sm:text-lg font-black font-mono text-slate-900 block mt-0.5">{{ number_format($summary['total_invoiced'], 2) }}</span>
            <span class="text-[10px] text-slate-500">{{ $summary['invoices_count'] }} {{ __('فاتورة') }}</span>
        </button>

        <!-- Paid -->
        <button type="button" @click="tab = 'invoices'" class="text-start bg-white rounded-xl border border-slate-200 p-3.5 hover:border-emerald-500 transition shadow-2xs cursor-pointer">
            <span class="text-[11px] font-bold text-emerald-600 block">{{ __('إجمالي المدفوع') }}</span>
            <span class="text-base sm:text-lg font-black font-mono text-emerald-700 block mt-0.5">{{ number_format($summary['total_paid'], 2) }}</span>
            <span class="text-[10px] text-emerald-600">{{ __('محصّل فعلياً') }}</span>
        </button>

        <!-- Balance Due -->
        <button type="button" @click="tab = 'invoices'" class="text-start bg-white rounded-xl border border-slate-200 p-3.5 hover:border-rose-500 transition shadow-2xs cursor-pointer">
            <span class="text-[11px] font-bold {{ $summary['total_due'] > 0 ? 'text-rose-600' : 'text-slate-400' }} block">{{ __('المتبقي المستحق') }}</span>
            <span class="text-base sm:text-lg font-black font-mono {{ $summary['total_due'] > 0 ? 'text-rose-700' : 'text-slate-700' }} block mt-0.5">{{ number_format($summary['total_due'], 2) }}</span>
            <span class="text-[10px] text-slate-400">{{ __('رصيد مفتوح') }}</span>
        </button>

        <!-- Active Projects / Work Orders -->
        <button type="button" @click="tab = 'projects'" class="text-start bg-white rounded-xl border border-slate-200 p-3.5 hover:border-blue-500 transition shadow-2xs cursor-pointer">
            <span class="text-[11px] font-bold text-blue-600 block">{{ __('المشاريع وأوامر الشغل') }}</span>
            <span class="text-base sm:text-lg font-black font-mono text-blue-700 block mt-0.5">{{ $summary['active_projects'] }} / {{ $summary['total_projects'] }}</span>
            <span class="text-[10px] text-slate-500">{{ __('شغال حالياً / إجمالي') }}</span>
        </button>

        <!-- Inspections & Certificates -->
        <button type="button" @click="tab = 'inspections'" class="text-start bg-white rounded-xl border border-slate-200 p-3.5 hover:border-blue-500 transition shadow-2xs cursor-pointer">
            <span class="text-[11px] font-bold text-blue-600 block">{{ __('الفحص والشهادات') }}</span>
            <span class="text-base sm:text-lg font-black font-mono text-blue-700 block mt-0.5">{{ $summary['certificates_count'] }}</span>
            <span class="text-[10px] text-slate-500">{{ $summary['inspections_count'] }} {{ __('فحص ميداني') }}</span>
        </button>

        <!-- Requests & Quotations -->
        <button type="button" @click="tab = 'sales'" class="text-start bg-white rounded-xl border border-slate-200 p-3.5 hover:border-[#0E4DA4] transition shadow-2xs cursor-pointer">
            <span class="text-[11px] font-bold text-[#0E4DA4] block">{{ __('الطلبات وعروض السعر') }}</span>
            <span class="text-base sm:text-lg font-black font-mono text-[#0E4DA4] block mt-0.5">{{ $summary['quotations_count'] }}</span>
            <span class="text-[10px] text-slate-500">{{ $summary['requests_count'] }} {{ __('طلب وارد') }}</span>
        </button>
    </div>

    <!-- ================= 3. NAVIGATION TABS ================= -->
    <div class="bg-white rounded-xl border border-slate-200 p-1.5 shadow-2xs flex items-center gap-1 overflow-x-auto no-scrollbar scrollbar-none flex-nowrap text-xs">
        <button type="button" @click="tab = 'overview'"
                :class="tab === 'overview' ? 'bg-slate-900 text-white font-bold shadow-xs' : 'text-slate-600 hover:bg-slate-100 font-semibold'"
                class="px-3.5 py-2 rounded-lg shrink-0 whitespace-nowrap transition cursor-pointer">
            {{ __('نظرة عامة والخط الزمني') }} ({{ $timeline->count() }})
        </button>
        <button type="button" @click="tab = 'projects'"
                :class="tab === 'projects' ? 'bg-blue-700 text-white font-bold shadow-xs' : 'text-slate-600 hover:bg-slate-100 font-semibold'"
                class="px-3.5 py-2 rounded-lg shrink-0 whitespace-nowrap transition cursor-pointer">
            {{ __('المشاريع الشغالة وأوامر الشغل') }} ({{ $summary['total_projects'] }})
        </button>
        <button type="button" @click="tab = 'inspections'"
                :class="tab === 'inspections' ? 'bg-[#0E4DA4] text-white font-bold shadow-xs' : 'text-slate-600 hover:bg-slate-100 font-semibold'"
                class="px-3.5 py-2 rounded-lg shrink-0 whitespace-nowrap transition cursor-pointer">
            {{ __('الفحص الميداني والشهادات') }} ({{ $summary['inspections_count'] + $summary['certificates_count'] }})
        </button>
        <button type="button" @click="tab = 'invoices'"
                :class="tab === 'invoices' ? 'bg-[#006837] text-white font-bold shadow-xs' : 'text-slate-600 hover:bg-slate-100 font-semibold'"
                class="px-3.5 py-2 rounded-lg shrink-0 whitespace-nowrap transition cursor-pointer">
            {{ __('الفواتير والحسابات') }} ({{ $summary['invoices_count'] }})
        </button>
        <button type="button" @click="tab = 'sales'"
                :class="tab === 'sales' ? 'bg-[#0E4DA4] text-white font-bold shadow-xs' : 'text-slate-600 hover:bg-slate-100 font-semibold'"
                class="px-3.5 py-2 rounded-lg shrink-0 whitespace-nowrap transition cursor-pointer">
            {{ __('الطلبات وعروض الأسعار') }} ({{ $summary['requests_count'] + $summary['quotations_count'] }})
        </button>
        @if(auth()->user()?->isAdmin())
            <button type="button" @click="tab = 'portal'"
                    :class="tab === 'portal' ? 'bg-slate-800 text-white font-bold shadow-xs' : 'text-slate-600 hover:bg-slate-100 font-semibold'"
                    class="px-3.5 py-2 rounded-lg shrink-0 whitespace-nowrap transition cursor-pointer">
                {{ __('بوابة العميل') }}
            </button>
        @endif
    </div>

    <!-- ================= TAB 1: OVERVIEW & UNIFIED TIMELINE ================= -->
    <div x-show="tab === 'overview'" class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
        
        <!-- Left (4 cols): Customer Profile Card -->
        <div class="lg:col-span-4 bg-white rounded-xl border border-slate-200 p-5 shadow-2xs space-y-4 text-xs">
            <h2 class="font-extrabold text-sm text-slate-900 border-b border-slate-100 pb-2">{{ __('بطاقة بيانات العميل') }}</h2>
            <div class="space-y-3">
                <div>
                    <span class="text-slate-400 block">{{ __('الشخص المسؤول') }}</span>
                    <strong class="text-slate-800">{{ $customer->contact_person ?? __('غير محدد') }}</strong>
                </div>
                <div>
                    <span class="text-slate-400 block">{{ __('الهاتف / الواتساب') }}</span>
                    <strong class="font-mono text-slate-800" dir="ltr">{{ $customer->phone ?? __('غير محدد') }}</strong>
                </div>
                <div>
                    <span class="text-slate-400 block">{{ __('البريد الإلكتروني') }}</span>
                    <strong class="font-mono text-slate-800">{{ $customer->email ?? __('غير محدد') }}</strong>
                </div>
                <div>
                    <span class="text-slate-400 block">{{ __('البطاقة الضريبية / السجل') }}</span>
                    <strong class="font-mono text-slate-800">{{ $customer->tax_id ?? __('غير محدد') }}</strong>
                </div>
                <div>
                    <span class="text-slate-400 block">{{ __('العنوان وموقع العمل') }}</span>
                    <strong class="text-slate-800">{{ $customer->address ?? __('غير محدد') }}</strong>
                </div>
                @if($customer->notes)
                    <div class="pt-2 border-t border-slate-100">
                        <span class="text-slate-400 block mb-1">{{ __('ملاحظات') }}</span>
                        <p class="text-slate-700 leading-relaxed">{{ $customer->notes }}</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Right (8 cols): Full Chronological Activity Timeline ("تاريخ كل حاجة") -->
        <div class="lg:col-span-8 bg-white rounded-xl border border-slate-200 p-5 shadow-2xs space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-2.5">
                <div>
                    <h2 class="font-extrabold text-sm text-slate-900">{{ __('السجل الزمني الشامل للعميل (Activity Timeline)') }}</h2>
                    <p class="text-[11px] text-slate-500">{{ __('كافة المعاملات: الطلبات، عروض الأسعار، المشاريع، الفحوصات، الشهادات، والفواتير مرتبة بالتاريخ') }}</p>
                </div>
                <span class="text-xs font-mono font-bold text-slate-400">{{ $timeline->count() }} {{ __('حركة') }}</span>
            </div>

            <div class="divide-y divide-slate-100">
                @forelse($timeline as $event)
                    <div class="py-3 flex items-start justify-between gap-3 text-xs hover:bg-slate-50/70 px-2 rounded-lg transition">
                        <div class="flex items-start gap-3">
                            <div class="text-center shrink-0 w-20 bg-slate-50 border border-slate-200 rounded-lg py-1 px-1.5 font-mono">
                                <span class="block text-[11px] font-black text-slate-800">{{ $event['date'] ? $event['date']->format('Y-m-d') : '-' }}</span>
                                <span class="block text-[9px] text-slate-400">{{ $event['date'] ? $event['date']->format('H:i') : '' }}</span>
                            </div>
                            <div>
                                <div class="flex items-center gap-2 flex-wrap">
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-{{ $event['color'] }}-50 text-{{ $event['color'] }}-700 border border-{{ $event['color'] }}-200">
                                        {{ $event['badge'] }}
                                    </span>
                                    <a href="{{ $event['url'] }}" class="font-mono font-bold text-[#0E4DA4] hover:underline">{{ $event['ref'] }}</a>
                                    <span class="px-1.5 py-0.5 rounded bg-slate-100 text-slate-600 text-[10px] font-semibold">{{ $event['status'] }}</span>
                                </div>
                                <p class="font-bold text-slate-800 mt-1">{{ $event['title'] }}</p>
                                @if(!empty($event['meta']))
                                    <span class="text-[11px] text-slate-500 block">{{ $event['meta'] }}</span>
                                @endif
                            </div>
                        </div>
                        <a href="{{ $event['url'] }}" class="px-2.5 py-1 rounded border border-slate-200 hover:bg-slate-100 text-slate-700 font-bold text-[11px] shrink-0">
                            {{ __('فتح') }}
                        </a>
                    </div>
                @empty
                    <div class="py-10 text-center text-slate-400 text-xs">
                        {{ __('لا توجد حركات مسجلة لهذا العميل حتى الآن.') }}
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- ================= TAB 2: ACTIVE PROJECTS & WORK ORDERS ================= -->
    <div x-show="tab === 'projects'" x-cloak class="bg-white rounded-xl border border-slate-200 shadow-2xs overflow-hidden">
        <div class="p-4 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h3 class="font-bold text-slate-900 text-sm">{{ __('المشاريع الشغالة وأوامر الشغل (Projects & Work Orders)') }}</h3>
                <p class="text-[11px] text-slate-500">{{ __('متابعة مهام الفحص الميداني المجدولة وقيد التنفيذ والمكتملة') }}</p>
            </div>
            <a href="{{ route('tasks.create') }}" class="px-3 py-1.5 rounded-lg bg-blue-700 text-white font-bold text-xs">{{ __('+ أمر شغل جديد') }}</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-right text-xs">
                <thead class="bg-slate-50 text-slate-500 border-b border-slate-200">
                    <tr>
                        <th class="py-2.5 px-4">{{ __('رقم الأمر') }}</th>
                        <th class="py-2.5 px-4">{{ __('المشروع / المعدة') }}</th>
                        <th class="py-2.5 px-4">{{ __('الموقع') }}</th>
                        <th class="py-2.5 px-4">{{ __('التاريخ المجدول') }}</th>
                        <th class="py-2.5 px-4">{{ __('تاريخ الإنشاء') }}</th>
                        <th class="py-2.5 px-4">{{ __('الحالة') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($customer->tasks as $task)
                        <tr class="hover:bg-slate-50">
                            <td class="py-2.5 px-4 font-mono font-bold text-blue-700">{{ $task->task_number ?? ('TASK-' . $task->id) }}</td>
                            <td class="py-2.5 px-4 font-bold text-slate-800">{{ $task->equipment_name ?? $task->title ?? '-' }}</td>
                            <td class="py-2.5 px-4 text-slate-600">{{ $task->location ?? '-' }}</td>
                            <td class="py-2.5 px-4 font-mono text-slate-700">{{ $task->scheduled_date ? \Carbon\Carbon::parse($task->scheduled_date)->format('Y-m-d') : '-' }}</td>
                            <td class="py-2.5 px-4 font-mono text-slate-500">{{ $task->created_at?->format('Y-m-d') }}</td>
                            <td class="py-2.5 px-4">
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $task->status === 'completed' ? 'bg-emerald-100 text-emerald-800' : ($task->status === 'in_progress' ? 'bg-amber-100 text-amber-800' : 'bg-slate-100 text-slate-700') }}">
                                    {{ $task->status }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="py-8 text-center text-slate-400">{{ __('لا توجد مشاريع أو أوامر شغل مسجلة.') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- ================= TAB 3: INSPECTIONS & CERTIFICATES ================= -->
    <div x-show="tab === 'inspections'" x-cloak class="space-y-5">
        <!-- Field Inspections -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-2xs overflow-hidden">
            <div class="p-4 border-b border-slate-100 flex items-center justify-between">
                <h3 class="font-bold text-slate-900 text-sm">{{ __('سجل الفحوصات الميدانية (Field Inspections)') }}</h3>
                <a href="{{ route('inspections.start', ['customer_id' => $customer->id]) }}" class="px-3 py-1.5 rounded-lg bg-[#006837] text-white font-bold text-xs">{{ __('+ بدء فحص ميداني') }}</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-right text-xs">
                    <thead class="bg-slate-50 text-slate-500 border-b border-slate-200">
                        <tr>
                            <th class="py-2.5 px-4">{{ __('رقم الفحص') }}</th>
                            <th class="py-2.5 px-4">{{ __('المعدة') }}</th>
                            <th class="py-2.5 px-4">{{ __('تاريخ الفحص') }}</th>
                            <th class="py-2.5 px-4">{{ __('المفتش') }}</th>
                            <th class="py-2.5 px-4">{{ __('الحالة') }}</th>
                            <th class="py-2.5 px-4 text-center">{{ __('عرض') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($customer->inspections as $insp)
                            <tr class="hover:bg-slate-50">
                                <td class="py-2.5 px-4 font-mono font-bold text-emerald-700">{{ $insp->inspection_number ?? ('INSP-' . $insp->id) }}</td>
                                <td class="py-2.5 px-4 font-bold text-slate-800">{{ $insp->equipment_description ?? $insp->equipment_type }}</td>
                                <td class="py-2.5 px-4 font-mono text-slate-700">{{ $insp->inspection_date ? \Carbon\Carbon::parse($insp->inspection_date)->format('Y-m-d') : $insp->created_at?->format('Y-m-d') }}</td>
                                <td class="py-2.5 px-4 text-slate-600">{{ $insp->inspector?->name ?? '-' }}</td>
                                <td class="py-2.5 px-4"><span class="px-2 py-0.5 rounded bg-slate-100 text-slate-700 text-[10px] font-bold">{{ $insp->status }}</span></td>
                                <td class="py-2.5 px-4 text-center"><a href="{{ route('inspections.show', $insp) }}" class="text-[#0E4DA4] font-bold hover:underline">{{ __('تفاصيل') }}</a></td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="py-6 text-center text-slate-400">{{ __('لا توجد فحوصات ميدانية.') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Certificates -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-2xs overflow-hidden">
            <div class="p-4 border-b border-slate-100 flex items-center justify-between">
                <h3 class="font-bold text-slate-900 text-sm">{{ __('شهادات الفحص المعتمدة (Certificates)') }}</h3>
                <a href="{{ route('certificates.create', ['customer_id' => $customer->id]) }}" class="px-3 py-1.5 rounded-lg bg-[#0E4DA4] text-white font-bold text-xs">{{ __('+ إصدار شهادة') }}</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-right text-xs">
                    <thead class="bg-slate-50 text-slate-500 border-b border-slate-200">
                        <tr>
                            <th class="py-2.5 px-4">{{ __('رقم الشهادة') }}</th>
                            <th class="py-2.5 px-4">{{ __('المعدة والرقم التسلسلي') }}</th>
                            <th class="py-2.5 px-4">{{ __('تاريخ الفحص') }}</th>
                            <th class="py-2.5 px-4">{{ __('انتهاء الصلاحية') }}</th>
                            <th class="py-2.5 px-4">{{ __('النتيجة') }}</th>
                            <th class="py-2.5 px-4 text-center">{{ __('إجراء') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($customer->certificates as $cert)
                            <tr class="hover:bg-slate-50">
                                <td class="py-2.5 px-4 font-mono font-bold text-[#0E4DA4]">
                                    <a href="{{ route('certificates.show', $cert) }}" class="hover:underline">{{ $cert->certificate_number }}</a>
                                </td>
                                <td class="py-2.5 px-4">
                                    <span class="font-bold text-slate-800 block">{{ $cert->equipment_description }}</span>
                                    <span class="text-[10px] font-mono text-slate-400">{{ $cert->equipment_type }} &bull; S/N: {{ $cert->serial_number ?: '-' }}</span>
                                </td>
                                <td class="py-2.5 px-4 font-mono text-slate-700">{{ $cert->thorough_examination_date?->format('Y-m-d') ?? '-' }}</td>
                                <td class="py-2.5 px-4 font-mono text-slate-700">{{ $cert->next_examination_due_date?->format('Y-m-d') ?? '-' }}</td>
                                <td class="py-2.5 px-4">
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $cert->is_safe_to_operate ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-800' }}">
                                        {{ $cert->is_safe_to_operate ? __('صالح للتشغيل') : __('مرفوض / غير صالح') }}
                                    </span>
                                </td>
                                <td class="py-2.5 px-4 text-center">
                                    <a href="{{ route('certificates.show', $cert) }}" class="text-[#0E4DA4] font-bold hover:underline">{{ __('عرض') }}</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="py-6 text-center text-slate-400">{{ __('لا توجد شهادات صادرة.') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- ================= TAB 4: INVOICES & BILLING ================= -->
    <div x-show="tab === 'invoices'" x-cloak class="bg-white rounded-xl border border-slate-200 shadow-2xs overflow-hidden">
        <div class="p-4 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h3 class="font-bold text-slate-900 text-sm">{{ __('سجل الفواتير والتحصيل المالي (Invoices)') }}</h3>
                <p class="text-[11px] text-slate-500">{{ __('تواريخ الإصدار والاستحقاق والمبالغ المدفوعة والمتبقية') }}</p>
            </div>
            <a href="{{ route('invoices.create', ['customer_id' => $customer->id]) }}" class="px-3 py-1.5 rounded-lg bg-[#006837] text-white font-bold text-xs">{{ __('+ فاتورة جديدة') }}</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-right text-xs">
                <thead class="bg-slate-50 text-slate-500 border-b border-slate-200">
                    <tr>
                        <th class="py-2.5 px-4">{{ __('رقم الفاتورة') }}</th>
                        <th class="py-2.5 px-4">{{ __('تاريخ الإصدار') }}</th>
                        <th class="py-2.5 px-4">{{ __('تاريخ الاستحقاق') }}</th>
                        <th class="py-2.5 px-4 font-mono">{{ __('الإجمالي') }}</th>
                        <th class="py-2.5 px-4 font-mono">{{ __('المدفوع') }}</th>
                        <th class="py-2.5 px-4 font-mono">{{ __('المتبقي') }}</th>
                        <th class="py-2.5 px-4">{{ __('الحالة') }}</th>
                        <th class="py-2.5 px-4 text-center">{{ __('عرض') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($customer->invoices as $inv)
                        <tr class="hover:bg-slate-50">
                            <td class="py-2.5 px-4 font-mono font-bold text-[#0E4DA4]">
                                <a href="{{ route('invoices.show', $inv) }}" class="hover:underline">{{ $inv->invoice_number }}</a>
                            </td>
                            <td class="py-2.5 px-4 font-mono text-slate-700">{{ $inv->invoice_date?->format('Y-m-d') ?? '-' }}</td>
                            <td class="py-2.5 px-4 font-mono text-slate-600">{{ $inv->due_date?->format('Y-m-d') ?? '-' }}</td>
                            <td class="py-2.5 px-4 font-mono font-bold text-slate-900">{{ number_format((float) $inv->total_amount, 2) }}</td>
                            <td class="py-2.5 px-4 font-mono font-bold text-emerald-700">{{ number_format((float) $inv->paid_amount, 2) }}</td>
                            <td class="py-2.5 px-4 font-mono font-bold {{ $inv->remaining_balance > 0 ? 'text-rose-700' : 'text-slate-500' }}">{{ number_format((float) $inv->remaining_balance, 2) }}</td>
                            <td class="py-2.5 px-4">
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $inv->payment_status === 'paid' ? 'bg-emerald-100 text-emerald-800' : ($inv->payment_status === 'partial' ? 'bg-amber-100 text-amber-800' : 'bg-rose-100 text-rose-800') }}">
                                    {{ $inv->payment_status === 'paid' ? __('مدفوع') : ($inv->payment_status === 'partial' ? __('جزئي') : __('مستحق')) }}
                                </span>
                            </td>
                            <td class="py-2.5 px-4 text-center"><a href="{{ route('invoices.show', $inv) }}" class="text-[#0E4DA4] font-bold hover:underline">{{ __('عرض / طباعة') }}</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="py-8 text-center text-slate-400">{{ __('لا توجد فواتير صادرة لهذا العميل.') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- ================= TAB 5: REQUESTS & QUOTATIONS ================= -->
    <div x-show="tab === 'sales'" x-cloak class="space-y-5">
        <!-- Customer Requests -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-2xs overflow-hidden">
            <div class="p-4 border-b border-slate-100 flex items-center justify-between">
                <h3 class="font-bold text-slate-900 text-sm">{{ __('طلبات العميل الواردة (Customer Requests)') }}</h3>
                <a href="{{ route('customer-requests.create', ['customer_id' => $customer->id]) }}" class="px-3 py-1.5 rounded-lg bg-amber-600 text-white font-bold text-xs">{{ __('+ طلب عميل') }}</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-right text-xs">
                    <thead class="bg-slate-50 text-slate-500 border-b border-slate-200">
                        <tr>
                            <th class="py-2.5 px-4">{{ __('رقم الطلب') }}</th>
                            <th class="py-2.5 px-4">{{ __('الموضوع') }}</th>
                            <th class="py-2.5 px-4">{{ __('تاريخ الطلب') }}</th>
                            <th class="py-2.5 px-4">{{ __('الحالة') }}</th>
                            <th class="py-2.5 px-4 text-center">{{ __('عرض') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($customer->customerRequests as $req)
                            <tr class="hover:bg-slate-50">
                                <td class="py-2.5 px-4 font-mono font-bold text-amber-700">{{ $req->request_number }}</td>
                                <td class="py-2.5 px-4 font-bold text-slate-800">{{ $req->subject }}</td>
                                <td class="py-2.5 px-4 font-mono text-slate-700">{{ $req->request_date?->format('Y-m-d') ?? '-' }}</td>
                                <td class="py-2.5 px-4"><span class="px-2 py-0.5 rounded bg-slate-100 text-slate-700 text-[10px] font-bold">{{ $req->status }}</span></td>
                                <td class="py-2.5 px-4 text-center"><a href="{{ route('customer-requests.show', $req) }}" class="text-[#0E4DA4] font-bold hover:underline">{{ __('عرض') }}</a></td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="py-6 text-center text-slate-400">{{ __('لا توجد طلبات مسجلة.') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Quotations -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-2xs overflow-hidden">
            <div class="p-4 border-b border-slate-100 flex items-center justify-between">
                <h3 class="font-bold text-slate-900 text-sm">{{ __('عروض الأسعار الصادرة (Quotations)') }}</h3>
                <a href="{{ route('quotations.create', ['customer_id' => $customer->id]) }}" class="px-3 py-1.5 rounded-lg bg-[#0E4DA4] text-white font-bold text-xs">{{ __('+ عرض سعر') }}</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-right text-xs">
                    <thead class="bg-slate-50 text-slate-500 border-b border-slate-200">
                        <tr>
                            <th class="py-2.5 px-4">{{ __('رقم العرض') }}</th>
                            <th class="py-2.5 px-4">{{ __('تاريخ العرض') }}</th>
                            <th class="py-2.5 px-4">{{ __('صالح حتى') }}</th>
                            <th class="py-2.5 px-4 font-mono">{{ __('الإجمالي') }}</th>
                            <th class="py-2.5 px-4">{{ __('الحالة') }}</th>
                            <th class="py-2.5 px-4 text-center">{{ __('عرض') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($customer->quotations as $quote)
                            <tr class="hover:bg-slate-50">
                                <td class="py-2.5 px-4 font-mono font-bold text-[#0E4DA4]">{{ $quote->quotation_number }}</td>
                                <td class="py-2.5 px-4 font-mono text-slate-700">{{ $quote->quotation_date?->format('Y-m-d') ?? '-' }}</td>
                                <td class="py-2.5 px-4 font-mono text-slate-600">{{ $quote->valid_until?->format('Y-m-d') ?? '-' }}</td>
                                <td class="py-2.5 px-4 font-mono font-bold text-slate-900">{{ number_format((float) $quote->total_amount, 2) }} {{ $quote->currency }}</td>
                                <td class="py-2.5 px-4"><span class="px-2 py-0.5 rounded bg-slate-100 text-slate-700 text-[10px] font-bold">{{ $quote->status }}</span></td>
                                <td class="py-2.5 px-4 text-center"><a href="{{ route('quotations.show', $quote) }}" class="text-[#0E4DA4] font-bold hover:underline">{{ __('عرض / واتساب') }}</a></td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="py-6 text-center text-slate-400">{{ __('لا توجد عروض أسعار مسجلة.') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- ================= TAB 6: CUSTOMER PORTAL ACCESS (ADMIN ONLY) ================= -->
    @if(auth()->user()?->isAdmin())
        <div x-show="tab === 'portal'" x-cloak class="bg-white rounded-xl border border-slate-200 shadow-2xs p-6">
            <div class="flex items-center justify-between pb-3 mb-4 border-b border-slate-100 flex-wrap gap-2">
                <div>
                    <h2 class="text-sm font-bold text-slate-900">{{ __('حساب دخول بوابة العميل (Customer Portal Access)') }}</h2>
                    <p class="text-xs text-slate-500">{{ __('إدارة دخول العميل لمشاهدة شهاداته وفواتيره وتحميل الـ PDF') }}</p>
                </div>
                @if($customer->portalUser)
                    <span class="px-3 py-1 rounded-full text-xs font-bold {{ $customer->portalUser->is_active ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-red-50 text-red-700 border border-red-200' }}">
                        {{ $customer->portalUser->is_active ? __('حساب البوابة مفعّل') : __('الحساب موقوف') }}
                    </span>
                @endif
            </div>

            <form action="{{ route('customers.portal_account', $customer) }}" method="POST" class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-xs items-end">
                @csrf
                <div>
                    <label class="block text-slate-600 font-bold mb-1">{{ __('بريد تسجيل الدخول:') }}</label>
                    <input type="email" name="email" value="{{ old('email', $customer->portalUser?->email ?? $customer->email) }}" required
                           class="w-full px-3 py-2 rounded-lg border border-slate-200 focus:border-[#0E4DA4] outline-none font-en text-xs">
                </div>
                <div>
                    <label class="block text-slate-600 font-bold mb-1">{{ $customer->portalUser ? __('تغيير كلمة المرور (اختياري):') : __('تعيين كلمة المرور:') }}</label>
                    <input type="password" name="password" placeholder="{{ $customer->portalUser ? '••••••••' : '6 خانات فأكثر' }}"
                           {{ $customer->portalUser ? '' : 'required' }} minlength="6"
                           class="w-full px-3 py-2 rounded-lg border border-slate-200 focus:border-[#0E4DA4] outline-none font-en text-xs">
                </div>
                <div class="flex items-center gap-3">
                    <label class="inline-flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $customer->portalUser ? $customer->portalUser->is_active : true) ? 'checked' : '' }}
                               class="rounded border-slate-300 text-[#0E4DA4] w-4 h-4">
                        <span class="text-xs font-bold text-slate-700">{{ __('مفعّل') }}</span>
                    </label>
                    <button type="submit" class="px-4 py-2 rounded-lg bg-[#0E4DA4] hover:bg-[#0a3a7d] text-white font-bold text-xs transition ms-auto cursor-pointer">
                        {{ $customer->portalUser ? __('تحديث الحساب') : __('إنشاء وتفعيل') }}
                    </button>
                </div>
            </form>
        </div>
    @endif

    <!-- Linked ISO Records (Submissions & CAPAs) -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-2xs overflow-hidden">
        <div class="p-4 border-b border-slate-100 flex items-center justify-between flex-wrap gap-2">
            <div>
                <h3 class="font-bold text-slate-900 text-sm">{{ __('سجل الأيزو والامتثال المرتبط بالعميل (ISO IMS)') }}</h3>
                <p class="text-[11px] text-slate-500">{{ __('النماذج الرقمية وحالات عدم المطابقة CAPA المرتبطة بهذا العميل') }}</p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('iso.forms') }}" class="px-3 py-1.5 rounded-lg bg-[#0E4DA4] text-white font-bold text-xs">{{ __('+ نموذج رقمي') }}</a>
                <a href="{{ route('iso.audits') }}" class="px-3 py-1.5 rounded-lg bg-[#006837] text-white font-bold text-xs">{{ __('التدقيق و CAPA') }}</a>
            </div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 divide-y md:divide-y-0 md:divide-x md:divide-x-reverse divide-slate-100 text-xs">
            <div class="p-4 space-y-2">
                <h4 class="font-bold text-slate-700">{{ __('النماذج والسجلات الرقمية') }} ({{ $customer->isoSubmissions->count() }})</h4>
                @forelse($customer->isoSubmissions as $sub)
                    <div class="flex items-center justify-between p-2 rounded-lg bg-slate-50 border border-slate-100">
                        <div>
                            <span class="font-mono font-bold text-[#0E4DA4]">{{ $sub->submission_number }}</span>
                            <span class="text-slate-600 block text-[11px]">{{ $sub->template?->title }}</span>
                        </div>
                        <a href="{{ route('iso.submissions.pdf', $sub) }}" target="_blank" class="px-2 py-1 rounded border border-slate-200 bg-white text-[#0E4DA4] font-bold text-[11px]">PDF</a>
                    </div>
                @empty
                    <p class="text-slate-400 text-[11px]">{{ __('لا توجد سجلات أيزو مرتبطة بهذا العميل.') }}</p>
                @endforelse
            </div>
            <div class="p-4 space-y-2">
                <h4 class="font-bold text-slate-700">{{ __('حالات عدم المطابقة (CAPA)') }} ({{ $customer->isoCapas->count() }})</h4>
                @forelse($customer->isoCapas as $capa)
                    <div class="flex items-center justify-between p-2 rounded-lg bg-slate-50 border border-slate-100">
                        <div>
                            <span class="font-mono font-bold text-[#0E4DA4]">{{ $capa->capa_number }}</span>
                            <span class="text-slate-700 font-semibold block text-[11px]">{{ $capa->title }}</span>
                        </div>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $capa->status === 'closed' ? 'bg-emerald-50 text-[#006837]' : 'bg-amber-50 text-amber-800' }}">{{ $capa->status }}</span>
                    </div>
                @empty
                    <p class="text-slate-400 text-[11px]">{{ __('لا توجد حالات CAPA مرتبطة بهذا العميل.') }}</p>
                @endforelse
            </div>
        </div>
    </div>

</div>
@endsection
