@extends('layouts.app')

@section('title', __('طلب عميل: ') . $customerRequest->request_number)

@section('content')
<div class="max-w-5xl mx-auto px-3 sm:px-6 py-4 space-y-4">

    <!-- Top Navigation & Actions Bar -->
    <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-xs flex flex-wrap items-center justify-between gap-3">
        <div class="flex items-center gap-3">
            <a href="{{ route('customer-requests.index') }}" class="text-slate-400 hover:text-slate-600 transition">
                <svg class="w-5 h-5 rtl:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </a>
            <div>
                <div class="flex items-center gap-2">
                    <h1 class="text-base sm:text-xl font-black text-slate-900 font-mono">{{ $customerRequest->request_number }}</h1>
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold {{ $customerRequest->status === 'approved' ? 'bg-emerald-100 text-emerald-800' : ($customerRequest->status === 'quoted' ? 'bg-blue-100 text-blue-800' : 'bg-amber-100 text-amber-800') }}">
                        {{ $customerRequest->status === 'pending' ? 'قيد المراجعة' : ($customerRequest->status === 'quoted' ? 'تم التسعير' : ($customerRequest->status === 'approved' ? 'معتمد' : $customerRequest->status)) }}
                    </span>
                </div>
                <p class="text-xs text-slate-500 font-semibold">{{ $customerRequest->customer->name ?? '-' }} &bull; {{ $customerRequest->subject }}</p>
            </div>
        </div>

        <div class="flex items-center gap-2 flex-wrap">
            <!-- Pipeline Action: Convert to Quotation -->
            <a href="{{ route('quotations.create', ['customer_request_id' => $customerRequest->id]) }}" 
               class="px-4 py-2 rounded-lg bg-gradient-to-r from-purple-700 to-indigo-700 hover:from-purple-800 hover:to-indigo-800 text-white font-bold text-xs sm:text-sm shadow-xs transition flex items-center gap-1.5 active:scale-95">
                <img src="{{ asset('branding/IsoOx-icons/sales.svg') }}" class="w-4 h-4 object-contain brightness-0 invert" alt="">
                <span>{{ __('+ إنشاء عرض سعر (Create Quotation)') }}</span>
            </a>

            <a href="{{ route('customer-requests.edit', $customerRequest) }}" 
               class="px-3 py-2 rounded-lg border border-slate-200 hover:bg-slate-50 text-slate-700 font-bold text-xs transition flex items-center gap-1">
                <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                <span>{{ __('تعديل') }}</span>
            </a>

            <form method="POST" action="{{ route('customer-requests.destroy', $customerRequest) }}" onsubmit="return confirm('{{ __('هل تريد حذف هذا الطلب نهائياً؟') }}')">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-2.5 py-2 rounded-lg border border-red-200 hover:bg-red-50 text-red-600 font-bold text-xs transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                </button>
            </form>
        </div>
    </div>

    <!-- Connected Pipeline Progress Visualizer -->
    <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-xs">
        <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-3">{{ __('مراحل مسار العمل (Pipeline Status)') }}</h3>
        <div class="grid grid-cols-2 sm:grid-cols-5 gap-2 text-center text-xs">
            
            <!-- Step 1: Customer Request -->
            <div class="p-2.5 rounded-lg border-2 border-blue-500 bg-blue-50/50 flex flex-col items-center">
                <span class="w-6 h-6 rounded-full bg-blue-600 text-white font-bold text-[11px] flex items-center justify-center mb-1">✓</span>
                <span class="font-bold text-blue-900">{{ __('1. طلب العميل') }}</span>
                <span class="text-[10px] text-blue-700 font-mono">{{ $customerRequest->request_number }}</span>
            </div>

            <!-- Step 2: Quotation -->
            @php $quotation = $customerRequest->quotations->first(); @endphp
            <div class="p-2.5 rounded-lg border {{ $quotation ? 'border-purple-500 bg-purple-50/50' : 'border-dashed border-slate-200 bg-slate-50/50' }} flex flex-col items-center">
                <span class="w-6 h-6 rounded-full {{ $quotation ? 'bg-purple-600 text-white' : 'bg-slate-200 text-slate-600' }} font-bold text-[11px] flex items-center justify-center mb-1">
                    {{ $quotation ? '✓' : '2' }}
                </span>
                <span class="font-bold {{ $quotation ? 'text-purple-900' : 'text-slate-500' }}">{{ __('2. عرض السعر') }}</span>
                @if($quotation)
                    <a href="{{ route('quotations.show', $quotation) }}" class="text-[10px] text-purple-700 font-mono font-bold hover:underline">{{ $quotation->quotation_number }}</a>
                @else
                    <span class="text-[10px] text-slate-400">{{ __('معلق') }}</span>
                @endif
            </div>

            <!-- Step 3: Work Orders (Tasks) -->
            @php $taskCount = $customerRequest->inspectionTasks->count(); @endphp
            <div class="p-2.5 rounded-lg border {{ $taskCount > 0 ? 'border-indigo-500 bg-indigo-50/50' : 'border-dashed border-slate-200 bg-slate-50/50' }} flex flex-col items-center">
                <span class="w-6 h-6 rounded-full {{ $taskCount > 0 ? 'bg-indigo-600 text-white' : 'bg-slate-200 text-slate-600' }} font-bold text-[11px] flex items-center justify-center mb-1">
                    {{ $taskCount > 0 ? '✓' : '3' }}
                </span>
                <span class="font-bold {{ $taskCount > 0 ? 'text-indigo-900' : 'text-slate-500' }}">{{ __('3. أوامر الشغل') }}</span>
                <span class="text-[10px] {{ $taskCount > 0 ? 'text-indigo-700 font-bold' : 'text-slate-400' }}">
                    {{ $taskCount > 0 ? "{$taskCount} مهام فحص" : __('معلق') }}
                </span>
            </div>

            <!-- Step 4: Certificates -->
            <div class="p-2.5 rounded-lg border border-dashed border-slate-200 bg-slate-50/50 flex flex-col items-center">
                <span class="w-6 h-6 rounded-full bg-slate-200 text-slate-600 font-bold text-[11px] flex items-center justify-center mb-1">4</span>
                <span class="font-bold text-slate-500">{{ __('4. الشهادات المعتمدة') }}</span>
                <span class="text-[10px] text-slate-400">{{ __('تولد من المهام') }}</span>
            </div>

            <!-- Step 5: Invoices -->
            @php $invoiceCount = $customerRequest->invoices->count(); @endphp
            <div class="p-2.5 rounded-lg border {{ $invoiceCount > 0 ? 'border-emerald-500 bg-emerald-50/50' : 'border-dashed border-slate-200 bg-slate-50/50' }} flex flex-col items-center">
                <span class="w-6 h-6 rounded-full {{ $invoiceCount > 0 ? 'bg-emerald-600 text-white' : 'bg-slate-200 text-slate-600' }} font-bold text-[11px] flex items-center justify-center mb-1">
                    {{ $invoiceCount > 0 ? '✓' : '5' }}
                </span>
                <span class="font-bold {{ $invoiceCount > 0 ? 'text-emerald-900' : 'text-slate-500' }}">{{ __('5. الفواتير والتحصيل') }}</span>
                <span class="text-[10px] {{ $invoiceCount > 0 ? 'text-emerald-700 font-bold' : 'text-slate-400' }}">
                    {{ $invoiceCount > 0 ? "{$invoiceCount} فاتورة" : __('معلق') }}
                </span>
            </div>
        </div>
    </div>

    <!-- Request Details Cards -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
        
        <!-- Left: Primary Details (2 cols) -->
        <div class="lg:col-span-2 space-y-4">
            
            <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-xs space-y-4">
                <h3 class="font-bold text-sm text-slate-800 border-b border-slate-100 pb-2 flex items-center gap-2">
                    <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>{{ __('المعلومات الفنية والبيان المطلوب') }}</span>
                </h3>

                <div class="grid grid-cols-2 gap-3 text-xs">
                    <div>
                        <span class="text-slate-400 block">{{ __('نوع الخدمة:') }}</span>
                        <span class="font-bold text-slate-800">
                            {{ $customerRequest->service_type === 'inspection' ? 'فحص هندسي ومعايرة' : ($customerRequest->service_type === 'training' ? 'تدريب واعتماد' : 'استشارات') }}
                        </span>
                    </div>
                    <div>
                        <span class="text-slate-400 block">{{ __('درجة الأولوية:') }}</span>
                        <span class="font-bold text-slate-800">{{ $customerRequest->priority }}</span>
                    </div>
                    <div>
                        <span class="text-slate-400 block">{{ __('تاريخ استلام الطلب:') }}</span>
                        <span class="font-mono text-slate-700">{{ $customerRequest->request_date ? $customerRequest->request_date->format('Y-m-d') : '-' }}</span>
                    </div>
                    <div>
                        <span class="text-slate-400 block">{{ __('التاريخ المستهدف للإنجاز:') }}</span>
                        <span class="font-mono text-slate-700">{{ $customerRequest->target_date ? $customerRequest->target_date->format('Y-m-d') : '-' }}</span>
                    </div>
                </div>

                @if($customerRequest->equipment_details)
                    <div class="pt-3 border-t border-slate-100">
                        <span class="text-xs font-bold text-slate-700 block mb-1">{{ __('بيان المعدات المراد فحصها:') }}</span>
                        <div class="p-3 bg-slate-50 rounded-lg text-xs font-mono whitespace-pre-line text-slate-800 border border-slate-100">
                            {{ $customerRequest->equipment_details }}
                        </div>
                    </div>
                @endif

                @if($customerRequest->scope_of_work)
                    <div class="pt-3 border-t border-slate-100">
                        <span class="text-xs font-bold text-slate-700 block mb-1">{{ __('نطاق الأعمال والشروط الفنية:') }}</span>
                        <div class="p-3 bg-blue-50/50 rounded-lg text-xs whitespace-pre-line text-slate-800 border border-blue-100">
                            {{ $customerRequest->scope_of_work }}
                        </div>
                    </div>
                @endif

                @if($customerRequest->notes)
                    <div class="pt-3 border-t border-slate-100">
                        <span class="text-xs font-bold text-slate-700 block mb-1">{{ __('ملاحظات:') }}</span>
                        <p class="text-xs text-slate-600">{{ $customerRequest->notes }}</p>
                    </div>
                @endif
            </div>

            <!-- Linked Quotations Section -->
            <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-xs space-y-3">
                <div class="flex items-center justify-between border-b border-slate-100 pb-2">
                    <h3 class="font-bold text-sm text-slate-800 flex items-center gap-2">
                        <img src="{{ asset('branding/odoo-icons/sale_management - sale.svg') }}" class="w-4 h-4 object-contain" alt="">
                        <span>{{ __('عروض الأسعار الصادرة لهذا الطلب') }}</span>
                    </h3>
                    <a href="{{ route('quotations.create', ['customer_request_id' => $customerRequest->id]) }}" class="text-xs text-purple-700 hover:underline font-bold">
                        {{ __('+ عرض سعر جديد') }}
                    </a>
                </div>

                @forelse($customerRequest->quotations as $quotation)
                    <div class="p-3 bg-slate-50 rounded-lg border border-slate-200 flex items-center justify-between gap-3 text-xs flex-wrap">
                        <div>
                            <a href="{{ route('quotations.show', $quotation) }}" class="font-mono font-bold text-purple-700 hover:underline text-sm">
                                {{ $quotation->quotation_number }}
                            </a>
                            <span class="text-slate-400 block text-[11px]">{{ $quotation->quotation_date ? $quotation->quotation_date->format('Y-m-d') : '' }}</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="font-mono font-black text-slate-900 text-sm">
                                {{ number_format($quotation->total_amount, 2) }} {{ $quotation->currency }}
                            </span>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $quotation->status === 'accepted' || $quotation->status === 'converted' ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-700' }}">
                                {{ $quotation->status }}
                            </span>
                            <a href="{{ route('quotations.show', $quotation) }}" class="px-2.5 py-1 rounded bg-[#0E4DA4] text-white font-bold text-[11px] hover:bg-blue-800">
                                {{ __('عرض') }}
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="py-6 text-center text-slate-400 text-xs">
                        <p>{{ __('لم يتم إصدار عرض سعر لهذا الطلب حتى الآن.') }}</p>
                        <a href="{{ route('quotations.create', ['customer_request_id' => $customerRequest->id]) }}" class="inline-block mt-2 px-3 py-1.5 rounded-lg bg-purple-700 text-white font-bold text-xs shadow-xs hover:bg-purple-800">
                            {{ __('إنشاء عرض سعر الآن') }}
                        </a>
                    </div>
                @endforelse
            </div>

            <!-- Linked Tasks (Work Orders) -->
            @if($customerRequest->inspectionTasks->count() > 0)
                <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-xs space-y-3">
                    <h3 class="font-bold text-sm text-slate-800 border-b border-slate-100 pb-2 flex items-center gap-2">
                        <svg class="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                        <span>{{ __('أوامر الشغل ومهام الفحص الميداني') }}</span>
                    </h3>
                    <div class="space-y-2">
                        @foreach($customerRequest->inspectionTasks as $task)
                            <div class="p-2.5 bg-slate-50 rounded-lg border border-slate-200 flex items-center justify-between text-xs">
                                <div>
                                    <span class="font-mono font-bold text-indigo-700">{{ $task->task_number }}</span>
                                    <span class="text-slate-600 font-semibold ms-2">{{ $task->equipment_name }}</span>
                                </div>
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $task->status === 'completed' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                    {{ $task->status }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <!-- Right: Customer Info Sidebar -->
        <div class="space-y-4">
            <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-xs space-y-3">
                <h3 class="font-bold text-sm text-slate-800 border-b border-slate-100 pb-2 flex items-center gap-2">
                    <img src="{{ asset('branding/IsoOx-icons/crm.svg') }}" class="w-4 h-4 object-contain" alt="">
                    <span>{{ __('بيانات العميل والتواصل') }}</span>
                </h3>

                <div class="space-y-2 text-xs">
                    <div>
                        <span class="text-slate-400 block">{{ __('اسم العميل:') }}</span>
                        <a href="{{ route('customers.show', $customerRequest->customer_id) }}" class="font-bold text-blue-700 hover:underline">
                            {{ $customerRequest->customer->name ?? '-' }}
                        </a>
                    </div>
                    @if($customerRequest->customer->company_name)
                        <div>
                            <span class="text-slate-400 block">{{ __('الشركة:') }}</span>
                            <span class="font-bold text-slate-800">{{ $customerRequest->customer->company_name }}</span>
                        </div>
                    @endif
                    @if($customerRequest->contact_person)
                        <div>
                            <span class="text-slate-400 block">{{ __('مسؤول الاتصال:') }}</span>
                            <span class="font-semibold text-slate-800">{{ $customerRequest->contact_person }}</span>
                        </div>
                    @endif
                    @if($customerRequest->contact_phone)
                        <div>
                            <span class="text-slate-400 block">{{ __('الهاتف / واتساب:') }}</span>
                            <span class="font-mono font-bold text-slate-800">{{ $customerRequest->contact_phone }}</span>
                        </div>
                    @endif
                    @if($customerRequest->contact_email)
                        <div>
                            <span class="text-slate-400 block">{{ __('البريد:') }}</span>
                            <span class="font-mono text-slate-700">{{ $customerRequest->contact_email }}</span>
                        </div>
                    @endif
                    @if($customerRequest->location)
                        <div>
                            <span class="text-slate-400 block">{{ __('الموقع الميداني:') }}</span>
                            <span class="text-slate-800">{{ $customerRequest->location }}</span>
                        </div>
                    @endif
                </div>

                <div class="pt-3 border-t border-slate-100 text-[11px] text-slate-400">
                    <span class="block">{{ __('سجل بواسطة:') }} {{ $customerRequest->creator->name ?? 'System' }}</span>
                    <span class="block">{{ __('تاريخ الإنشاء:') }} {{ $customerRequest->created_at->format('Y-m-d H:i') }}</span>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
