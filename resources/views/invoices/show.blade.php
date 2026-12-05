@extends('layouts.app')

@section('title', __('فاتورة ضريبية: ') . $invoice->invoice_number)
@section('hide_bottom_nav', '1')

@section('content')
<div class="space-y-4 pb-12 print:p-0 print:m-0 print:space-y-0">

    <!-- ================= SCREEN-ONLY ACTIONS TOOLBAR ================= -->
    <div class="print:hidden no-print bg-white border-b border-slate-200 px-4 sm:px-6 lg:px-8 py-3 shadow-2xs">
        <div class="max-w-5xl mx-auto flex items-center justify-between flex-wrap gap-3">
            
            <!-- Left Info & Navigation -->
            <div class="flex items-center gap-3">
                <a href="{{ route('invoices.index') }}" 
                   class="p-2 rounded-lg bg-slate-100 text-slate-700 hover:bg-slate-200 transition flex items-center justify-center"
                   title="{{ __('الرجوع لسجل الفواتير') }}">
                    <svg class="w-4 h-4 rtl:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                    </svg>
                </a>
                <div>
                    <div class="flex items-center gap-2 flex-wrap">
                        <span class="px-2 py-0.5 rounded text-xs font-black font-mono bg-slate-100 text-slate-800 border border-slate-200">
                            {{ $invoice->invoice_number }}
                        </span>
                        <h1 class="text-sm sm:text-base font-black text-slate-900">{{ __('معاينة وطباعة الفاتورة') }}</h1>
                        
                        @if($invoice->payment_status === 'paid')
                            <span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                {{ __('مدفوع بالكامل') }}
                            </span>
                        @elseif($invoice->payment_status === 'partial')
                            <span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                {{ __('سداد جزئي') }}
                            </span>
                        @else
                            <span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                {{ __('مستحقة السداد') }}
                            </span>
                        @endif
                    </div>
                    <p class="text-xs text-slate-500 mt-0.5">
                        {{ __('العميل:') }} <strong class="text-slate-800">{{ $invoice->customer->name }}</strong>
                        &bull; <span class="font-mono">{{ $invoice->invoice_date->format('Y-m-d') }}</span>
                    </p>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex items-center gap-2 flex-wrap">
                <a href="{{ route('invoices.edit', $invoice) }}" 
                   class="px-3 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-bold transition flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                    <span>{{ __('تعديل') }}</span>
                </a>

                @if(auth()->user()?->isAdmin())
                    <a href="{{ route('settings.index', ['tab' => 'billing']) }}" 
                       class="px-3 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-bold transition flex items-center gap-1.5"
                       title="{{ __('ضبط بيانات الحساب البنكي وشروط الفاتورة') }}">
                        <img src="{{ asset('branding/IsoOx-icons/account.svg') }}" class="w-3.5 h-3.5 object-contain" alt="Billing Settings">
                        <span>{{ __('إعدادات البنك والفاتورة') }}</span>
                    </a>

                    <form action="{{ route('invoices.destroy', $invoice) }}" method="POST" class="inline" onsubmit="return confirm('{{ __('هل أنت متأكد من حذف هذه الفاتورة نهائياً؟') }}');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                                class="px-3 py-1.5 rounded-lg border border-red-200 bg-red-50 hover:bg-red-600 text-red-600 hover:text-white text-xs font-bold transition flex items-center gap-1.5 cursor-pointer">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            <span>{{ __('حذف') }}</span>
                        </button>
                    </form>
                @endif

                <button type="button" onclick="window.print()" 
                        class="px-4 py-1.5 rounded-lg bg-[#0E4DA4] hover:bg-[#0a3a7d] text-white text-xs font-bold transition flex items-center gap-1.5 shadow-xs cursor-pointer active:scale-95">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                    </svg>
                    <span>{{ __('طباعة / PDF (A4)') }}</span>
                </button>
            </div>
        </div>
    </div>

    <!-- ================= ODOO-STYLE EXECUTIVE A4 INVOICE SHEET ================= -->
    <div class="print:p-0 print:m-0 flex justify-center py-4 sm:py-6 px-2 sm:px-4 bg-slate-100 print:bg-white min-h-screen">
        
        <div class="invoice-sheet bg-white border border-slate-200 print:border-0 rounded-xl print:rounded-none p-6 sm:p-8 shadow-md print:shadow-none w-full max-w-[210mm] relative text-slate-800 box-border flex flex-col justify-between">
            
            <!-- Subtle Odoo Plum Top Accent Line -->
            <div class="absolute top-0 left-0 right-0 h-1 bg-[#0E4DA4] rounded-t-xl print:rounded-none"></div>

            <div>
                <!-- 1. TOP LETTERHEAD: Company Logo/Details (Right) & Invoice Title/QR (Left) -->
                <div class="flex items-start justify-between gap-4 pb-4 border-b border-slate-200">
                    <!-- Company Branding -->
                    <div class="flex items-start gap-3">
                        <img src="{{ asset(ltrim(setting('logo_path', '/branding/safero_logo.jpg'), '/')) }}" 
                             alt="{{ setting('company_name_en', 'Safero') }}" 
                             class="h-14 w-auto object-contain shrink-0">
                        <div class="space-y-0.5">
                            <h2 class="text-sm sm:text-base font-black text-slate-900 leading-tight">
                                {{ setting('company_name_ar', 'شركة سافيرو للخدمات والاستشارات الهندسية') }}
                            </h2>
                            <p class="text-[11px] font-semibold text-slate-500 font-en">
                                {{ setting('company_name_en', 'SAFERO Services & Consultations') }}
                            </p>
                            <div class="flex items-center gap-2.5 text-[10px] text-slate-500 font-mono pt-0.5 flex-wrap">
                                <span>{{ __('ب.ض:') }} <strong class="text-slate-700">{{ setting('company_tax_id', '741-982-310') }}</strong></span>
                                <span>&bull;</span>
                                <span>{{ __('س.ت:') }} <strong class="text-slate-700">{{ setting('company_cr', setting('company_cr_no', '145892')) }}</strong></span>
                                <span>&bull;</span>
                                <span class="text-slate-600 font-semibold">ISO/IEC 17020:2012</span>
                            </div>
                        </div>
                    </div>

                    <!-- Invoice Number & QR -->
                    <div class="flex items-start gap-3 shrink-0">
                        <div class="text-left space-y-0.5">
                            <div class="text-[10px] font-bold uppercase tracking-widest text-[#0E4DA4] font-en">
                                TAX INVOICE &bull; فاتورة ضريبية
                            </div>
                            <div class="font-mono text-lg sm:text-xl font-black text-slate-900 tracking-tight">
                                {{ $invoice->invoice_number }}
                            </div>
                            <div class="pt-0.5">
                                <span class="inline-block px-2 py-0.5 rounded text-[10px] font-bold border {{ $invoice->payment_status === 'paid' ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : ($invoice->payment_status === 'partial' ? 'bg-amber-50 text-amber-700 border-amber-200' : 'bg-rose-50 text-rose-700 border-rose-200') }}">
                                    {{ $invoice->payment_status === 'paid' ? __('مدفوع بالكامل / PAID') : ($invoice->payment_status === 'partial' ? __('سداد جزئي / PARTIAL') : __('مستحقة السداد / DUE')) }}
                                </span>
                            </div>
                        </div>

                        @if(isset($qrCodeSvg))
                            <div class="p-1 bg-white border border-slate-200 rounded-md shrink-0">
                                <img src="data:image/svg+xml;base64,{{ $qrCodeSvg }}" alt="QR" class="w-14 h-14 object-contain">
                            </div>
                        @endif
                    </div>
                </div>

                <!-- 2. ODOO-STYLE 2-COLUMN ADDRESS & METADATA STRIP -->
                <div class="grid grid-cols-2 gap-6 py-4 border-b border-slate-200 text-xs">
                    
                    <!-- Customer Block -->
                    <div class="space-y-0.5">
                        <div class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">
                            {{ __('فاتورة إلى / Customer') }}
                        </div>
                        <div class="font-black text-sm text-slate-900">{{ $invoice->customer->name }}</div>
                        @if($invoice->customer->tax_id)
                            <div class="text-[11px] text-slate-600 font-mono">
                                {{ __('البطاقة الضريبية:') }} <strong class="text-slate-800">{{ $invoice->customer->tax_id }}</strong>
                            </div>
                        @endif
                        @if($invoice->customer->address)
                            <div class="text-[11px] text-slate-600">{{ $invoice->customer->address }}</div>
                        @endif
                        @if($invoice->customer->phone)
                            <div class="text-[11px] text-slate-600 font-mono" dir="ltr">{{ $invoice->customer->phone }}</div>
                        @endif
                    </div>

                    <!-- Invoice Metadata Grid -->
                    <div class="grid grid-cols-2 gap-x-4 gap-y-1.5 text-[11px]">
                        <div>
                            <span class="text-slate-400 block text-[10px]">{{ __('تاريخ الإصدار') }}</span>
                            <strong class="font-mono text-slate-900">{{ $invoice->invoice_date->format('Y-m-d') }}</strong>
                        </div>
                        <div>
                            <span class="text-slate-400 block text-[10px]">{{ __('تاريخ الاستحقاق') }}</span>
                            <strong class="font-mono text-slate-900">{{ $invoice->due_date ? $invoice->due_date->format('Y-m-d') : __('عند الاستلام') }}</strong>
                        </div>
                        <div>
                            <span class="text-slate-400 block text-[10px]">{{ __('طريقة السداد') }}</span>
                            <strong class="text-slate-800">
                                {{ match($invoice->payment_method) {
                                    'cash' => __('نقداً (Cash)'),
                                    'bank_transfer' => __('تحويل بنكي'),
                                    'cheque' => __('شيك مصرفي'),
                                    default => $invoice->payment_method ?: __('نقداً (Cash)')
                                } }}
                            </strong>
                        </div>
                        <div>
                            <span class="text-slate-400 block text-[10px]">{{ __('المرجع / المحرر') }}</span>
                            <strong class="font-mono text-slate-800">
                                {{ $invoice->quotation ? $invoice->quotation->quotation_number : 'INSP-' . str_pad($invoice->id, 5, '0', STR_PAD_LEFT) }}
                            </strong>
                        </div>
                    </div>
                </div>

                <!-- 3. ODOO-STYLE CLEAN LINE ITEMS TABLE -->
                <div class="my-4">
                    <table class="w-full text-right text-xs border-collapse">
                        <thead>
                            <tr class="border-b-2 border-slate-900 text-slate-900 font-bold text-[11px]">
                                <th class="py-2 px-2 w-8 text-center text-slate-400">#</th>
                                <th class="py-2 px-2">{{ __('الوصف والخدمة (Description)') }}</th>
                                <th class="py-2 px-2 text-center w-20">{{ __('الكمية') }}</th>
                                <th class="py-2 px-2 text-left w-28">{{ __('سعر الوحدة') }}</th>
                                <th class="py-2 px-2 text-left w-28">{{ __('الإجمالي') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200 text-slate-800">
                            @forelse($invoice->items as $idx => $item)
                                <tr class="{{ $loop->even ? 'bg-slate-50/50' : 'bg-white' }}">
                                    <td class="py-2.5 px-2 text-center font-mono text-slate-400">{{ $idx + 1 }}</td>
                                    <td class="py-2.5 px-2">
                                        <div class="font-bold text-slate-900">{{ $item->description }}</div>
                                        @if($item->certificate)
                                            <div class="text-[10.5px] text-slate-500 font-mono mt-0.5">
                                                {{ $item->certificate->certificate_number }} &bull; {{ $item->certificate->equipment_type }}
                                                @if($item->certificate->swl)
                                                    &bull; SWL: {{ $item->certificate->swl }}
                                                @endif
                                            </div>
                                        @endif
                                    </td>
                                    <td class="py-2.5 px-2 text-center font-mono font-semibold">{{ $item->quantity }}</td>
                                    <td class="py-2.5 px-2 text-left font-mono text-slate-700">{{ number_format($item->unit_price, 2) }}</td>
                                    <td class="py-2.5 px-2 text-left font-mono font-bold text-slate-900">{{ number_format($item->total_price, 2) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-6 text-center text-slate-400 text-xs">
                                        {{ __('لا توجد بنود مسجلة في هذه الفاتورة') }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- 4. ODOO-STYLE TOTALS & NOTES (SIDE-BY-SIDE 1-PAGE FIT) -->
                <div class="grid grid-cols-12 gap-5 items-start pt-2">
                    
                    <!-- Left Side (7 cols): Tafqeet, Bank Wire & Notes -->
                    <div class="col-span-7 space-y-2.5 text-[11px]">
                        
                        <!-- Amount in Words -->
                        @if(setting('show_tafqeet_on_invoice', true))
                            <div class="p-2.5 rounded-lg bg-slate-50 border border-slate-200">
                                <span class="text-[10px] font-bold text-slate-400 block">{{ __('المبلغ بالحروف (Amount in Words):') }}</span>
                                <span class="font-bold text-slate-900">{{ \App\Helpers\Tafqeet::inArabic($invoice->total_amount, setting('app_currency', 'EGP')) }}</span>
                            </div>
                        @endif

                        <!-- Bank Details -->
                        @php
                            $bankName = setting('bank_name', 'البنك الأهلي المصري (NBE)');
                            $bankBranch = setting('bank_branch');
                            $bankAccountName = setting('bank_account_name');
                            $bankAccountNumber = setting('bank_account_number');
                            $bankSwift = setting('bank_swift', 'NBEGEGCX');
                            $bankIban = setting('bank_iban', 'EG940003000000000123456789001');
                            $instapayAddress = setting('instapay_address');
                            $hasAnyBankField = filled($bankName) || filled($bankBranch) || filled($bankAccountName) || filled($bankAccountNumber) || filled($bankSwift) || filled($bankIban) || filled($instapayAddress);
                        @endphp
                        @if(setting('show_bank_details_on_invoice', true) && $hasAnyBankField)
                            <div class="p-2.5 rounded-lg border border-slate-200 space-y-1">
                                <div class="font-bold text-slate-800 text-[10.5px]">{{ __('بيانات التحويل البنكي (Bank Details):') }}</div>
                                <div class="grid grid-cols-2 gap-x-3 gap-y-0.5 text-[10px] text-slate-600 font-mono">
                                    @if(filled($bankName))
                                        <div class="{{ filled($bankSwift) ? '' : 'col-span-2' }}">
                                            {{ __('البنك:') }} <strong class="text-slate-800">{{ $bankName }}</strong>
                                            @if(filled($bankBranch))
                                                <span class="text-slate-500">- {{ $bankBranch }}</span>
                                            @endif
                                        </div>
                                    @endif
                                    @if(filled($bankSwift))
                                        <div>SWIFT: <strong class="text-slate-800" dir="ltr">{{ $bankSwift }}</strong></div>
                                    @endif
                                    @if(filled($bankAccountName))
                                        <div class="col-span-2">{{ __('المستفيد:') }} <strong class="text-slate-800">{{ $bankAccountName }}</strong></div>
                                    @endif
                                    @if(filled($bankAccountNumber))
                                        <div class="col-span-2">{{ __('رقم الحساب:') }} <strong class="text-slate-900" dir="ltr">{{ $bankAccountNumber }}</strong></div>
                                    @endif
                                    @if(filled($bankIban))
                                        <div class="col-span-2">IBAN: <strong class="text-slate-900" dir="ltr">{{ $bankIban }}</strong></div>
                                    @endif
                                    @if(filled($instapayAddress))
                                        <div class="col-span-2">InstaPay: <strong class="text-slate-900" dir="ltr">{{ $instapayAddress }}</strong></div>
                                    @endif
                                </div>
                            </div>
                        @endif

                        <!-- Notes & Terms -->
                        <div class="text-[10.5px] text-slate-500 leading-relaxed pt-0.5">
                            @if($invoice->notes)
                                <p class="text-slate-700 font-semibold">{{ $invoice->notes }}</p>
                            @endif
                            <p>{{ $invoice->terms ?: setting('invoice_default_terms', __('تعتبر شهادات الفحص سارية فور استيفاء شروط السداد والاعتماد الفني.')) }}</p>
                        </div>
                    </div>

                    <!-- Right Side (5 cols): Clean Odoo Financial Breakdown -->
                    <div class="col-span-5 text-xs">
                        <div class="border border-slate-200 rounded-lg overflow-hidden">
                            <div class="flex justify-between items-center px-3 py-2 bg-white border-b border-slate-200">
                                <span class="text-slate-600">{{ __('المجموع الفرعي') }}</span>
                                <span class="font-mono font-semibold text-slate-900">{{ number_format($invoice->subtotal, 2) }} {{ __('ج.م') }}</span>
                            </div>

                            @if($invoice->discount_amount > 0)
                                <div class="flex justify-between items-center px-3 py-1.5 bg-white border-b border-slate-200 text-amber-700">
                                    <span>{{ __('الخصم') }} ({{ $invoice->discount_type === 'percentage' ? $invoice->discount_value.'%' : __('ثابت') }})</span>
                                    <span class="font-mono font-semibold">-{{ number_format($invoice->discount_amount, 2) }} {{ __('ج.م') }}</span>
                                </div>
                            @endif

                            @if($invoice->tax_amount > 0)
                                <div class="flex justify-between items-center px-3 py-1.5 bg-white border-b border-slate-200">
                                    <span class="text-slate-600">{{ __('ضريبة القيمة المضافة') }} ({{ $invoice->tax_rate }}%)</span>
                                    <span class="font-mono font-semibold text-slate-900">+{{ number_format($invoice->tax_amount, 2) }} {{ __('ج.م') }}</span>
                                </div>
                            @endif

                            <div class="flex justify-between items-center px-3 py-2.5 bg-slate-900 text-white font-black">
                                <span class="text-xs">{{ __('الإجمالي (Total)') }}</span>
                                <span class="font-mono text-sm sm:text-base">{{ number_format($invoice->total_amount, 2) }} {{ __('ج.م') }}</span>
                            </div>

                            <div class="flex justify-between items-center px-3 py-1.5 bg-slate-50 border-t border-slate-200 text-emerald-700">
                                <span class="font-semibold">{{ __('المدفوع (Paid)') }}</span>
                                <span class="font-mono font-bold">{{ number_format($invoice->paid_amount, 2) }} {{ __('ج.م') }}</span>
                            </div>

                            <div class="flex justify-between items-center px-3 py-2 bg-slate-50 border-t border-slate-200 font-black {{ $invoice->remaining_balance > 0 ? 'text-rose-700' : 'text-slate-800' }}">
                                <span>{{ __('المستحق (Amount Due)') }}</span>
                                <span class="font-mono text-sm">{{ number_format($invoice->remaining_balance, 2) }} {{ __('ج.م') }}</span>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- 5.5 OPTIONAL EQUIPMENT PHOTOS (ONLY IF CHECKED ON LINKED CERTIFICATES) -->
                @php
                    $invoicePhotos = $invoice->items
                        ->filter(fn ($it) => $it->certificate && $it->certificate->print_photos_in_invoice && !empty($it->certificate->equipment_photos))
                        ->flatMap(fn ($it) => $it->certificate->equipment_photos)
                        ->values();
                @endphp
                @if($invoicePhotos->isNotEmpty())
                    <div class="mt-4 pt-3 border-t border-slate-200 space-y-2">
                        <div class="text-[10.5px] font-bold text-slate-700">{{ __('صور المعدات المرفقة (Equipment Photos):') }}</div>
                        <div class="grid grid-cols-3 sm:grid-cols-4 gap-2">
                            @foreach($invoicePhotos as $photo)
                                <div class="border border-slate-200 rounded p-0.5 bg-slate-50">
                                    <img src="{{ asset(ltrim($photo, '/')) }}" alt="Equipment Photo" class="w-full h-24 object-cover rounded">
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- 5. OFFICIAL STAMPS & SIGNATURES (PULLED FROM SYSTEM SETTINGS WITH DEFAULT SVG) -->
                <div class="mt-5 pt-4 border-t border-slate-200 grid grid-cols-2 gap-6 items-end text-center text-xs">
                    <div class="flex flex-col items-center justify-end min-h-[76px]">
                        <div class="w-40 border-b border-dashed border-slate-300 mb-1.5"></div>
                        <span class="text-[10.5px] font-bold text-slate-600">{{ __('توقيع المستلم / العميل') }}</span>
                    </div>

                    <div class="flex flex-col items-center justify-end min-h-[76px] relative">
                        @if(setting('show_stamp_on_invoice', true))
                            <div class="flex items-center justify-center gap-3 mb-1">
                                <img src="{{ asset(ltrim(setting('stamp_path', '/branding/stamp.svg'), '/')) }}" 
                                     alt="{{ __('الختم الرسمي') }}" 
                                     class="h-16 w-16 object-contain opacity-90">
                                <img src="{{ asset(ltrim(setting('director_signature_path', '/branding/director_signature.svg'), '/')) }}" 
                                     alt="{{ __('التوقيع المعتمد') }}" 
                                     class="h-10 w-auto object-contain opacity-90">
                            </div>
                        @endif
                        <div class="w-44 border-b border-dashed border-slate-300 mb-1"></div>
                        <span class="text-[10.5px] font-bold text-slate-700">{{ setting('invoice_signatory_title', __('إدارة الحسابات والختم الرسمي المعتمد')) }}</span>
                    </div>
                </div>
            </div>

            <!-- 6. COMPACT EXECUTIVE FOOTER -->
            <div class="mt-5 pt-3 border-t border-slate-200 text-center text-[9.5px] text-slate-400 space-y-0.5">
                <p class="font-semibold text-slate-600">
                    {{ setting('company_address', '215- Sporting - Port Said Main Street - Sidi Gaber - Alexandria-Egypt') }}
                    &bull; <span class="font-mono" dir="ltr">{{ setting('company_phone', '+2-01508367666') }}</span>
                    &bull; <span class="font-mono">{{ setting('company_email', 'info@safero-eg.com') }}</span>
                </p>
                <p class="font-mono text-[8.5px]">
                    {{ setting('company_name_en', 'SAFERO Services & Consultations') }} &bull; ISO/IEC 17020 Certified &bull; {{ setting('company_website', 'https://safero-eg.com') }}
                </p>
            </div>

        </div>
    </div>

</div>

<!-- Strict Print Stylesheet for Single-Page Executive A4 Output -->
<style>
@media print {
    header, 
    nav, 
    footer, 
    aside, 
    .print\:hidden, 
    .no-print, 
    #mobile-bottom-bar,
    .menu-item-group,
    .sub-header-bar {
        display: none !important;
        visibility: hidden !important;
        height: 0 !important;
        margin: 0 !important;
        padding: 0 !important;
    }

    body, html, main {
        background: #ffffff !important;
        padding: 0 !important;
        margin: 0 !important;
        width: 100% !important;
    }

    .invoice-sheet {
        box-shadow: none !important;
        border: none !important;
        border-radius: 0 !important;
        padding: 6mm 8mm !important;
        margin: 0 auto !important;
        width: 100% !important;
        max-width: 100% !important;
        page-break-inside: avoid !important;
        break-inside: avoid !important;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }

    @page {
        size: A4 portrait;
        margin: 5mm 6mm;
    }
}
</style>
@endsection
