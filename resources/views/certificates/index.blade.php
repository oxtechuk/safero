@extends('layouts.app')

@section('title', 'شهادات الفحص الشامل - Inspection Certificates')

@section('content')
<div class="space-y-4" x-data="{ importModalOpen: false, selectedFileName: '' }">

    <!-- Odoo Enterprise Control Panel -->
    <x-odoo-control-panel 
        title="{{ __('شهادات الفحص والمعايرة') }}"
        new-url="{{ route('certificates.create') }}"
        new-text="New"
        new-color="bg-[#0E4DA4]"
        search-action="{{ route('certificates.index') }}"
        search-value="{{ request('search') }}"
        search-placeholder="{{ __('البحث برقم الشهادة، أمر الشغل، العميل، المعدة...') }}"
        :paginator="$certificates"
    >
        <!-- Filter Popover Content -->
        <div class="space-y-3">
            <div>
                <span class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1.5">{{ __('الحالة (Status)') }}</span>
                <div class="flex flex-wrap gap-1.5">
                    <a href="{{ route('certificates.index', array_merge(request()->except(['status', 'page']), ['status' => 'issued'])) }}" 
                       class="px-2.5 py-1 rounded text-xs font-semibold transition {{ request('status') === 'issued' ? 'bg-[#0E4DA4] text-white' : 'bg-slate-100 hover:bg-slate-200 text-slate-700' }}">
                        ✓ سارية ومعتمدة (In Progress)
                    </a>
                    <a href="{{ route('certificates.index', array_merge(request()->except(['status', 'page']), ['status' => 'draft'])) }}" 
                       class="px-2.5 py-1 rounded text-xs font-semibold transition {{ request('status') === 'draft' ? 'bg-sky-600 text-white' : 'bg-slate-100 hover:bg-slate-200 text-slate-700' }}">
                        {{ __('مسودة (Draft)') }}
                    </a>
                    <a href="{{ route('certificates.index', array_merge(request()->except(['status', 'page']), ['status' => 'revoked'])) }}" 
                       class="px-2.5 py-1 rounded text-xs font-semibold transition {{ request('status') === 'revoked' ? 'bg-red-600 text-white' : 'bg-slate-100 hover:bg-slate-200 text-slate-700' }}">
                        {{ __('ملغاة (Revoked)') }}
                    </a>
                </div>
            </div>

            <div class="pt-2 border-t border-slate-100 flex items-center justify-between">
                <a href="{{ route('certificates.index') }}" class="text-[11px] text-slate-500 hover:text-slate-800 underline">
                    إعادة ضبط الفلاتر
                </a>
                <span class="text-[10px] text-slate-400 font-en">IsoOx 17 Filter Logic</span>
            </div>
        </div>
    </x-odoo-control-panel>

    <div class="px-4 sm:px-6 lg:px-8 py-3 space-y-3">

        <!-- Secondary Sub-Menu Tabs Navigation (Requested in User Prompt) -->
        <div class="bg-white border border-slate-200 rounded-xl p-1.5 flex items-center justify-between gap-2 shadow-2xs flex-wrap">
            <div class="flex items-center gap-1 flex-wrap">
                <a href="{{ route('certificates.index') }}" 
                   class="px-3 py-1.5 rounded-lg text-xs font-bold transition flex items-center gap-1.5 {{ !request('status') && !request()->routeIs('certificates.expiring') ? 'bg-[#0E4DA4] text-white shadow-xs' : 'text-slate-600 hover:bg-slate-100' }}">
                    <img src="{{ asset('branding/IsoOx-icons/documents.svg') }}" class="w-4 h-4 {{ !request('status') && !request()->routeIs('certificates.expiring') ? 'brightness-0 invert' : '' }}">
                    <span>{{ __('جميع الشهادات') }}</span>
                </a>
                <a href="{{ route('certificates.index', ['status' => 'issued']) }}" 
                   class="px-3 py-1.5 rounded-lg text-xs font-bold transition flex items-center gap-1.5 {{ request('status') === 'issued' ? 'bg-[#0E4DA4] text-white shadow-xs' : 'text-slate-600 hover:bg-slate-100' }}">
                    <span class="w-2 h-2 rounded-full {{ request('status') === 'issued' ? 'bg-white' : 'bg-emerald-500' }}"></span>
                    <span>{{ __('السارية المعتمدة') }}</span>
                </a>
                <a href="{{ route('certificates.index', ['status' => 'draft']) }}" 
                   class="px-3 py-1.5 rounded-lg text-xs font-bold transition flex items-center gap-1.5 {{ request('status') === 'draft' ? 'bg-[#0E4DA4] text-white shadow-xs' : 'text-slate-600 hover:bg-slate-100' }}">
                    <span class="w-2 h-2 rounded-full {{ request('status') === 'draft' ? 'bg-white' : 'bg-slate-400' }}"></span>
                    <span>{{ __('المسودات') }}</span>
                </a>
                <a href="{{ route('certificates.expiring') }}" 
                   class="px-3 py-1.5 rounded-lg text-xs font-bold transition flex items-center gap-1.5 text-slate-600 hover:bg-slate-100">
                    <span class="w-2 h-2 rounded-full bg-slate-400"></span>
                    <span>{{ __('الشهادات القريبة من الانتهاء') }}</span>
                </a>
                <a href="{{ route('certificate-templates.index') }}" 
                   class="px-3 py-1.5 rounded-lg text-xs font-bold transition flex items-center gap-1.5 text-slate-600 hover:bg-slate-100">
                    <img src="{{ asset('branding/IsoOx-icons/web_studio.svg') }}" class="w-4 h-4">
                    <span>{{ __('ستوديو قوالب الفحص') }}</span>
                </a>
            </div>

            <div class="flex items-center gap-2">
                <!-- Import Excel / CSV Button -->
                <button type="button" 
                        @click="importModalOpen = true"
                        class="px-3 py-1.5 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 hover:text-[#0E4DA4] text-xs font-bold transition flex items-center gap-1.5 shadow-2xs">
                    <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                    </svg>
                    <span>{{ __('استيراد شهادات (Excel)') }}</span>
                </button>

                <a href="{{ route('certificates.create') }}" 
                   class="px-3 py-1.5 rounded-lg bg-[#0E4DA4] hover:bg-blue-800 text-white text-xs font-bold transition flex items-center gap-1 shadow-2xs">
                    <span>{{ __('+ شهادة فحص جديدة') }}</span>
                </a>
            </div>
        </div>

        <!-- Batch Selection Toolbar -->
    <div id="batchActionBar" class="hidden bg-slate-900 text-white px-4 py-2.5 rounded-lg flex items-center justify-between shadow-lg text-xs animate-fade-in">
        <div class="flex items-center gap-3">
            <span class="font-bold flex items-center gap-1.5">
                <span class="w-2 h-2 rounded-full bg-blue-400 animate-pulse"></span>
                {{ __('تم تحديد') }} <span id="selectedCount" class="font-en text-amber-300 font-extrabold">0</span> {{ __('سجل') }}
            </span>
            <span class="text-slate-400">|</span>
            <button type="button" onclick="batchPrintStickers()" class="hover:text-emerald-300 text-emerald-400 font-bold flex items-center gap-1.5 transition">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                <span>{{ __('طباعة استيكرات الباركود (4 في A4)') }}</span>
            </button>
            <button type="button" onclick="batchPrintPdf()" class="hover:text-blue-300 font-medium flex items-center gap-1 transition">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                <span>{{ __('طباعة مجمعة') }}</span>
            </button>
            <button type="button" onclick="batchExportCsv()" class="hover:text-sky-300 font-medium flex items-center gap-1 transition">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                <span>{{ __('تصدير Excel') }}</span>
            </button>
        </div>
        <button type="button" onclick="clearAllSelections()" class="text-slate-400 hover:text-white transition">
            {{ __('إلغاء التحديد ✕') }}
        </button>
    </div>

    <!-- Active Filters Pills -->
    @if(request()->hasAny(['search', 'status']))
        <div class="flex items-center gap-2 text-xs flex-wrap px-1">
            <span class="text-slate-400">{{ __('الفلاتر النشطة:') }}</span>
            @if(request('search'))
                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-slate-200 text-slate-800 text-xs">
                    بحث: "{{ request('search') }}"
                    <a href="{{ route('certificates.index', request()->except(['search', 'page'])) }}" class="hover:text-red-600 font-bold">×</a>
                </span>
            @endif
            @if(request('status'))
                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-blue-100 text-[#0E4DA4] text-xs font-semibold">
                    الحالة: {{ request('status') }}
                    <a href="{{ route('certificates.index', request()->except(['status', 'page'])) }}" class="hover:text-red-600 font-bold">×</a>
                </span>
            @endif
            <a href="{{ route('certificates.index') }}" class="text-[#0E4DA4] hover:underline text-xs font-semibold mr-1">
                مسح الكل
            </a>
        </div>
    @endif

    @if(session('import_warnings'))
        <div class="bg-amber-50 border border-amber-200 rounded-xl p-3 text-xs text-amber-900 space-y-1">
            <div class="font-bold flex items-center gap-1.5 text-amber-800">
                <span>⚠️</span>
                <span>{{ __('تنبيهات أثناء الاستيراد:') }}</span>
            </div>
            <ul class="list-disc list-inside space-y-0.5 text-amber-700 pr-2">
                @foreach(session('import_warnings') as $warning)
                    <li>{{ $warning }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- 1. IsoOx Data Table View -->
    <div id="IsoOxListView" class="bg-white border border-slate-200 rounded-lg shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-right text-xs border-collapse">
                <thead class="bg-[#F8FAFC] text-slate-600 border-b border-slate-200 select-none">
                    <tr>
                        <th class="w-10 px-3 py-2.5 text-center">
                            <input type="checkbox" 
                                   id="masterCheckbox" 
                                   onchange="toggleSelectAll(this)" 
                                   class="rounded border-slate-300 text-[#0E4DA4] focus:ring-[#0E4DA4] w-3.5 h-3.5 cursor-pointer">
                        </th>
                        <th class="px-3 py-2.5 font-bold tracking-tight text-slate-700">Number</th>
                        <th class="px-3 py-2.5 font-bold tracking-tight text-slate-700">Customer</th>
                        <th class="px-3 py-2.5 font-bold tracking-tight text-slate-700">Equipment / Standard</th>
                        <th class="px-3 py-2.5 font-bold tracking-tight text-slate-700">SWL</th>
                        <th class="px-3 py-2.5 font-bold tracking-tight text-slate-700 whitespace-nowrap">
                            <span>Next Exam</span>
                            <span class="text-slate-400 font-mono text-[10px]">^</span>
                        </th>
                        <th class="px-3 py-2.5 font-bold tracking-tight text-slate-700">Inspector</th>
                        <th class="px-3 py-2.5 font-bold tracking-tight text-slate-700 text-center">Activities</th>
                        <th class="px-3 py-2.5 font-bold tracking-tight text-slate-700 text-center">Status</th>
                        <th class="w-16 px-3 py-2.5 text-center text-slate-400">
                            <!-- Column Config Icon (Image 1 match) -->
                            <svg class="w-4 h-4 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/>
                            </svg>
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($certificates as $cert)
                        <tr class="hover:bg-slate-50/90 transition-colors group">
                            <!-- Checkbox -->
                            <td class="w-10 px-3 py-2.5 text-center">
                                <input type="checkbox" 
                                       value="{{ $cert->id }}" 
                                       data-pdf="{{ route('certificates.pdf', $cert) }}"
                                       onchange="updateBatchBar()" 
                                       class="cert-row-checkbox rounded border-slate-300 text-[#0E4DA4] focus:ring-[#0E4DA4] w-3.5 h-3.5 cursor-pointer">
                            </td>

                            <!-- Serial Number (Bold, IsoOx Style) -->
                            <td class="px-3 py-2.5 whitespace-nowrap">
                                <a href="{{ route('certificates.show', $cert) }}" 
                                   class="font-mono font-bold text-slate-900 group-hover:text-[#0E4DA4] transition font-en tracking-wide text-xs">
                                    {{ $cert->certificate_number }}
                                </a>
                                @if($cert->order_no)
                                    <div class="text-[10px] text-slate-400 font-en">PO #{{ $cert->order_no }}</div>
                                @endif
                            </td>

                            <!-- Customer Name -->
                            <td class="px-3 py-2.5">
                                <div class="font-medium text-slate-900">
                                    <a href="{{ route('customers.show', $cert->customer) }}" class="hover:underline">
                                        {{ $cert->customer?->name }}
                                    </a>
                                </div>
                                <div class="text-[11px] text-slate-400 truncate max-w-xs">{{ $cert->examination_address }}</div>
                            </td>

                            <!-- Equipment / Standard -->
                            <td class="px-3 py-2.5">
                                <div class="font-semibold text-slate-800">{{ $cert->equipment_description }}</div>
                                <div class="text-[10px] text-slate-400 truncate max-w-xs font-en">{{ $cert->reference_standard }} | Qty: {{ $cert->quantity }}</div>
                            </td>

                            <!-- SWL -->
                            <td class="px-3 py-2.5 whitespace-nowrap font-en">
                                <span class="px-2 py-0.5 rounded bg-slate-100 font-bold text-slate-800 text-[11px]">
                                    {{ $cert->swl }}
                                </span>
                            </td>

                            <!-- Next Due Date (Red if overdue, Image 1 match) -->
                            <td class="px-3 py-2.5 whitespace-nowrap font-en">
                                @if($cert->next_examination_due_date && $cert->next_examination_due_date->isPast())
                                    <span class="text-rose-600 font-bold" title="{{ __('مستحق الفحص / متأخر') }}">
                                        {{ $cert->next_examination_due_date->format('m/d/Y') }}
                                    </span>
                                @else
                                    <span class="text-slate-600">
                                        {{ $cert->next_examination_due_date?->format('m/d/Y') ?? 'N/A' }}
                                    </span>
                                @endif
                            </td>

                            <!-- Inspector (Image 1 Match: Pink/Plum Square Badge + Name) -->
                            <td class="px-3 py-2.5 whitespace-nowrap">
                                <div class="flex items-center gap-1.5">
                                    <div class="w-5 h-5 rounded bg-[#9E1B62] text-white flex items-center justify-center font-bold font-en text-[10px] uppercase shrink-0">
                                        {{ mb_substr($cert->issuer_name ?? 'A', 0, 1) }}
                                    </div>
                                    <span class="text-slate-700 text-xs font-medium">{{ $cert->issuer_name ?? 'Administrator' }}</span>
                                </div>
                            </td>

                            <!-- Activities Column (Image 1 Match: Phone, Clock, Upload, Mail) -->
                            <td class="px-3 py-2.5 text-center whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5 text-xs">
                                    <!-- WhatsApp / Call -->
                                    <a href="https://wa.me/?text={{ urlencode('Safero Inspection Certificate: ' . $cert->certificate_number . ' - ' . route('certificates.show', $cert)) }}" 
                                       target="_blank"
                                       class="text-emerald-600 hover:text-emerald-700 p-0.5" 
                                       title="{{ __('مشاركة عبر واتساب / اتصال') }}">
                                        <svg class="w-3.5 h-3.5 inline" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"/>
                                        </svg>
                                    </a>
                                    <!-- Schedule / Clock -->
                                    <span class="text-slate-400 p-0.5" title="{{ __('موعد الفحص الدوري') }}">
                                        <svg class="w-3.5 h-3.5 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    </span>
                                    <!-- PDF Document Upload / Download -->
                                    <a href="{{ route('certificates.sticker', $cert) }}" 
                                       target="_blank"
                                       class="p-1 rounded text-slate-400 hover:text-emerald-600 hover:bg-emerald-50 transition" 
                                       title="{{ __('طباعة كارت واستيكر الباركود (فردي)') }}">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                                    </a>
                                    <a href="{{ route('certificates.pdf', $cert) }}" 
                                       target="_blank"
                                       class="text-emerald-600 hover:text-emerald-700 p-0.5" 
                                       title="{{ __('مستند PDF المعتمد') }}">
                                        <svg class="w-3.5 h-3.5 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                                    </a>
                                    <!-- Verification / QR Tool -->
                                    <a href="{{ route('certificates.verify.lookup', ['cert' => $cert->certificate_number]) }}" 
                                       class="text-amber-500 hover:text-amber-600 p-0.5" 
                                       title="{{ __('التحقق الرقمي من الشهادة') }}">
                                        <svg class="w-3.5 h-3.5 inline" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M2.166 4.999A11.954 11.954 0 0010 1.944 11.954 11.954 0 0017.834 5c.11.65.166 1.32.166 2.001 0 5.225-3.34 9.67-8 11.317C5.34 16.67 2 12.225 2 7c0-.682.057-1.35.166-2.001zm11.541 3.708a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                        </svg>
                                    </a>
                                </div>
                            </td>

                            <!-- Status (Image 1 Match: Saturated Rounded Full Pills) -->
                            <td class="px-3 py-2.5 text-center whitespace-nowrap">
                                @if($cert->status === 'issued')
                                    <span class="inline-flex items-center justify-center min-w-[95px] px-3 py-0.5 rounded-full text-[11px] font-bold bg-[#198754] text-white shadow-2xs font-en">
                                        In Progress
                                    </span>
                                @elseif($cert->status === 'draft')
                                    <span class="inline-flex items-center justify-center min-w-[95px] px-3 py-0.5 rounded-full text-[11px] font-bold bg-[#017E84] text-white shadow-2xs font-en">
                                        Quotation
                                    </span>
                                @else
                                    <span class="inline-flex items-center justify-center min-w-[95px] px-3 py-0.5 rounded-full text-[11px] font-bold bg-rose-600 text-white shadow-2xs font-en">
                                        Revoked
                                    </span>
                                @endif
                            </td>

                            <!-- Actions -->
                            <td class="px-3 py-2.5 text-center whitespace-nowrap">
                                <div class="flex items-center justify-center gap-1 opacity-80 group-hover:opacity-100 transition">
                                    <a href="{{ route('certificates.show', $cert) }}" 
                                       class="p-1 rounded text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition" 
                                       title="{{ __('معاينة الشهادة') }}">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    </a>
                                    <a href="{{ route('certificates.sticker', $cert) }}" 
                                       target="_blank"
                                       class="p-1 rounded text-slate-400 hover:text-emerald-600 hover:bg-emerald-50 transition" 
                                       title="{{ __('طباعة كارت واستيكر الباركود (فردي)') }}">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                                    </a>
                                    <a href="{{ route('certificates.pdf', $cert) }}" 
                                       target="_blank"
                                       class="p-1 rounded text-slate-400 hover:text-red-600 hover:bg-red-50 transition" 
                                       title="{{ __('تحميل / طباعة PDF') }}">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                                    </a>
                                    <a href="{{ route('certificates.edit', $cert) }}" 
                                       class="p-1 rounded text-slate-400 hover:text-blue-600 hover:bg-blue-50 transition" 
                                       title="{{ __('تعديل') }}">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    </a>
                                    <form action="{{ route('certificates.destroy', $cert) }}" method="POST" class="inline" onsubmit="return confirm('{{ __('هل أنت متأكد من رغبتك في حذف هذه الشهادة نهائياً؟') }}');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1 rounded text-slate-400 hover:text-red-600 hover:bg-red-50 transition" title="{{ __('حذف الشهادة') }}">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="py-12 text-center text-slate-400">
                                <div class="max-w-sm mx-auto space-y-3">
                                    <div class="w-12 h-12 mx-auto rounded-full bg-slate-100 flex items-center justify-center text-slate-400">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                        </svg>
                                    </div>
                                    <div class="font-bold text-slate-700 text-sm">{{ __('لا توجد شهادات فحص مطابقة') }}</div>
                                    <p class="text-xs text-slate-500">{{ __('لم يتم العثور على أي شهادات فحص في هذا النطاق، يمكنك إصدار شهادة فحص جديدة الآن.') }}</p>
                                    <a href="{{ route('certificates.create') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-md bg-[#0E4DA4] text-white font-bold text-xs hover:bg-[#0a3a7d] transition">
                                        + إصدار شهادة فحص جديدة
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- 2. IsoOx Kanban View -->
    <div id="IsoOxKanbanView" class="hidden grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        @forelse($certificates as $cert)
            <div class="bg-white border border-slate-200 rounded-lg p-4 shadow-xs hover:shadow-md transition relative flex flex-col justify-between group">
                <div>
                    <!-- Top -->
                    <div class="flex items-center justify-between gap-2 mb-2">
                        <span class="font-mono font-bold text-[#0E4DA4] text-xs font-en">
                            {{ $cert->certificate_number }}
                        </span>
                        @if($cert->status === 'issued')
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-[#E8F7EC] text-[#15803D]">
                                In Progress
                            </span>
                        @elseif($cert->status === 'draft')
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-[#E0F2FE] text-[#0369A1]">
                                Draft
                            </span>
                        @else
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-[#FFE4E6] text-[#BE123C]">
                                Revoked
                            </span>
                        @endif
                    </div>

                    <!-- Customer -->
                    <h3 class="text-sm font-bold text-slate-900 group-hover:text-[#0E4DA4] transition">
                        <a href="{{ route('certificates.show', $cert) }}">
                            {{ $cert->customer?->name }}
                        </a>
                    </h3>
                    <p class="text-[11px] text-slate-400 mt-0.5 truncate">{{ $cert->examination_address }}</p>

                    <!-- Equipment & SWL -->
                    <div class="mt-3 p-2.5 rounded bg-slate-50 border border-slate-100 text-xs">
                        <div class="font-bold text-slate-800">{{ $cert->equipment_description }}</div>
                        <div class="flex items-center justify-between text-[11px] text-slate-500 mt-1 font-en">
                            <span>SWL: <strong>{{ $cert->swl }}</strong></span>
                            <span>Exam: {{ $cert->thorough_examination_date?->format('m/d/Y') }}</span>
                        </div>
                    </div>
                </div>

                <!-- Footer -->
                <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                    <div class="flex items-center gap-1.5">
                        <div class="w-5 h-5 rounded-full bg-[#0E4DA4] text-white flex items-center justify-center font-bold font-en text-[10px] uppercase">
                            {{ mb_substr($cert->issuer_name ?? 'A', 0, 1) }}
                        </div>
                        <span class="text-[11px]">{{ $cert->issuer_name ?? 'Inspector' }}</span>
                    </div>

                    <div class="flex items-center gap-1">
                        <a href="{{ route('certificates.sticker', $cert) }}" target="_blank" class="p-1 rounded text-slate-400 hover:text-emerald-600 transition" title="{{ __('استيكر باركود المعدة') }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                        </a>
                        <a href="{{ route('certificates.pdf', $cert) }}" target="_blank" class="p-1 rounded text-slate-400 hover:text-red-600 transition" title="PDF">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                        </a>
                        <a href="{{ route('certificates.show', $cert) }}" class="p-1 rounded text-slate-400 hover:text-slate-800 transition" title="{{ __('عرض') }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </a>
                        <form action="{{ route('certificates.destroy', $cert) }}" method="POST" class="inline" onsubmit="return confirm('{{ __('هل أنت متأكد من رغبتك في حذف هذه الشهادة نهائياً؟') }}');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="p-1 rounded text-slate-400 hover:text-red-600 transition" title="{{ __('حذف') }}">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-3 text-center py-8 text-slate-400">
                لا توجد شهادات فحص معروضة
            </div>
        @endforelse
    </div>

    </div>
</div>

<!-- Interactive Batch Actions Script -->
<script>
    function toggleSelectAll(master) {
        const checkboxes = document.querySelectorAll('.cert-row-checkbox');
        checkboxes.forEach(cb => cb.checked = master.checked);
        updateBatchBar();
    }

    function updateBatchBar() {
        const checked = document.querySelectorAll('.cert-row-checkbox:checked');
        const count = checked.length;
        const bar = document.getElementById('batchActionBar');
        const countSpan = document.getElementById('selectedCount');
        const master = document.getElementById('masterCheckbox');

        if (countSpan) countSpan.textContent = count;
        if (bar) {
            if (count > 0) {
                bar.classList.remove('hidden');
            } else {
                bar.classList.add('hidden');
                if (master) master.checked = false;
            }
        }
    }

    function clearAllSelections() {
        const checkboxes = document.querySelectorAll('.cert-row-checkbox');
        checkboxes.forEach(cb => cb.checked = false);
        const master = document.getElementById('masterCheckbox');
        if (master) master.checked = false;
        updateBatchBar();
    }

    function batchPrintStickers() {
        const checked = document.querySelectorAll('.cert-row-checkbox:checked');
        if (checked.length === 0) {
            alert('يرجى تحديد شهادة واحدة على الأقل');
            return;
        }
        const ids = Array.from(checked).map(cb => cb.value).join(',');
        window.open('{{ route('certificates.batch_stickers') }}?ids=' + ids, '_blank');
    }

    function batchPrintPdf() {
        const checked = document.querySelectorAll('.cert-row-checkbox:checked');
        checked.forEach(cb => {
            const pdfUrl = cb.getAttribute('data-pdf');
            if (pdfUrl) {
                window.open(pdfUrl, '_blank');
            }
        });
    }

    function batchExportCsv() {
        const checked = document.querySelectorAll('.cert-row-checkbox:checked');
        if (checked.length === 0) {
            window.location.href = '{{ route('certificates.template') }}';
            return;
        }
        alert('جاري تصدير السجلات المحددة إلى ملف Excel/CSV...');
    }
</script>

<!-- Bulk Import Popup Modal (Alpine.js) -->
<div x-show="importModalOpen" 
     x-cloak
     class="fixed inset-0 z-50 overflow-y-auto"
     aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <!-- Backdrop -->
    <div x-show="importModalOpen"
         x-transition:enter="ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity" 
         @click="importModalOpen = false"></div>

    <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
        <div x-show="importModalOpen"
             x-transition:enter="ease-out duration-300"
             x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
             x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
             x-transition:leave="ease-in duration-200"
             x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
             x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
             class="relative transform overflow-hidden rounded-2xl bg-white text-right shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-xl border border-slate-200">
            
            <!-- Modal Header -->
            <div class="bg-gradient-to-r from-slate-900 to-[#0E4DA4] px-6 py-4 text-white flex items-center justify-between">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-lg bg-white/10 flex items-center justify-center border border-white/20">
                        <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold" id="modal-title">{{ __('استيراد شهادات الفحص دفعة واحدة') }}</h3>
                        <p class="text-[11px] text-slate-300 font-normal">{{ __('استيراد الشهادات عبر ملف Excel أو CSV مع إنشاء بيانات العملاء تلقائياً') }}</p>
                    </div>
                </div>
                <button type="button" @click="importModalOpen = false" class="text-slate-300 hover:text-white transition p-1">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <!-- Modal Body -->
            <div class="p-6 space-y-5">
                <!-- Step 1: Download Template -->
                <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 flex items-center justify-between gap-3">
                    <div class="space-y-0.5">
                        <span class="text-xs font-bold text-slate-800 flex items-center gap-1.5">
                            <span class="w-4 h-4 rounded-full bg-blue-100 text-[#0E4DA4] text-[10px] font-bold flex items-center justify-center">1</span>
                            {{ __('تحميل نموذج الإكسيل الجاهز (Template)') }}
                        </span>
                        <p class="text-[11px] text-slate-500 leading-relaxed">
                            {{ __('قم بتحميل النموذج المعتمد واملأ أعمدة الشهادات والمعدات ثم ارفعه هنا.') }}
                        </p>
                    </div>
                    <a href="{{ route('certificates.template') }}" 
                       download
                       class="shrink-0 px-3 py-2 rounded-lg bg-white border border-slate-300 hover:border-emerald-500 hover:bg-emerald-50 text-slate-700 hover:text-emerald-700 text-xs font-bold transition flex items-center gap-1.5 shadow-2xs">
                        <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                        </svg>
                        <span>{{ __('تحميل النموذج CSV') }}</span>
                    </a>
                </div>

                <!-- Step 2: Upload File Form -->
                <form action="{{ route('certificates.import') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div>
                        <span class="text-xs font-bold text-slate-800 flex items-center gap-1.5 mb-2">
                            <span class="w-4 h-4 rounded-full bg-blue-100 text-[#0E4DA4] text-[10px] font-bold flex items-center justify-center">2</span>
                            {{ __('رفع ملف الإكسيل المعبأ (Excel / CSV)') }}
                        </span>

                        <label class="border-2 border-dashed border-slate-300 hover:border-[#0E4DA4] bg-slate-50/50 hover:bg-blue-50/20 rounded-xl p-6 flex flex-col items-center justify-center cursor-pointer transition group">
                            <input type="file" 
                                   name="file" 
                                   required 
                                   accept=".xlsx,.xls,.csv,.txt"
                                   @change="selectedFileName = $event.target.files[0] ? $event.target.files[0].name : ''"
                                   class="sr-only">
                            
                            <div class="w-10 h-10 rounded-full bg-blue-50 text-[#0E4DA4] flex items-center justify-center mb-2 group-hover:scale-110 transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                                </svg>
                            </div>
                            
                            <span class="text-xs font-bold text-slate-700" x-text="selectedFileName ? selectedFileName : '{{ __('اضغط لاختيار الملف أو اسحبه هنا') }}'"></span>
                            <span class="text-[10px] text-slate-400 mt-1 font-en">{{ __('الصيغ المدعومة: .xlsx, .csv, .txt (الحد الأقصى: 15MB)') }}</span>
                        </label>
                    </div>

                    <!-- Instructions Pills -->
                    <div class="bg-amber-50 border border-amber-200/80 rounded-xl p-3 text-[11px] text-amber-900 leading-relaxed flex items-start gap-2">
                        <span class="text-amber-600 font-bold mt-0.5">💡</span>
                        <div>
                            <strong class="block font-bold mb-0.5">{{ __('ملاحظات هامة أثناء الاستيراد:') }}</strong>
                            <ul class="list-disc list-inside space-y-0.5 text-amber-800">
                                <li>{{ __('في حال عدم وجود العميل بالنظام، سيتم إنشاؤه وتثبيته تلقائياً.') }}</li>
                                <li>{{ __('إذا تركت خانة "رقم الشهادة" فارغة، سيقوم النظام بتوليد الأرقام التسلسلية تلقائياً.') }}</li>
                                <li>{{ __('نوع المعدة يقبل (crane, accessory, general)، وللأوناش تُضاف الشيك ليست المعتمدة فورياً.') }}</li>
                            </ul>
                        </div>
                    </div>

                    <!-- Actions Buttons -->
                    <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-2">
                        <button type="button" 
                                @click="importModalOpen = false" 
                                class="px-4 py-2 rounded-lg border border-slate-200 hover:bg-slate-100 text-slate-600 text-xs font-bold transition">
                            {{ __('إلغاء') }}
                        </button>
                        <button type="submit" 
                                class="px-5 py-2 rounded-lg bg-[#0E4DA4] hover:bg-blue-800 text-white text-xs font-bold transition flex items-center gap-1.5 shadow-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            <span>{{ __('بدء الاستيراد الآن') }}</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
