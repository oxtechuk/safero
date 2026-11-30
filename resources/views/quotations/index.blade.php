@extends('layouts.app')

@section('title', __('عروض الأسعار - Quotations'))

@section('content')
<div class="space-y-4">

    <!-- IsoOx Enterprise Control Panel -->
    <x-odoo-control-panel 
        :title="__('عروض الأسعار (Quotations)')"
        new-url="{{ route('quotations.create') }}"
        :new-text="__('إنشاء عرض سعر')"
        new-color="bg-[#0E4DA4]"
        search-action="{{ route('quotations.index') }}"
        search-value="{{ request('search') }}"
        :search-placeholder="__('البحث برقم عرض السعر، اسم العميل، رقم الطلب...')"
        :paginator="$quotations"
    >
        <div class="space-y-3">
            <div>
                <span class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1.5">{{ __('حالة عرض السعر') }}</span>
                <div class="flex flex-wrap gap-1.5">
                    <a href="{{ route('quotations.index', array_merge(request()->except(['status', 'page']), ['status' => 'draft'])) }}" 
                       class="px-2.5 py-1 rounded text-xs font-semibold transition {{ request('status') === 'draft' ? 'bg-slate-700 text-white' : 'bg-slate-100 hover:bg-slate-200 text-slate-700' }}">
                        {{ __('مسودة (Draft)') }}
                    </a>
                    <a href="{{ route('quotations.index', array_merge(request()->except(['status', 'page']), ['status' => 'sent'])) }}" 
                       class="px-2.5 py-1 rounded text-xs font-semibold transition {{ request('status') === 'sent' ? 'bg-blue-600 text-white' : 'bg-slate-100 hover:bg-slate-200 text-slate-700' }}">
                        {{ __('مرسل للعميل (Sent)') }}
                    </a>
                    <a href="{{ route('quotations.index', array_merge(request()->except(['status', 'page']), ['status' => 'accepted'])) }}" 
                       class="px-2.5 py-1 rounded text-xs font-semibold transition {{ request('status') === 'accepted' ? 'bg-emerald-600 text-white' : 'bg-slate-100 hover:bg-slate-200 text-slate-700' }}">
                        {{ __('مقبول (Accepted)') }}
                    </a>
                    <a href="{{ route('quotations.index', array_merge(request()->except(['status', 'page']), ['status' => 'converted'])) }}" 
                       class="px-2.5 py-1 rounded text-xs font-semibold transition {{ request('status') === 'converted' ? 'bg-purple-600 text-white' : 'bg-slate-100 hover:bg-slate-200 text-slate-700' }}">
                        {{ __('تم التحويل لأمر شغل (Converted)') }}
                    </a>
                </div>
            </div>

            <div class="pt-2 border-t border-slate-100 flex items-center justify-between">
                <a href="{{ route('quotations.index') }}" class="text-[11px] text-slate-500 hover:text-slate-800 underline">
                    {{ __('إعادة ضبط الفلاتر') }}
                </a>
            </div>
        </div>
    </x-odoo-control-panel>

    <div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8 space-y-4">

        <!-- Top Metric Cards -->
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
            <div class="bg-white rounded-xl border border-slate-200 p-3 shadow-2xs">
                <span class="text-[11px] font-bold text-slate-400 block">{{ __('إجمالي قيمة العروض') }}</span>
                <span class="text-base sm:text-xl font-black font-mono text-slate-900 block mt-0.5">
                    {{ number_format($stats['total_value'], 2) }} <span class="text-xs font-sans font-bold text-slate-500">{{ __('ج.م') }}</span>
                </span>
                <span class="text-[10px] text-slate-400">{{ $stats['count'] }} {{ __('عرض سعر إجمالي') }}</span>
            </div>

            <div class="bg-white rounded-xl border border-slate-200 p-3 shadow-2xs">
                <span class="text-[11px] font-bold text-emerald-600 block">{{ __('العروض المقبولة والمعتمدة') }}</span>
                <span class="text-base sm:text-xl font-black font-mono text-emerald-700 block mt-0.5">
                    {{ number_format($stats['accepted_value'], 2) }} <span class="text-xs font-sans font-bold text-slate-500">{{ __('ج.م') }}</span>
                </span>
                <span class="text-[10px] text-emerald-600 font-bold">{{ $stats['accepted'] + $stats['converted'] }} {{ __('عرض مقبول / محول') }}</span>
            </div>

            <div class="bg-white rounded-xl border border-slate-200 p-3 shadow-2xs">
                <span class="text-[11px] font-bold text-blue-600 block">{{ __('المرسلة للعملاء') }}</span>
                <span class="text-base sm:text-xl font-black font-mono text-blue-700 block mt-0.5">
                    {{ $stats['sent'] }}
                </span>
                <span class="text-[10px] text-slate-400">{{ __('بانتظار موافقة العميل') }}</span>
            </div>

            <div class="bg-white rounded-xl border border-slate-200 p-3 shadow-2xs">
                <span class="text-[11px] font-bold text-purple-600 block">{{ __('تم تحويلها لأوامر شغل') }}</span>
                <span class="text-base sm:text-xl font-black font-mono text-purple-700 block mt-0.5">
                    {{ $stats['converted'] }}
                </span>
                <span class="text-[10px] text-purple-600 font-bold">{{ __('قيد التنفيذ الميداني') }}</span>
            </div>
        </div>

        <!-- Filter Pills Bar -->
        <div class="bg-white border border-slate-200 rounded-xl p-2 flex items-center justify-between gap-2 shadow-2xs flex-wrap">
            <div class="flex items-center gap-1.5 flex-nowrap overflow-x-auto no-scrollbar scrollbar-none py-0.5">
                <a href="{{ route('quotations.index') }}" 
                   class="px-3 py-1.5 rounded-lg text-xs font-bold shrink-0 transition {{ !request('status') ? 'bg-slate-900 text-white' : 'text-slate-600 hover:bg-slate-100' }}">
                    {{ __('جميع العروض') }} ({{ $stats['count'] }})
                </a>
                <a href="{{ route('quotations.index', ['status' => 'draft']) }}" 
                   class="px-3 py-1.5 rounded-lg text-xs font-bold shrink-0 transition {{ request('status') === 'draft' ? 'bg-slate-600 text-white' : 'text-slate-600 hover:bg-slate-100' }}">
                    {{ __('مسودات') }} ({{ $stats['draft'] }})
                </a>
                <a href="{{ route('quotations.index', ['status' => 'sent']) }}" 
                   class="px-3 py-1.5 rounded-lg text-xs font-bold shrink-0 transition {{ request('status') === 'sent' ? 'bg-blue-600 text-white' : 'text-slate-600 hover:bg-slate-100' }}">
                    {{ __('مرسلة') }} ({{ $stats['sent'] }})
                </a>
                <a href="{{ route('quotations.index', ['status' => 'accepted']) }}" 
                   class="px-3 py-1.5 rounded-lg text-xs font-bold shrink-0 transition {{ request('status') === 'accepted' ? 'bg-emerald-600 text-white' : 'text-slate-600 hover:bg-slate-100' }}">
                    {{ __('مقبولة') }} ({{ $stats['accepted'] }})
                </a>
                <a href="{{ route('quotations.index', ['status' => 'converted']) }}" 
                   class="px-3 py-1.5 rounded-lg text-xs font-bold shrink-0 transition {{ request('status') === 'converted' ? 'bg-purple-600 text-white' : 'text-slate-600 hover:bg-slate-100' }}">
                    {{ __('محولة لأمر شغل') }} ({{ $stats['converted'] }})
                </a>
            </div>

            <div class="flex items-center gap-2 shrink-0">
                <a href="{{ route('customer-requests.index') }}" class="px-2.5 py-1 text-xs text-amber-900 bg-amber-50 hover:bg-amber-100 rounded-md font-bold transition flex items-center gap-1">
                    <img src="{{ asset('branding/IsoOx-icons/crm.svg') }}" class="w-3.5 h-3.5 object-contain" alt="">
                    <span>{{ __('طلبات العملاء') }}</span>
                </a>
            </div>
        </div>

        <!-- Main Quotations Table -->
        <div class="bg-white rounded-xl border border-slate-200 overflow-hidden shadow-2xs">
            <div class="overflow-x-auto no-scrollbar scrollbar-none">
                <table class="w-full text-right text-xs">
                    <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 font-bold select-none">
                        <tr>
                            <th class="py-3 px-4">{{ __('رقم عرض السعر') }}</th>
                            <th class="py-3 px-4">{{ __('العميل') }}</th>
                            <th class="py-3 px-4">{{ __('طلب العميل') }}</th>
                            <th class="py-3 px-4">{{ __('تاريخ العرض') }}</th>
                            <th class="py-3 px-4">{{ __('صلاحية العرض') }}</th>
                            <th class="py-3 px-4 font-mono">{{ __('الإجمالي') }}</th>
                            <th class="py-3 px-4">{{ __('الحالة') }}</th>
                            <th class="py-3 px-4 text-center">{{ __('الإجراءات والتنفيذ') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($quotations as $quote)
                            <tr class="hover:bg-blue-50/40 transition group">
                                <td class="py-3 px-4 font-mono font-bold text-[#0E4DA4]">
                                    <a href="{{ route('quotations.show', $quote) }}" class="hover:underline flex items-center gap-1.5">
                                        <img src="{{ asset('branding/odoo-icons/sale_management - sale.svg') }}" class="w-4 h-4 object-contain" alt="">
                                        <span>{{ $quote->quotation_number }}</span>
                                    </a>
                                </td>
                                <td class="py-3 px-4 font-bold text-slate-800">
                                    <a href="{{ route('customers.show', $quote->customer_id) }}" class="hover:text-blue-700">
                                        {{ $quote->customer->name ?? '-' }}
                                    </a>
                                    @if($quote->customer && $quote->customer->company_name)
                                        <span class="block text-[10px] text-slate-400 font-medium">{{ $quote->customer->company_name }}</span>
                                    @endif
                                </td>
                                <td class="py-3 px-4">
                                    @if($quote->customerRequest)
                                        <a href="{{ route('customer-requests.show', $quote->customerRequest) }}" class="font-mono text-[11px] font-bold text-blue-700 hover:underline flex items-center gap-1">
                                            <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span>
                                            <span>{{ $quote->customerRequest->request_number }}</span>
                                        </a>
                                    @else
                                        <span class="text-slate-400 text-[11px]">-</span>
                                    @endif
                                </td>
                                <td class="py-3 px-4 text-slate-600 font-mono">
                                    {{ $quote->quotation_date ? $quote->quotation_date->format('Y-m-d') : '-' }}
                                </td>
                                <td class="py-3 px-4 text-slate-600 font-mono">
                                    {{ $quote->valid_until ? $quote->valid_until->format('Y-m-d') : '-' }}
                                </td>
                                <td class="py-3 px-4 font-mono font-black text-slate-900 text-sm">
                                    {{ number_format($quote->total_amount, 2) }} <span class="text-[10px] font-sans font-bold text-slate-500">{{ $quote->currency }}</span>
                                </td>
                                <td class="py-3 px-4">
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $quote->status === 'converted' ? 'bg-purple-100 text-purple-800' : ($quote->status === 'accepted' ? 'bg-emerald-100 text-emerald-800' : ($quote->status === 'sent' ? 'bg-blue-100 text-blue-800' : ($quote->status === 'rejected' ? 'bg-red-100 text-red-800' : 'bg-slate-100 text-slate-700'))) }}">
                                        {{ $quote->status === 'draft' ? 'مسودة' : ($quote->status === 'sent' ? 'مرسل' : ($quote->status === 'accepted' ? 'مقبول' : ($quote->status === 'converted' ? 'تم التحويل' : 'مرفوض'))) }}
                                    </span>
                                </td>
                                <td class="py-3 px-4 text-center">
                                    <div class="flex items-center justify-center gap-1.5">
                                        <!-- Show / Print -->
                                        <a href="{{ route('quotations.show', $quote) }}" 
                                           class="p-1 rounded text-slate-500 hover:text-blue-700 hover:bg-slate-100" 
                                           title="{{ __('عرض وطباعة عرض السعر') }}">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                        </a>

                                        <!-- Convert to Work Order (Inspection Tasks) -->
                                        @if($quote->status !== 'converted')
                                            <form method="POST" action="{{ route('quotations.convert-to-work-order', $quote) }}" onsubmit="return confirm('{{ __('تحويل هذا العرض إلى أوامر شغل ومهام فحص ميداني؟') }}')">
                                                @csrf
                                                <button type="submit" class="p-1 rounded text-purple-700 hover:bg-purple-50" title="{{ __('تحويل إلى أوامر شغل') }}">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                                                </button>
                                            </form>
                                        @endif

                                        <!-- Edit -->
                                        <a href="{{ route('quotations.edit', $quote) }}" 
                                           class="p-1 rounded text-slate-500 hover:text-amber-700 hover:bg-slate-100" 
                                           title="{{ __('تعديل') }}">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        </a>

                                        <!-- Delete -->
                                        <form method="POST" action="{{ route('quotations.destroy', $quote) }}" onsubmit="return confirm('{{ __('هل تريد حذف عرض السعر؟') }}')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-1 rounded text-slate-400 hover:text-red-700 hover:bg-red-50" title="{{ __('حذف') }}">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="py-12 text-center text-slate-400">
                                    <div class="flex flex-col items-center justify-center gap-2">
                                        <img src="{{ asset('branding/odoo-icons/sale_management - sale.svg') }}" class="w-10 h-10 opacity-30" alt="">
                                        <p class="font-bold text-sm">{{ __('لا توجد عروض أسعار مسجلة') }}</p>
                                        <a href="{{ route('quotations.create') }}" class="mt-2 px-3.5 py-1.5 rounded-lg bg-[#0E4DA4] text-white font-bold text-xs shadow-xs">
                                            {{ __('+ إنشاء أول عرض سعر') }}
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($quotations->hasPages())
                <div class="p-3 border-t border-slate-200">
                    {{ $quotations->links() }}
                </div>
            @endif
        </div>

    </div>
</div>
@endsection
