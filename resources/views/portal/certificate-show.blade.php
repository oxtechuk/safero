@extends('layouts.portal')

@section('title', 'تفاصيل شهادة الفحص - ' . $certificate->certificate_number)

@section('content')
<div class="space-y-6 max-w-4xl mx-auto">

    <!-- Top Action Bar -->
    <div class="flex items-center justify-between gap-3 flex-wrap">
        <a href="{{ route('portal.certificates') }}" class="text-xs font-bold text-slate-500 hover:text-slate-800 flex items-center gap-1.5">
            <span class="rtl:rotate-180">&larr;</span>
            <span>{{ __('الرجوع لقائمة الشهادات') }}</span>
        </a>

        <div class="flex items-center gap-2">
            <a href="{{ route('certificates.sticker', $certificate) }}" 
               target="_blank"
               class="px-3.5 py-2 rounded-xl bg-emerald-50 text-emerald-700 hover:bg-emerald-100 border border-emerald-200 text-xs font-bold transition flex items-center gap-1.5 shadow-2xs">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                <span>{{ __('طباعة استيكر الباركود (QR)') }}</span>
            </a>

            <a href="{{ route('certificates.pdf', $certificate) }}" 
               target="_blank"
               class="px-4 py-2 rounded-xl bg-[#0E4DA4] hover:bg-[#0a3a7d] text-white text-xs font-bold transition flex items-center gap-2 shadow-xs">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                <span>{{ __('تحميل الشهادة المعتمدة PDF') }}</span>
            </a>
        </div>
    </div>

    <!-- Main Certificate Status Card -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-xs space-y-6">
        
        <!-- Header: Result & Status -->
        <div class="flex items-start justify-between flex-wrap gap-4 pb-6 border-b border-slate-100">
            <div>
                <span class="text-xs text-slate-400 block font-en uppercase tracking-wider mb-1">{{ __('رقم الشهادة الرسمية') }}</span>
                <h1 class="text-2xl font-black text-[#0E4DA4] font-mono">{{ $certificate->certificate_number }}</h1>
                <p class="text-xs text-slate-500 mt-1">
                    {{ __('المعدة:') }} <strong class="text-slate-800">{{ $certificate->equipment_description }}</strong>
                </p>
            </div>

            <div class="text-end">
                @if($certificate->is_safe_to_operate)
                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-emerald-50 text-emerald-800 border border-emerald-300 font-bold text-sm shadow-2xs">
                        <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>{{ __('آمن للتشغيل (Safe to Operate)') }}</span>
                    </div>
                @else
                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-red-50 text-red-800 border border-red-300 font-bold text-sm shadow-2xs">
                        <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                        <span>{{ __('يوجد عيوب وملاحظات (Defect Detected)') }}</span>
                    </div>
                @endif
            </div>
        </div>

        <!-- Equipment Details Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 text-xs">
            <div class="bg-slate-50 rounded-xl p-3.5 border border-slate-100">
                <span class="text-slate-400 block mb-1">{{ __('المصنّع والموديل:') }}</span>
                <span class="font-bold text-slate-800 text-sm block font-en">{{ $certificate->manufacturer ?: '—' }} {{ $certificate->model }}</span>
            </div>

            <div class="bg-slate-50 rounded-xl p-3.5 border border-slate-100">
                <span class="text-slate-400 block mb-1">{{ __('رقم الشاسيه / السيريال:') }}</span>
                <span class="font-bold text-slate-800 text-sm block font-mono">{{ $certificate->chassis_no ?: '—' }}</span>
            </div>

            <div class="bg-slate-50 rounded-xl p-3.5 border border-slate-100">
                <span class="text-slate-400 block mb-1">{{ __('حمولة التشغيل الآمنة (SWL):') }}</span>
                <span class="font-black text-[#0E4DA4] text-sm block font-mono">{{ $certificate->swl ?: '—' }}</span>
            </div>

            <div class="bg-slate-50 rounded-xl p-3.5 border border-slate-100">
                <span class="text-slate-400 block mb-1">{{ __('تاريخ الفحص الشامل الأخير:') }}</span>
                <span class="font-bold text-slate-800 text-sm block font-mono">{{ $certificate->thorough_examination_date?->format('Y-m-d') ?: '—' }}</span>
            </div>

            <div class="bg-slate-50 rounded-xl p-3.5 border border-slate-100 sm:col-span-2">
                <span class="text-slate-400 block mb-1">{{ __('تاريخ الاستحقاق وإعادة الفحص:') }}</span>
                <div class="flex items-center justify-between">
                    <span class="font-black text-slate-900 text-sm font-mono">{{ $certificate->next_examination_due_date?->format('Y-m-d') ?: '—' }}</span>
                    @php
                        $dueDate = $certificate->next_examination_due_date;
                        $daysLeft = $dueDate ? (int) now()->diffInDays($dueDate, false) : null;
                    @endphp
                    @if($dueDate)
                        @if($daysLeft < 0)
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-red-100 text-red-700">
                                {{ __('منتهية منذ ') . abs($daysLeft) . __(' يوم') }}
                            </span>
                        @elseif($daysLeft <= 30)
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-amber-100 text-amber-800 animate-pulse">
                                {{ __('متبقي ') . $daysLeft . __(' يوم فقط') }}
                            </span>
                        @else
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">
                                {{ __('سارية (متبقي ') . $daysLeft . __(' يوم)') }}
                            </span>
                        @endif
                    @endif
                </div>
            </div>
        </div>

        @if($certificate->defect_identification)
            <div class="p-4 rounded-xl bg-red-50/70 border border-red-200 text-xs">
                <span class="font-bold text-red-800 block mb-1">{{ __('ملاحظات العيوب المسجلة بالفحص:') }}</span>
                <p class="text-red-700 leading-relaxed">{{ $certificate->defect_identification }}</p>
            </div>
        @endif

        <!-- Public QR Verification Code Link -->
        <div class="p-4 rounded-xl bg-blue-50/60 border border-blue-200/80 flex items-center justify-between flex-wrap gap-3 text-xs">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-lg bg-white border border-blue-200 p-1 flex items-center justify-center">
                    <svg class="w-6 h-6 text-[#0E4DA4]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/></svg>
                </div>
                <div>
                    <span class="font-bold text-slate-800 block">{{ __('التحقق الإلكتروني العام عبر رمز الـ QR') }}</span>
                    <span class="text-slate-500 text-[11px]">{{ __('يمكن لأي جهة تفتيش في الموقع مسح الباركود للتحقق من أصل وصحة الشهادة.') }}</span>
                </div>
            </div>

            <a href="{{ route('certificates.verify', $certificate->uuid) }}" 
               target="_blank"
               class="px-3.5 py-1.5 rounded-lg bg-white border border-blue-300 hover:bg-blue-50 text-[#0E4DA4] font-bold text-xs transition shadow-2xs">
                {{ __('فتح صفحة التحقق &larr;') }}
            </a>
        </div>

    </div>

</div>
@endsection
