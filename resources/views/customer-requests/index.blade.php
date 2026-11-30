@extends('layouts.app')

@section('title', __('طلبات العملاء - Customer Requests'))

@section('content')
<div class="space-y-4">

    <!-- IsoOx Enterprise Control Panel -->
    <x-odoo-control-panel 
        :title="__('طلبات العملاء (Customer Requests)')"
        new-url="{{ route('customer-requests.create') }}"
        :new-text="__('طلب عميل جديد')"
        new-color="bg-[#0E4DA4]"
        search-action="{{ route('customer-requests.index') }}"
        search-value="{{ request('search') }}"
        :search-placeholder="__('البحث برقم الطلب، العميل، الموضوع، الموقع...')"
        :paginator="$requests"
    >
        <div class="space-y-3">
            <div>
                <span class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1.5">{{ __('الحالة') }}</span>
                <div class="flex flex-wrap gap-1.5">
                    <a href="{{ route('customer-requests.index', array_merge(request()->except(['status', 'page']), ['status' => 'pending'])) }}" 
                       class="px-2.5 py-1 rounded text-xs font-semibold transition {{ request('status') === 'pending' ? 'bg-amber-500 text-white' : 'bg-slate-100 hover:bg-slate-200 text-slate-700' }}">
                        {{ __('قيد المراجعة') }}
                    </a>
                    <a href="{{ route('customer-requests.index', array_merge(request()->except(['status', 'page']), ['status' => 'quoted'])) }}" 
                       class="px-2.5 py-1 rounded text-xs font-semibold transition {{ request('status') === 'quoted' ? 'bg-blue-600 text-white' : 'bg-slate-100 hover:bg-slate-200 text-slate-700' }}">
                        {{ __('تم التسعير') }}
                    </a>
                    <a href="{{ route('customer-requests.index', array_merge(request()->except(['status', 'page']), ['status' => 'approved'])) }}" 
                       class="px-2.5 py-1 rounded text-xs font-semibold transition {{ request('status') === 'approved' ? 'bg-emerald-600 text-white' : 'bg-slate-100 hover:bg-slate-200 text-slate-700' }}">
                        {{ __('معتمد') }}
                    </a>
                </div>
            </div>

            <div class="pt-2 border-t border-slate-100 flex items-center justify-between">
                <a href="{{ route('customer-requests.index') }}" class="text-[11px] text-slate-500 hover:text-slate-800 underline">
                    {{ __('إعادة ضبط الفلاتر') }}
                </a>
            </div>
        </div>
    </x-odoo-control-panel>

    <div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8 space-y-4">

        <!-- Top Stats / Filter Badges -->
        <div class="bg-white border border-slate-200 rounded-xl p-2 flex items-center justify-between gap-2 shadow-2xs flex-wrap">
            <div class="flex items-center gap-1.5 flex-wrap">
                <a href="{{ route('customer-requests.index') }}" 
                   class="px-3 py-1.5 rounded-lg text-xs font-bold transition {{ !request('status') ? 'bg-slate-900 text-white' : 'text-slate-600 hover:bg-slate-100' }}">
                    {{ __('جميع الطلبات') }} ({{ $stats['total'] }})
                </a>
                <a href="{{ route('customer-requests.index', ['status' => 'pending']) }}" 
                   class="px-3 py-1.5 rounded-lg text-xs font-bold transition {{ request('status') === 'pending' ? 'bg-amber-500 text-white' : 'text-slate-600 hover:bg-slate-100' }}">
                    {{ __('قيد المراجعة') }} ({{ $stats['pending'] }})
                </a>
                <a href="{{ route('customer-requests.index', ['status' => 'quoted']) }}" 
                   class="px-3 py-1.5 rounded-lg text-xs font-bold transition {{ request('status') === 'quoted' ? 'bg-blue-600 text-white' : 'text-slate-600 hover:bg-slate-100' }}">
                    {{ __('تم التسعير') }} ({{ $stats['quoted'] }})
                </a>
                <a href="{{ route('customer-requests.index', ['status' => 'approved']) }}" 
                   class="px-3 py-1.5 rounded-lg text-xs font-bold transition {{ request('status') === 'approved' ? 'bg-emerald-600 text-white' : 'text-slate-600 hover:bg-slate-100' }}">
                    {{ __('معتمد') }} ({{ $stats['approved'] }})
                </a>
            </div>

            <div class="flex items-center gap-2">
                <a href="{{ route('quotations.index') }}" class="px-2.5 py-1 text-xs text-blue-700 bg-blue-50 hover:bg-blue-100 rounded-md font-bold transition flex items-center gap-1">
                    <img src="{{ asset('branding/odoo-icons/sale_management - sale.svg') }}" class="w-3.5 h-3.5 object-contain" alt="">
                    <span>{{ __('عروض الأسعار المرتبطة') }}</span>
                </a>
            </div>
        </div>

        <!-- Pipeline Guide Banner -->
        <div class="bg-gradient-to-r from-blue-50/60 via-purple-50/40 to-emerald-50/60 border border-blue-100 rounded-xl p-3 text-xs text-slate-600 flex items-center justify-between gap-3 flex-wrap">
            <div class="flex items-center gap-2 font-medium">
                <span class="w-6 h-6 rounded-full bg-blue-600 text-white flex items-center justify-center font-bold text-[11px]">1</span>
                <span class="font-bold text-slate-800">{{ __('دورة العمل المتكاملة:') }}</span>
                <span class="text-blue-700 font-bold">{{ __('طلب العميل') }}</span>
                <span>&rarr;</span>
                <span class="text-purple-700 font-bold">{{ __('عرض السعر') }}</span>
                <span>&rarr;</span>
                <span class="text-indigo-700 font-bold">{{ __('أمر الشغل') }}</span>
                <span>&rarr;</span>
                <span class="text-teal-700 font-bold">{{ __('الشهادة') }}</span>
                <span>&rarr;</span>
                <span class="text-emerald-700 font-bold">{{ __('الفاتورة') }}</span>
            </div>
            <span class="text-[11px] text-slate-400 font-mono">{{ __('جميع المراحل مترابطة وتسمع آلياً') }}</span>
        </div>

        <!-- Main Requests Table -->
        <div class="bg-white rounded-xl border border-slate-200 overflow-hidden shadow-2xs">
            <div class="overflow-x-auto no-scrollbar scrollbar-none">
                <table class="w-full text-right text-xs">
                    <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 font-bold select-none">
                        <tr>
                            <th class="py-3 px-4">{{ __('رقم الطلب') }}</th>
                            <th class="py-3 px-4">{{ __('العميل') }}</th>
                            <th class="py-3 px-4">{{ __('الموضوع / الخدمة') }}</th>
                            <th class="py-3 px-4">{{ __('تاريخ الطلب') }}</th>
                            <th class="py-3 px-4">{{ __('الأولوية') }}</th>
                            <th class="py-3 px-4">{{ __('الحالة') }}</th>
                            <th class="py-3 px-4">{{ __('عروض الأسعار') }}</th>
                            <th class="py-3 px-4 text-center">{{ __('الإجراءات') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($requests as $req)
                            <tr class="hover:bg-blue-50/40 transition group">
                                <td class="py-3 px-4 font-mono font-bold text-[#0E4DA4]">
                                    <a href="{{ route('customer-requests.show', $req) }}" class="hover:underline flex items-center gap-1.5">
                                        <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                        <span>{{ $req->request_number }}</span>
                                    </a>
                                </td>
                                <td class="py-3 px-4 font-bold text-slate-800">
                                    <a href="{{ route('customers.show', $req->customer_id) }}" class="hover:text-blue-700">
                                        {{ $req->customer->name ?? '-' }}
                                    </a>
                                    @if($req->contact_phone)
                                        <span class="block text-[10px] text-slate-400 font-mono">{{ $req->contact_phone }}</span>
                                    @endif
                                </td>
                                <td class="py-3 px-4">
                                    <span class="font-semibold text-slate-800 block truncate max-w-xs">{{ $req->subject }}</span>
                                    <span class="inline-block mt-0.5 text-[10px] px-1.5 py-0.2 rounded font-bold {{ $req->service_type === 'inspection' ? 'bg-blue-50 text-blue-700' : ($req->service_type === 'training' ? 'bg-emerald-50 text-emerald-700' : 'bg-purple-50 text-purple-700') }}">
                                        {{ $req->service_type === 'inspection' ? 'فحص هندسي' : ($req->service_type === 'training' ? 'تدريب واعتماد' : 'استشارات') }}
                                    </span>
                                </td>
                                <td class="py-3 px-4 text-slate-600 font-mono">
                                    {{ $req->request_date ? $req->request_date->format('Y-m-d') : '-' }}
                                </td>
                                <td class="py-3 px-4">
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $req->priority === 'urgent' ? 'bg-red-100 text-red-700 animate-pulse' : ($req->priority === 'high' ? 'bg-orange-100 text-orange-700' : ($req->priority === 'normal' ? 'bg-blue-100 text-blue-700' : 'bg-slate-100 text-slate-600')) }}">
                                        {{ $req->priority === 'urgent' ? 'عاجل جداً' : ($req->priority === 'high' ? 'مرتفع' : ($req->priority === 'normal' ? 'عادي' : 'منخفض')) }}
                                    </span>
                                </td>
                                <td class="py-3 px-4">
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $req->status === 'approved' ? 'bg-emerald-100 text-emerald-800' : ($req->status === 'quoted' ? 'bg-blue-100 text-blue-800' : ($req->status === 'pending' ? 'bg-amber-100 text-amber-800' : 'bg-slate-100 text-slate-600')) }}">
                                        {{ $req->status === 'pending' ? 'قيد المراجعة' : ($req->status === 'quoted' ? 'تم التسعير' : ($req->status === 'approved' ? 'معتمد' : ($req->status === 'rejected' ? 'مرفوض' : 'ملغي'))) }}
                                    </span>
                                </td>
                                <td class="py-3 px-4">
                                    @if($req->quotations->count() > 0)
                                        <div class="flex flex-col gap-0.5">
                                            @foreach($req->quotations as $quotation)
                                                <a href="{{ route('quotations.show', $quotation) }}" class="font-mono text-[11px] font-bold text-purple-700 hover:underline">
                                                    {{ $quotation->quotation_number }}
                                                </a>
                                            @endforeach
                                        </div>
                                    @else
                                        <a href="{{ route('quotations.create', ['customer_request_id' => $req->id]) }}" 
                                           class="inline-flex items-center gap-1 px-2 py-1 rounded bg-purple-50 hover:bg-purple-100 text-purple-800 font-bold text-[11px] transition">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                            <span>{{ __('إنشاء عرض سعر') }}</span>
                                        </a>
                                    @endif
                                </td>
                                <td class="py-3 px-4 text-center">
                                    <div class="flex items-center justify-center gap-1.5">
                                        <a href="{{ route('customer-requests.show', $req) }}" 
                                           class="p-1 rounded text-slate-500 hover:text-blue-700 hover:bg-slate-100" 
                                           title="{{ __('عرض التفاصيل') }}">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                        </a>
                                        <a href="{{ route('customer-requests.edit', $req) }}" 
                                           class="p-1 rounded text-slate-500 hover:text-amber-700 hover:bg-slate-100" 
                                           title="{{ __('تعديل') }}">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        </a>
                                        <form method="POST" action="{{ route('customer-requests.destroy', $req) }}" onsubmit="return confirm('{{ __('هل أنت متأكد من حذف هذا الطلب؟') }}')">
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
                                        <img src="{{ asset('branding/IsoOx-icons/crm.svg') }}" class="w-10 h-10 opacity-30" alt="">
                                        <p class="font-bold text-sm">{{ __('لا توجد طلبات عملاء مطابقة') }}</p>
                                        <a href="{{ route('customer-requests.create') }}" class="mt-2 px-3.5 py-1.5 rounded-lg bg-[#0E4DA4] text-white font-bold text-xs shadow-xs">
                                            {{ __('+ تسجيل أول طلب عميل') }}
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($requests->hasPages())
                <div class="p-3 border-t border-slate-200">
                    {{ $requests->links() }}
                </div>
            @endif
        </div>

    </div>
</div>
@endsection
