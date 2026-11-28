@extends('layouts.portal')

@section('title', 'شهادات التدريب المعتمدة - ' . $customer->name)

@section('content')
<div class="space-y-5">

    <div class="bg-white rounded-2xl border border-slate-200 p-4 sm:p-5 shadow-2xs flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-base sm:text-lg font-black text-slate-900">{{ __('شهادات التدريب واعتماد الكوادر') }}</h1>
            <p class="text-xs text-slate-500">{{ __('شهادات الدورات التدريبية المعتمدة الصادرة لموظفي وفريق عمل الشركة') }}</p>
        </div>

        <form method="GET" action="{{ route('portal.training_certificates') }}" class="flex items-center gap-2">
            <div class="relative w-full sm:w-64">
                <input type="text" name="search" value="{{ request('search') }}" 
                       placeholder="{{ __('بحث باسم المتدرب، الدورة، المسلسل...') }}" 
                       class="w-full pr-8 pl-3 py-1.5 rounded-xl border border-slate-200 text-xs focus:border-[#0E4DA4] focus:ring-1 focus:ring-[#0E4DA4] outline-none">
                <svg class="w-3.5 h-3.5 text-slate-400 absolute right-2.5 top-2.5 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </div>
            <button type="submit" class="px-3.5 py-1.5 rounded-xl bg-[#0E4DA4] text-white font-bold text-xs hover:bg-[#0a3a7d] transition">
                {{ __('بحث') }}
            </button>
        </form>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-2xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-start text-xs">
                <thead class="bg-slate-50/80 border-b border-slate-200 text-slate-600 text-[11px] font-bold">
                    <tr>
                        <th class="py-3.5 px-4">{{ __('رقم المسلسل') }}</th>
                        <th class="py-3.5 px-4">{{ __('اسم المتدرب') }}</th>
                        <th class="py-3.5 px-4">{{ __('عنوان البرنامج التدريبي') }}</th>
                        <th class="py-3.5 px-4 text-center">{{ __('الساعات') }}</th>
                        <th class="py-3.5 px-4">{{ __('تاريخ الإصدار') }}</th>
                        <th class="py-3.5 px-4">{{ __('تاريخ الانتهاء') }}</th>
                        <th class="py-3.5 px-4 text-center">{{ __('الحالة') }}</th>
                        <th class="py-3.5 px-4 text-center">{{ __('تحميل PDF') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse($trainingCertificates as $tcert)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-3.5 px-4 font-mono font-bold text-[#006837]">
                                {{ $tcert->certificate_serial }}
                            </td>
                            <td class="py-3.5 px-4 font-bold text-slate-900">
                                {{ $tcert->trainee_name }}
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="font-bold text-slate-800 block">{{ $tcert->program_title }}</span>
                                <span class="text-[11px] text-slate-400 block">{{ $tcert->training_scope }}</span>
                            </td>
                            <td class="py-3.5 px-4 text-center font-bold font-en">
                                {{ $tcert->hours }} hrs
                            </td>
                            <td class="py-3.5 px-4 font-mono text-slate-600">
                                {{ $tcert->issue_date->format('Y-m-d') }}
                            </td>
                            <td class="py-3.5 px-4 font-mono text-slate-600">
                                {{ $tcert->expiry_date ? $tcert->expiry_date->format('Y-m-d') : '—' }}
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-[#E8F7EC] text-[#22A447]">
                                    {{ $tcert->status }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <a href="{{ route('training-certificates.pdf', $tcert) }}" 
                                   target="_blank"
                                   class="px-2.5 py-1 rounded-lg bg-[#006837] hover:bg-[#00522c] text-white text-[11px] font-bold transition inline-flex items-center gap-1 shadow-2xs">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                    <span>PDF</span>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-10 text-center text-slate-400">
                                {{ __('لا توجد شهادات تدريب مسجلة لفريق هذا العميل حتى الآن.') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($trainingCertificates->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $trainingCertificates->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
