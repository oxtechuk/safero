@extends('layouts.app')

@section('title', __('عرض سعر: ') . $quotation->quotation_number)

@section('content')
<div class="max-w-5xl mx-auto px-3 sm:px-6 py-4 space-y-4">

    <!-- Top Action Bar (Hidden in Print) -->
    <div class="print:hidden no-print bg-white rounded-xl border border-slate-200 p-4 shadow-xs flex flex-wrap items-center justify-between gap-3">
        <div class="flex items-center gap-3">
            <a href="{{ route('quotations.index') }}" class="text-slate-400 hover:text-slate-600 transition">
                <svg class="w-5 h-5 rtl:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </a>
            <div>
                <div class="flex items-center gap-2">
                    <h1 class="text-base sm:text-xl font-black text-slate-900 font-mono">{{ $quotation->quotation_number }}</h1>
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold {{ $quotation->status === 'converted' ? 'bg-blue-100 text-blue-800' : ($quotation->status === 'accepted' ? 'bg-emerald-100 text-emerald-800' : ($quotation->status === 'sent' ? 'bg-blue-100 text-blue-800' : 'bg-slate-100 text-slate-700')) }}">
                        {{ $quotation->status === 'draft' ? 'مسودة' : ($quotation->status === 'sent' ? 'مرسل' : ($quotation->status === 'accepted' ? 'مقبول' : ($quotation->status === 'converted' ? 'تم التحويل لأمر شغل' : 'مرفوض'))) }}
                    </span>
                </div>
                <p class="text-xs text-slate-500 font-semibold">{{ $quotation->customer->name ?? '-' }}</p>
            </div>
        </div>

        <div class="flex items-center gap-2 flex-wrap">
            <!-- 1. Print A4 Button -->
            <button type="button" onclick="window.print()" class="px-3.5 py-2 rounded-lg bg-slate-800 hover:bg-slate-900 text-white font-bold text-xs shadow-xs transition flex items-center gap-1.5 active:scale-95 cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                <span>{{ __('طباعة A4 (Print)') }}</span>
            </button>

            <!-- 1.5 Send via WhatsApp as Invoice -->
            @php $waPhone = $quotation->resolveWhatsAppPhone(); @endphp
            <a href="{{ $quotation->whatsappUrl() }}"
               target="_blank"
               rel="noopener noreferrer"
               title="{{ $waPhone ? __('إرسال للعميل عبر واتساب: ') . $waPhone : __('إرسال عبر واتساب (رقم العميل غير مسجل، سيتم فتح قائمة جهات الاتصال)') }}"
               class="px-3.5 py-2 rounded-lg bg-[#25D366] hover:bg-[#1ebd5b] text-white font-bold text-xs shadow-xs transition flex items-center gap-1.5 active:scale-95">
                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M12.031 2c-5.516 0-9.969 4.453-9.969 9.969 0 1.766.469 3.484 1.344 5l-1.406 5.141 5.266-1.375c1.469.797 3.109 1.219 4.766 1.219 5.516 0 9.969-4.453 9.969-9.969s-4.453-9.985-9.969-9.985zm5.813 14.125c-.25.703-1.453 1.344-2 1.422-.531.078-1.203.109-1.938-.125-.453-.141-1.031-.328-1.766-.656-3.094-1.344-5.109-4.469-5.266-4.672-.156-.203-1.266-1.688-1.266-3.219 0-1.531.797-2.281 1.078-2.594.281-.312.609-.391.813-.391s.406 0 .594.016c.188.016.438-.078.688.531.25.609.859 2.094.938 2.25.078.156.125.344.031.547-.094.203-.141.328-.297.5-.156.172-.328.391-.469.516-.156.156-.312.328-.141.641.172.312.781 1.297 1.688 2.109 1.156 1.031 2.141 1.359 2.453 1.516.312.156.484.125.672-.078.188-.203.781-.906.984-1.219.203-.312.422-.266.703-.156.281.109 1.797.844 2.109 1s.516.234.594.359c.078.125.078.734-.172 1.438z"/></svg>
                <span>{{ __('إرسال واتساب كفاتورة') }}</span>
                @if($waPhone)
                    <span class="font-mono text-[10px] bg-white/20 px-1.5 py-0.5 rounded">{{ $waPhone }}</span>
                @endif
            </a>

            <!-- 2. Pipeline Action: Convert to Work Order (Inspection Task) -->
            @if($quotation->status !== 'converted')
                <form method="POST" action="{{ route('quotations.convert-to-work-order', $quotation) }}" onsubmit="return confirm('{{ __('هل تريد تحويل هذا العرض إلى أوامر شغل لفرق الفحص الميداني؟') }}')">
                    @csrf
                    <button type="submit" class="px-3.5 py-2 rounded-lg bg-gradient-to-r from-blue-700 to-blue-700 hover:from-blue-800 hover:to-blue-800 text-white font-bold text-xs shadow-xs transition flex items-center gap-1.5 active:scale-95 cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                        <span>{{ __('تحويل إلى أمر شغل (Work Order)') }}</span>
                    </button>
                </form>
            @endif

            <!-- 3. Pipeline Action: Convert to Invoice -->
            @if($quotation->invoices->count() === 0)
                <form method="POST" action="{{ route('quotations.convert-to-invoice', $quotation) }}" onsubmit="return confirm('{{ __('هل تريد إصدار فاتورة رسمية مطابقة لهذا العرض؟') }}')">
                    @csrf
                    <button type="submit" class="px-3.5 py-2 rounded-lg bg-[#006837] hover:bg-[#00502a] text-white font-bold text-xs shadow-xs transition flex items-center gap-1.5 active:scale-95 cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2zM10 8.5a.5.5 0 11-1 0 .5.5 0 011 0zm5 5a.5.5 0 11-1 0 .5.5 0 011 0z"/></svg>
                        <span>{{ __('تحويل إلى فاتورة (Invoice)') }}</span>
                    </button>
                </form>
            @endif

            <!-- Edit -->
            <a href="{{ route('quotations.edit', $quotation) }}" class="px-3 py-2 rounded-lg border border-slate-200 hover:bg-slate-50 text-slate-700 font-bold text-xs transition flex items-center gap-1">
                <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                <span>{{ __('تعديل') }}</span>
            </a>
        </div>
    </div>

    <!-- Connected Enterprise Pipeline Visualizer (Hidden in Print) -->
    <div class="print:hidden no-print bg-white rounded-xl border border-slate-200 p-4 shadow-xs">
        <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-3">{{ __('سلسلة العمليات المترابطة (Enterprise Workflow Chain)') }}</h3>
        <div class="grid grid-cols-2 sm:grid-cols-5 gap-2 text-center text-xs">
            
            <!-- Step 1: Request -->
            @php $req = $quotation->customerRequest; @endphp
            <div class="p-2.5 rounded-lg border {{ $req ? 'border-blue-500 bg-blue-50/50' : 'border-dashed border-slate-200 bg-slate-50/50' }} flex flex-col items-center">
                <span class="w-6 h-6 rounded-full {{ $req ? 'bg-blue-600 text-white' : 'bg-slate-200 text-slate-600' }} font-bold text-[11px] flex items-center justify-center mb-1">
                    {{ $req ? '✓' : '1' }}
                </span>
                <span class="font-bold {{ $req ? 'text-blue-900' : 'text-slate-500' }}">{{ __('1. طلب العميل') }}</span>
                @if($req)
                    <a href="{{ route('customer-requests.show', $req) }}" class="text-[10px] text-blue-700 font-mono font-bold hover:underline">{{ $req->request_number }}</a>
                @else
                    <span class="text-[10px] text-slate-400">{{ __('مباشر') }}</span>
                @endif
            </div>

            <!-- Step 2: Quotation -->
            <div class="p-2.5 rounded-lg border-2 border-blue-500 bg-blue-50/50 flex flex-col items-center">
                <span class="w-6 h-6 rounded-full bg-blue-600 text-white font-bold text-[11px] flex items-center justify-center mb-1">✓</span>
                <span class="font-bold text-blue-900">{{ __('2. عرض السعر') }}</span>
                <span class="text-[10px] text-blue-700 font-mono font-bold">{{ $quotation->quotation_number }}</span>
            </div>

            <!-- Step 3: Work Orders (Tasks) -->
            @php $taskCount = $quotation->inspectionTasks->count(); @endphp
            <div class="p-2.5 rounded-lg border {{ $taskCount > 0 ? 'border-blue-500 bg-blue-50/50' : 'border-dashed border-slate-200 bg-slate-50/50' }} flex flex-col items-center">
                <span class="w-6 h-6 rounded-full {{ $taskCount > 0 ? 'bg-blue-600 text-white' : 'bg-slate-200 text-slate-600' }} font-bold text-[11px] flex items-center justify-center mb-1">
                    {{ $taskCount > 0 ? '✓' : '3' }}
                </span>
                <span class="font-bold {{ $taskCount > 0 ? 'text-blue-900' : 'text-slate-500' }}">{{ __('3. أمر الشغل') }}</span>
                <span class="text-[10px] {{ $taskCount > 0 ? 'text-blue-700 font-bold' : 'text-slate-400' }}">
                    {{ $taskCount > 0 ? "{$taskCount} مهام فحص" : __('معلق') }}
                </span>
            </div>

            <!-- Step 4: Certificates -->
            @php $certCount = $quotation->certificates->count(); @endphp
            <div class="p-2.5 rounded-lg border {{ $certCount > 0 ? 'border-emerald-500 bg-emerald-50/50' : 'border-dashed border-slate-200 bg-slate-50/50' }} flex flex-col items-center">
                <span class="w-6 h-6 rounded-full {{ $certCount > 0 ? 'bg-emerald-600 text-white' : 'bg-slate-200 text-slate-600' }} font-bold text-[11px] flex items-center justify-center mb-1">
                    {{ $certCount > 0 ? '✓' : '4' }}
                </span>
                <span class="font-bold {{ $certCount > 0 ? 'text-emerald-900' : 'text-slate-500' }}">{{ __('4. الشهادات') }}</span>
                <span class="text-[10px] {{ $certCount > 0 ? 'text-emerald-700 font-bold' : 'text-slate-400' }}">
                    {{ $certCount > 0 ? "{$certCount} شهادة صادرة" : __('بعد الفحص') }}
                </span>
            </div>

            <!-- Step 5: Invoices -->
            @php $invoice = $quotation->invoices->first(); @endphp
            <div class="p-2.5 rounded-lg border {{ $invoice ? 'border-emerald-500 bg-emerald-50/50' : 'border-dashed border-slate-200 bg-slate-50/50' }} flex flex-col items-center">
                <span class="w-6 h-6 rounded-full {{ $invoice ? 'bg-emerald-600 text-white' : 'bg-slate-200 text-slate-600' }} font-bold text-[11px] flex items-center justify-center mb-1">
                    {{ $invoice ? '✓' : '5' }}
                </span>
                <span class="font-bold {{ $invoice ? 'text-emerald-900' : 'text-slate-500' }}">{{ __('5. الفاتورة') }}</span>
                @if($invoice)
                    <a href="{{ route('invoices.show', $invoice) }}" class="text-[10px] text-emerald-700 font-mono font-bold hover:underline">{{ $invoice->invoice_number }}</a>
                @else
                    <span class="text-[10px] text-slate-400">{{ __('معلق') }}</span>
                @endif
            </div>
        </div>
    </div>

    <!-- Official A4 Quotation Sheet (Print-Ready) -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-10 text-slate-800 space-y-6 print:border-none print:shadow-none print:p-0 print:m-0">
        
        <!-- Header with Corporate Branding -->
        <div class="flex items-start justify-between border-b-2 border-slate-800 pb-5 gap-4">
            <div class="flex items-center gap-3">
                <img src="{{ asset(ltrim(setting('logo_path', 'branding/safero_logo.jpg'), '/')) }}" class="h-16 w-auto object-contain" alt="Logo">
                <div>
                    <h2 class="text-base sm:text-lg font-black text-slate-900 leading-tight">
                        {{ setting('company_name_ar', 'شركة سافيرو للخدمات والاستشارات الهندسية') }}
                    </h2>
                    <p class="text-xs text-slate-500 font-en font-bold">
                        {{ setting('company_name_en', 'SAFERO Engineering Services & Inspection') }}
                    </p>
                    <span class="text-[10px] text-slate-400 block mt-0.5 font-mono">
                        {{ setting('company_address', 'جمهورية مصر العربية - القاهرة') }} &bull; {{ setting('company_phone', '010XXXXXXXX') }}
                    </span>
                </div>
            </div>

            <div class="text-end">
                <span class="inline-block px-3 py-1 bg-[#0E4DA4] text-white font-black text-sm uppercase tracking-wider rounded">
                    {{ __('عرض سعر فني ومالي') }}
                </span>
                <span class="block text-xs font-mono font-bold text-slate-500 mt-1">QUOTATION</span>
                <span class="font-mono text-sm font-black text-slate-900 block">{{ $quotation->quotation_number }}</span>
            </div>
        </div>

        <!-- Meta Information: Customer & Quotation Details -->
        <div class="grid grid-cols-2 gap-4 text-xs bg-slate-50/80 p-4 rounded-xl border border-slate-200">
            <!-- Customer Side -->
            <div class="space-y-1">
                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">{{ __('إلى السادة / العميل:') }}</span>
                <p class="font-extrabold text-sm text-slate-900">{{ $quotation->customer->name ?? '-' }}</p>
                @if($quotation->customer && $quotation->customer->company_name)
                    <p class="font-semibold text-slate-700">{{ $quotation->customer->company_name }}</p>
                @endif
                @if($quotation->customerRequest && $quotation->customerRequest->contact_person)
                    <p class="text-slate-600">{{ __('عناية:') }} {{ $quotation->customerRequest->contact_person }}</p>
                @endif
                @if($quotation->customer && $quotation->customer->phone)
                    <p class="font-mono text-slate-500">{{ $quotation->customer->phone }}</p>
                @endif
            </div>

            <!-- Quotation Side -->
            <div class="space-y-1 text-end">
                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">{{ __('بيانات العرض:') }}</span>
                <p><span class="text-slate-500">{{ __('تاريخ الإصدار:') }}</span> <span class="font-mono font-bold">{{ $quotation->quotation_date ? $quotation->quotation_date->format('Y-m-d') : '-' }}</span></p>
                <p><span class="text-slate-500">{{ __('صالح حتى:') }}</span> <span class="font-mono font-bold text-red-700">{{ $quotation->valid_until ? $quotation->valid_until->format('Y-m-d') : '-' }}</span></p>
                @if($quotation->customerRequest)
                    <p><span class="text-slate-500">{{ __('إشارة لطلبكم:') }}</span> <span class="font-mono font-bold text-blue-700">{{ $quotation->customerRequest->request_number }}</span></p>
                @endif
                <p><span class="text-slate-500">{{ __('العملة:') }}</span> <span class="font-bold">{{ $quotation->currency }}</span></p>
            </div>
        </div>

        <!-- Introduction Statement -->
        <div class="text-xs text-slate-700 leading-relaxed">
            {{ __('بناءً على طلبكم الكريم، يسر شركة سافيرو للخدمات والاستشارات الهندسية أن تقدم لكم عرض الأسعار الخاص بأعمال الفحص الهندسي والمعايرة وإصدار شهادات الصلاحية المعتمدة طبقاً لأحدث المواصفات القياسية الدولية، على النحو التالي:') }}
        </div>

        <!-- Line Items Table -->
        <div class="overflow-hidden border border-slate-200 rounded-xl">
            <table class="w-full text-right text-xs">
                <thead class="bg-slate-800 text-white font-bold">
                    <tr>
                        <th class="py-2.5 px-3 w-10 text-center">#</th>
                        <th class="py-2.5 px-3">{{ __('بيان المعدة / الخدمة') }}</th>
                        <th class="py-2.5 px-3">{{ __('المواصفة الفنية') }}</th>
                        <th class="py-2.5 px-3 text-center w-16">{{ __('الكمية') }}</th>
                        <th class="py-2.5 px-3 text-center w-24 font-mono">{{ __('الفئة') }}</th>
                        <th class="py-2.5 px-3 text-center w-28 font-mono">{{ __('الإجمالي') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @foreach($quotation->items as $idx => $item)
                        <tr class="{{ $idx % 2 === 0 ? 'bg-white' : 'bg-slate-50/50' }}">
                            <td class="py-2.5 px-3 text-center font-mono text-slate-400 font-bold">{{ $idx + 1 }}</td>
                            <td class="py-2.5 px-3">
                                <span class="font-bold text-slate-900 block">{{ $item->item_name }}</span>
                                @if($item->description)
                                    <span class="text-[11px] text-slate-500 block">{{ $item->description }}</span>
                                @endif
                            </td>
                            <td class="py-2.5 px-3 font-mono text-slate-600 font-en">
                                {{ $item->equipment_type ?: '-' }}
                            </td>
                            <td class="py-2.5 px-3 text-center font-mono font-bold text-slate-800">
                                {{ $item->quantity }}
                            </td>
                            <td class="py-2.5 px-3 text-center font-mono font-semibold text-slate-800">
                                {{ number_format($item->unit_price, 2) }}
                            </td>
                            <td class="py-2.5 px-3 text-center font-mono font-black text-slate-900">
                                {{ number_format($item->total_price, 2) }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Totals & Financial Breakdown -->
        <div class="flex flex-col sm:flex-row justify-between items-start gap-4 pt-2">
            <!-- Payment & Work Scope on Left -->
            <div class="flex-1 space-y-2 text-xs">
                @if($quotation->payment_terms)
                    <div class="p-2.5 bg-slate-50 rounded-lg border border-slate-200">
                        <span class="font-bold text-slate-700 block mb-0.5">{{ __('شروط السداد:') }}</span>
                        <p class="text-slate-600">{{ $quotation->payment_terms }}</p>
                    </div>
                @endif

                @if($quotation->scope_of_work)
                    <div class="p-2.5 bg-blue-50/50 rounded-lg border border-blue-100">
                        <span class="font-bold text-blue-900 block mb-0.5">{{ __('نطاق الأعمال المشمول:') }}</span>
                        <p class="text-slate-700 whitespace-pre-line">{{ $quotation->scope_of_work }}</p>
                    </div>
                @endif

                @php
                    $qBankName = setting('bank_name', 'البنك الأهلي المصري (NBE)');
                    $qBankBranch = setting('bank_branch');
                    $qBankAccName = setting('bank_account_name');
                    $qBankAccNo = setting('bank_account_number');
                    $qBankSwift = setting('bank_swift', 'NBEGEGCX');
                    $qBankIban = setting('bank_iban', 'EG940003000000000123456789001');
                    $qInstapay = setting('instapay_address');
                    $qHasBank = filled($qBankName) || filled($qBankBranch) || filled($qBankAccName) || filled($qBankAccNo) || filled($qBankSwift) || filled($qBankIban) || filled($qInstapay);
                @endphp
                @if(setting('show_bank_details_on_quotation', false) && $qHasBank)
                    <div class="p-2.5 rounded-lg border border-slate-200 space-y-1">
                        <div class="font-bold text-slate-800 text-[11px]">{{ __('بيانات التحويل البنكي (Bank Details):') }}</div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-3 gap-y-0.5 text-[10.5px] text-slate-600 font-mono">
                            @if(filled($qBankName))
                                <div>{{ __('البنك:') }} <strong class="text-slate-800">{{ $qBankName }}</strong>{{ filled($qBankBranch) ? ' - ' . $qBankBranch : '' }}</div>
                            @endif
                            @if(filled($qBankSwift))
                                <div>SWIFT: <strong class="text-slate-800" dir="ltr">{{ $qBankSwift }}</strong></div>
                            @endif
                            @if(filled($qBankAccName))
                                <div class="sm:col-span-2">{{ __('المستفيد:') }} <strong class="text-slate-800">{{ $qBankAccName }}</strong></div>
                            @endif
                            @if(filled($qBankAccNo))
                                <div class="sm:col-span-2">{{ __('رقم الحساب:') }} <strong class="text-slate-900" dir="ltr">{{ $qBankAccNo }}</strong></div>
                            @endif
                            @if(filled($qBankIban))
                                <div class="sm:col-span-2">IBAN: <strong class="text-slate-900" dir="ltr">{{ $qBankIban }}</strong></div>
                            @endif
                            @if(filled($qInstapay))
                                <div class="sm:col-span-2">InstaPay: <strong class="text-slate-900" dir="ltr">{{ $qInstapay }}</strong></div>
                            @endif
                        </div>
                    </div>
                @endif
            </div>

            <!-- Financial Calculation Table on Right -->
            <div class="w-full sm:w-72 bg-slate-50 rounded-xl border border-slate-200 p-3.5 space-y-2 text-xs">
                <div class="flex items-center justify-between">
                    <span class="text-slate-600">{{ __('المجموع قبل الخصم:') }}</span>
                    <span class="font-mono font-bold">{{ number_format($quotation->subtotal, 2) }} {{ $quotation->currency }}</span>
                </div>

                @if($quotation->discount_amount > 0)
                    <div class="flex items-center justify-between text-red-700 pt-1 border-t border-slate-200">
                        <span>{{ __('الخصم الممنوح:') }}</span>
                        <span class="font-mono font-bold">- {{ number_format($quotation->discount_amount, 2) }} {{ $quotation->currency }}</span>
                    </div>
                @endif

                @if($quotation->tax_amount > 0)
                    <div class="flex items-center justify-between pt-1 border-t border-slate-200">
                        <span class="text-slate-600">{{ __('ضريبة القيمة المضافة') }} ({{ $quotation->tax_rate }}%):</span>
                        <span class="font-mono font-bold">+ {{ number_format($quotation->tax_amount, 2) }} {{ $quotation->currency }}</span>
                    </div>
                @endif

                <div class="flex items-center justify-between pt-2 border-t-2 border-slate-300 font-black text-sm text-[#0E4DA4]">
                    <span>{{ __('الإجمالي النهائي:') }}</span>
                    <span class="font-mono text-base">{{ number_format($quotation->total_amount, 2) }} {{ $quotation->currency }}</span>
                </div>
            </div>
        </div>

        <!-- Terms and Conditions -->
        @if($quotation->terms_conditions)
            <div class="pt-4 border-t border-slate-200 text-xs text-slate-600 space-y-1">
                <span class="font-bold text-slate-800 block">{{ __('الشروط والأحكام العامة:') }}</span>
                <p class="whitespace-pre-line leading-relaxed text-[11px]">{{ $quotation->terms_conditions }}</p>
            </div>
        @endif

        <!-- Signatures & Seals Block -->
        <div class="pt-6 border-t border-slate-200 grid grid-cols-2 gap-6 text-center text-xs">
            <div class="space-y-12">
                <span class="font-bold text-slate-700 block">{{ __('إدارة العمليات والاعتماد الهندسي') }}</span>
                <div class="border-b border-dashed border-slate-400 w-44 mx-auto"></div>
                <span class="text-[11px] text-slate-500 font-semibold">{{ setting('company_name_ar', 'شركة سافيرو الهندسية') }}</span>
            </div>

            <div class="space-y-12">
                <span class="font-bold text-slate-700 block">{{ __('موافقة واعتماد العميل') }}</span>
                <div class="border-b border-dashed border-slate-400 w-44 mx-auto"></div>
                <span class="text-[11px] text-slate-500 font-semibold">{{ $quotation->customer->name ?? __('التوقيع والختم') }}</span>
            </div>
        </div>
    </div>

    <!-- Related Operational Records (Under the Sheet) -->
    @if($quotation->inspectionTasks->count() > 0 || $quotation->invoices->count() > 0)
        <div class="print:hidden no-print space-y-4">
            <!-- Inspection Tasks (Work Orders) -->
            @if($quotation->inspectionTasks->count() > 0)
                <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-xs space-y-3">
                    <h3 class="font-bold text-sm text-slate-800 flex items-center gap-2">
                        <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                        <span>{{ __('أوامر الشغل ومهام الفحص الناتجة عن هذا العرض:') }}</span>
                    </h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs">
                        @foreach($quotation->inspectionTasks as $task)
                            <div class="p-3 bg-slate-50 rounded-lg border border-slate-200 flex items-center justify-between">
                                <div>
                                    <span class="font-mono font-bold text-blue-700 block">{{ $task->task_number }}</span>
                                    <span class="text-slate-800 font-semibold">{{ $task->equipment_name }}</span>
                                </div>
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $task->status === 'completed' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                    {{ $task->status }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Invoices -->
            @if($quotation->invoices->count() > 0)
                <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-xs space-y-3">
                    <h3 class="font-bold text-sm text-slate-800 flex items-center gap-2">
                        <img src="{{ asset('branding/IsoOx-icons/account.svg') }}" class="w-4 h-4 object-contain" alt="">
                        <span>{{ __('الفواتير الصادرة المرتبطة بهذا العرض:') }}</span>
                    </h3>
                    <div class="space-y-2 text-xs">
                        @foreach($quotation->invoices as $inv)
                            <div class="p-3 bg-emerald-50/50 rounded-lg border border-emerald-200 flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <a href="{{ route('invoices.show', $inv) }}" class="font-mono font-bold text-emerald-800 hover:underline">
                                        {{ $inv->invoice_number }}
                                    </a>
                                    <span class="text-slate-500 font-mono">{{ $inv->invoice_date ? $inv->invoice_date->format('Y-m-d') : '' }}</span>
                                </div>
                                <div class="flex items-center gap-3">
                                    <span class="font-mono font-black text-slate-900">{{ number_format($inv->total_amount, 2) }} ج.م</span>
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $inv->payment_status === 'paid' ? 'bg-emerald-200 text-emerald-900' : 'bg-amber-100 text-amber-900' }}">
                                        {{ $inv->payment_status }}
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    @endif

</div>
@endsection
