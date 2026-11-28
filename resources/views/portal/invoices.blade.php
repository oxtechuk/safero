@extends('layouts.portal')

@section('title', 'سجل الفواتير - ' . $customer->name)

@section('content')
<div class="space-y-5">

    <div class="bg-white rounded-2xl border border-slate-200 p-4 sm:p-5 shadow-2xs flex items-center justify-between">
        <div>
            <h1 class="text-base sm:text-lg font-black text-slate-900">{{ __('سجل الفواتير والمطالبات المالية') }}</h1>
            <p class="text-xs text-slate-500">{{ __('كافة الفواتير الضريبية المعتمدة الصادرة لشركتكم وتفاصيل السداد') }}</p>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-2xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-start text-xs">
                <thead class="bg-slate-50/80 border-b border-slate-200 text-slate-600 text-[11px] font-bold">
                    <tr>
                        <th class="py-3.5 px-4">{{ __('رقم الفاتورة') }}</th>
                        <th class="py-3.5 px-4">{{ __('تاريخ الإصدار') }}</th>
                        <th class="py-3.5 px-4 text-center">{{ __('عدد البنود') }}</th>
                        <th class="py-3.5 px-4">{{ __('الإجمالي النهائي') }}</th>
                        <th class="py-3.5 px-4">{{ __('المدفوع') }}</th>
                        <th class="py-3.5 px-4">{{ __('المتبقي') }}</th>
                        <th class="py-3.5 px-4 text-center">{{ __('حالة السداد') }}</th>
                        <th class="py-3.5 px-4 text-center">{{ __('معاينة وطباعة') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse($invoices as $inv)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-3.5 px-4 font-mono font-bold text-[#0E4DA4]">
                                {{ $inv->invoice_number }}
                            </td>
                            <td class="py-3.5 px-4 font-mono text-slate-600">
                                {{ $inv->invoice_date->format('Y-m-d') }}
                            </td>
                            <td class="py-3.5 px-4 text-center font-mono">
                                {{ $inv->items->count() }} {{ __('بند') }}
                            </td>
                            <td class="py-3.5 px-4 font-mono font-bold text-slate-900">
                                {{ number_format($inv->total_amount, 2) }} {{ __('ج.م') }}
                            </td>
                            <td class="py-3.5 px-4 font-mono font-bold text-emerald-700">
                                {{ number_format($inv->paid_amount, 2) }}
                            </td>
                            <td class="py-3.5 px-4 font-mono font-bold {{ $inv->remaining_balance > 0 ? 'text-red-600' : 'text-slate-400' }}">
                                {{ number_format($inv->remaining_balance, 2) }}
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                @if($inv->payment_status === 'paid')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        {{ __('مدفوع بالكامل') }}
                                    </span>
                                @elseif($inv->payment_status === 'partial')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                        {{ __('سداد جزئي') }}
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-red-50 text-red-700 border border-red-200">
                                        {{ __('مستحق السداد') }}
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <a href="{{ route('invoices.show', $inv) }}" 
                                   target="_blank"
                                   class="px-2.5 py-1 rounded-lg border border-slate-200 hover:bg-slate-50 text-slate-700 text-[11px] font-bold transition inline-flex items-center gap-1 shadow-2xs">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    <span>{{ __('عرض') }}</span>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-10 text-center text-slate-400">
                                {{ __('لا توجد فواتير مسجلة حتى الآن.') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($invoices->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $invoices->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
