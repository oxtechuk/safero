@extends('layouts.portal')

@section('title', 'لوحة متابعة الشهادات والمعدات - ' . $customer->name)

@section('content')
<div class="space-y-6">

    <!-- Welcome Hero Banner -->
    <div class="bg-gradient-to-r from-[#0E4DA4] to-[#0284c7] rounded-2xl p-6 sm:p-8 text-white shadow-md relative overflow-hidden">
        <div class="relative z-10 max-w-2xl">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold bg-white/20 text-white backdrop-blur-sm mb-3">
                <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                {{ __('حساب العميل المعتمد لدى سافيرو') }}
            </span>
            <h1 class="text-xl sm:text-2xl font-black">{{ __('أهلاً بك،') }} {{ $customer->name }}</h1>
            <p class="text-xs sm:text-sm text-blue-100 mt-2 leading-relaxed">
                {{ __('يمكنك من هنا متابعة شهادات الفحص الهندسي الصادرة لكافة معداتك، والاطلاع على نتائج الفحص الفنية، وحالة سريان الشهادات، وتحميل النسخ الرسمية المعتمدة فوراً.') }}
            </p>
        </div>
        
        <div class="absolute -bottom-8 -end-8 w-48 h-48 bg-white/10 rounded-full blur-2xl pointer-events-none"></div>
    </div>

    <!-- KPI Metric Cards Grid -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
        
        <!-- 1. Total Certificates -->
        <a href="{{ route('portal.certificates') }}" class="bg-white rounded-xl border border-slate-200 p-4 shadow-2xs hover:border-[#0E4DA4] hover:shadow-sm transition">
            <div class="flex items-center justify-between mb-2">
                <span class="text-xs font-bold text-slate-500">{{ __('إجمالي المعدات والشهادات') }}</span>
                <span class="p-2 rounded-lg bg-blue-50 text-[#0E4DA4]">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </span>
            </div>
            <span class="text-2xl font-black text-slate-900 font-mono">{{ $totalCertificates }}</span>
            <span class="text-[11px] text-slate-400 block mt-1">{{ __('شهادة فحص مسجلة') }}</span>
        </a>

        <!-- 2. Safe to Operate (Pass) -->
        <a href="{{ route('portal.certificates', ['status' => 'safe']) }}" class="bg-white rounded-xl border border-slate-200 p-4 shadow-2xs hover:border-emerald-500 hover:shadow-sm transition">
            <div class="flex items-center justify-between mb-2">
                <span class="text-xs font-bold text-emerald-800">{{ __('معدات آمنة للتشغيل (Pass)') }}</span>
                <span class="p-2 rounded-lg bg-emerald-50 text-emerald-600">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </span>
            </div>
            <span class="text-2xl font-black text-emerald-600 font-mono">{{ $safeCertificates }}</span>
            <span class="text-[11px] text-slate-400 block mt-1">{{ __('شهادات مطابقة ومعتمدة') }}</span>
        </a>

        <!-- 3. Expiring Soon (< 30 days) -->
        <a href="{{ route('portal.certificates', ['status' => 'expiring']) }}" class="bg-white rounded-xl border border-slate-200 p-4 shadow-2xs hover:border-amber-500 hover:shadow-sm transition">
            <div class="flex items-center justify-between mb-2">
                <span class="text-xs font-bold text-amber-800">{{ __('تنبيه: قاربت على الانتهاء') }}</span>
                <span class="p-2 rounded-lg bg-amber-50 text-amber-600">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </span>
            </div>
            <span class="text-2xl font-black text-amber-600 font-mono">{{ $expiringSoon }}</span>
            <span class="text-[11px] text-amber-700 block mt-1 font-bold">{{ __('خلال أقل من 30 يوماً') }}</span>
        </a>

        <!-- 4. Expired Certificates -->
        <a href="{{ route('portal.certificates', ['status' => 'expired']) }}" class="bg-white rounded-xl border border-slate-200 p-4 shadow-2xs hover:border-red-500 hover:shadow-sm transition">
            <div class="flex items-center justify-between mb-2">
                <span class="text-xs font-bold text-red-800">{{ __('شهادات منتهية الصلاحية') }}</span>
                <span class="p-2 rounded-lg bg-red-50 text-red-600">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                </span>
            </div>
            <span class="text-2xl font-black text-red-600 font-mono">{{ $expiredCount }}</span>
            <span class="text-[11px] text-red-700 block mt-1 font-bold">{{ __('تحتاج إعادة فحص وتجديد') }}</span>
        </a>
    </div>

    <!-- Recent Certificates Table -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-2xs overflow-hidden">
        <div class="p-4 sm:p-5 border-b border-slate-100 flex items-center justify-between flex-wrap gap-2">
            <div>
                <h2 class="text-sm sm:text-base font-bold text-slate-900">{{ __('أحدث شهادات الفحص الصادرة لمعداتك') }}</h2>
                <p class="text-xs text-slate-500">{{ __('بيانات المعدة، نتيجة الفحص، ومدة الصلاحية المتبقية') }}</p>
            </div>
            <a href="{{ route('portal.certificates') }}" class="text-xs font-bold text-[#0E4DA4] hover:underline flex items-center gap-1">
                <span>{{ __('عرض كافة الشهادات') }}</span>
                <span class="rtl:rotate-180">&rarr;</span>
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-start text-xs">
                <thead class="bg-slate-50/80 border-b border-slate-200 text-slate-600 text-[11px] font-bold">
                    <tr>
                        <th class="py-3 px-4">{{ __('رقم الشهادة') }}</th>
                        <th class="py-3 px-4">{{ __('وصف وبيانات المعدة') }}</th>
                        <th class="py-3 px-4">{{ __('حمولة التشغيل (SWL)') }}</th>
                        <th class="py-3 px-4 text-center">{{ __('نتيجة الفحص') }}</th>
                        <th class="py-3 px-4">{{ __('تاريخ الفحص') }}</th>
                        <th class="py-3 px-4">{{ __('تاريخ الاستحقاق والصلاحية') }}</th>
                        <th class="py-3 px-4 text-center">{{ __('تحميل وطباعة') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse($recentCertificates as $cert)
                        @php
                            $dueDate = $cert->next_examination_due_date;
                            $daysLeft = $dueDate ? (int) now()->diffInDays($dueDate, false) : null;
                        @endphp
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-3 px-4 font-mono font-bold text-[#0E4DA4]">
                                <a href="{{ route('portal.certificates.show', $cert) }}" class="hover:underline">
                                    {{ $cert->certificate_number }}
                                </a>
                            </td>
                            <td class="py-3 px-4">
                                <span class="font-bold text-slate-900 block">{{ $cert->equipment_description }}</span>
                                <span class="text-[11px] text-slate-400 font-en block">
                                    {{ $cert->manufacturer }} {{ $cert->model }} &bull; Chassis: {{ $cert->chassis_no ?: '—' }}
                                </span>
                            </td>
                            <td class="py-3 px-4 font-mono font-bold text-slate-800">
                                {{ $cert->swl ?: '—' }}
                            </td>
                            <td class="py-3 px-4 text-center">
                                @if($cert->is_safe_to_operate)
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        <svg class="w-3 h-3 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                        {{ __('آمن للتشغيل (Pass)') }}
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-bold bg-red-50 text-red-700 border border-red-200">
                                        <svg class="w-3 h-3 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                        {{ __('يوجد ملاحظات (Fail)') }}
                                    </span>
                                @endif
                            </td>
                            <td class="py-3 px-4 font-mono text-slate-600">
                                {{ $cert->thorough_examination_date?->format('Y-m-d') ?: '—' }}
                            </td>
                            <td class="py-3 px-4">
                                @if($dueDate)
                                    <span class="font-mono text-slate-800 font-bold block">{{ $dueDate->format('Y-m-d') }}</span>
                                    @if($daysLeft < 0)
                                        <span class="text-[10px] font-bold text-red-600 block">
                                            {{ __('منتهية منذ ') . abs($daysLeft) . __(' يوم') }}
                                        </span>
                                    @elseif($daysLeft <= 30)
                                        <span class="text-[10px] font-bold text-amber-600 block animate-pulse">
                                            {{ __('متبقي ') . $daysLeft . __(' يوم فقط') }}
                                        </span>
                                    @else
                                        <span class="text-[10px] font-bold text-emerald-600 block">
                                            {{ __('سارية (متبقي ') . $daysLeft . __(' يوم)') }}
                                        </span>
                                    @endif
                                @else
                                    <span class="text-slate-400">—</span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-center">
                                <div class="flex items-center justify-center gap-1">
                                    <a href="{{ route('certificates.pdf', $cert) }}" 
                                       target="_blank"
                                       class="px-2.5 py-1 rounded-lg bg-[#0E4DA4] hover:bg-[#0a3a7d] text-white text-[11px] font-bold transition flex items-center gap-1 shadow-2xs"
                                       title="{{ __('تحميل الشهادة الرسمية PDF') }}">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                        <span>PDF</span>
                                    </a>
                                    <a href="{{ route('certificates.sticker', $cert) }}" 
                                       target="_blank"
                                       class="p-1 rounded-lg text-slate-400 hover:text-emerald-600 hover:bg-emerald-50 transition" 
                                       title="{{ __('استيكر وباركود المعدة') }}">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-slate-400">
                                {{ __('لا توجد شهادات فحص مسجلة حتى الآن.') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
