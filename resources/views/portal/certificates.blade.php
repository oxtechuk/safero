@extends('layouts.portal')

@section('title', 'شهادات الفحص الهندسي - ' . $customer->name)

@section('content')
<div class="space-y-5">

    <!-- Top Action & Filter Bar -->
    <div class="bg-white rounded-2xl border border-slate-200 p-4 sm:p-5 shadow-2xs flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-base sm:text-lg font-black text-slate-900">{{ __('سجل شهادات الفحص الهندسي لمعداتك') }}</h1>
            <p class="text-xs text-slate-500">{{ __('استعراض نتائج الفحص الدوري وحالات الاعتماد وتحميل الوثائق المعتمدة') }}</p>
        </div>

        <!-- Filter & Search Form -->
        <form method="GET" action="{{ route('portal.certificates') }}" class="flex items-center gap-2 flex-wrap">
            <div class="relative w-full sm:w-56">
                <input type="text" name="search" value="{{ request('search') }}" 
                       placeholder="{{ __('بحث برقم الشهادة، المعدة، الشاسيه...') }}" 
                       class="w-full pr-8 pl-3 py-1.5 rounded-xl border border-slate-200 text-xs focus:border-[#0E4DA4] focus:ring-1 focus:ring-[#0E4DA4] outline-none">
                <svg class="w-3.5 h-3.5 text-slate-400 absolute right-2.5 top-2.5 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </div>

            <select name="status" onchange="this.form.submit()" 
                    class="py-1.5 px-3 rounded-xl border border-slate-200 text-xs font-bold text-slate-700 focus:border-[#0E4DA4] outline-none bg-white">
                <option value="">{{ __('كافة الحالات') }}</option>
                <option value="safe" {{ request('status') === 'safe' ? 'selected' : '' }}>{{ __('آمن للتشغيل (Pass)') }}</option>
                <option value="defect" {{ request('status') === 'defect' ? 'selected' : '' }}>{{ __('يوجد ملاحظات (Fail)') }}</option>
                <option value="expiring" {{ request('status') === 'expiring' ? 'selected' : '' }}>{{ __('قاربت على الانتهاء (< 30 يوم)') }}</option>
                <option value="expired" {{ request('status') === 'expired' ? 'selected' : '' }}>{{ __('منتهية الصلاحية') }}</option>
            </select>

            <button type="submit" class="px-3.5 py-1.5 rounded-xl bg-[#0E4DA4] text-white font-bold text-xs hover:bg-[#0a3a7d] transition">
                {{ __('تصفية') }}
            </button>
        </form>
    </div>

    <!-- Certificates Grid / Table -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-2xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-start text-xs">
                <thead class="bg-slate-50/80 border-b border-slate-200 text-slate-600 text-[11px] font-bold">
                    <tr>
                        <th class="py-3.5 px-4">{{ __('رقم الشهادة') }}</th>
                        <th class="py-3.5 px-4">{{ __('المعدة والموديل') }}</th>
                        <th class="py-3.5 px-4">{{ __('رقم الشاسيه (Chassis)') }}</th>
                        <th class="py-3.5 px-4">{{ __('الحمولة (SWL)') }}</th>
                        <th class="py-3.5 px-4 text-center">{{ __('نتيجة الفحص') }}</th>
                        <th class="py-3.5 px-4">{{ __('تاريخ الفحص') }}</th>
                        <th class="py-3.5 px-4">{{ __('تاريخ الاستحقاق والمدة المتبقية') }}</th>
                        <th class="py-3.5 px-4 text-center">{{ __('الإجراءات والتحميل') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse($certificates as $cert)
                        @php
                            $dueDate = $cert->next_examination_due_date;
                            $daysLeft = $dueDate ? (int) now()->diffInDays($dueDate, false) : null;
                        @endphp
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-3.5 px-4 font-mono font-bold text-[#0E4DA4]">
                                <a href="{{ route('portal.certificates.show', $cert) }}" class="hover:underline">
                                    {{ $cert->certificate_number }}
                                </a>
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="font-bold text-slate-900 block">{{ $cert->equipment_description }}</span>
                                <span class="text-[11px] text-slate-400 font-en block">
                                    {{ $cert->manufacturer ?: '—' }} {{ $cert->model ?: '' }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 font-mono font-bold text-slate-700">
                                {{ $cert->chassis_no ?: '—' }}
                            </td>
                            <td class="py-3.5 px-4 font-mono font-bold text-slate-800">
                                {{ $cert->swl ?: '—' }}
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                @if($cert->is_safe_to_operate)
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        <svg class="w-3 h-3 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                        {{ __('آمن للتشغيل') }}
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-bold bg-red-50 text-red-700 border border-red-200">
                                        <svg class="w-3 h-3 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                        {{ __('غير مطابق') }}
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 font-mono text-slate-600">
                                {{ $cert->thorough_examination_date?->format('Y-m-d') ?: '—' }}
                            </td>
                            <td class="py-3.5 px-4">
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
                            <td class="py-3.5 px-4 text-center">
                                <div class="flex items-center justify-center gap-1.5">
                                    <a href="{{ route('certificates.pdf', $cert) }}" 
                                       target="_blank"
                                       class="px-2.5 py-1.5 rounded-lg bg-[#0E4DA4] hover:bg-[#0a3a7d] text-white text-[11px] font-bold transition flex items-center gap-1 shadow-2xs"
                                       title="{{ __('تحميل الشهادة الرسمية PDF') }}">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                        <span>PDF</span>
                                    </a>

                                    <a href="{{ route('portal.certificates.show', $cert) }}" 
                                       class="p-1.5 rounded-lg text-slate-500 hover:text-slate-800 hover:bg-slate-100 transition" 
                                       title="{{ __('استعراض التفاصيل') }}">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    </a>

                                    <a href="{{ route('certificates.sticker', $cert) }}" 
                                       target="_blank"
                                       class="p-1.5 rounded-lg text-slate-400 hover:text-emerald-600 hover:bg-emerald-50 transition" 
                                       title="{{ __('طباعة استيكر الباركود') }}">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-12 text-center text-slate-400">
                                {{ __('لم يتم العثور على أي شهادات فحص تطابق معايير البحث.') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($certificates->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $certificates->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
