@extends('layouts.app')

@section('title', 'إعدادات المنظومة والشركة - Settings')

@section('content')
<div x-data="{ 
    activeTab: '{{ $activeTab ?? 'general' }}',
    searchQuery: '',
    defaultTaxRate: @js((string) setting('default_tax_rate', 0)),
    bankName: @js((string) setting('bank_name', 'البنك الأهلي المصري (NBE)')),
    bankBranch: @js((string) setting('bank_branch', '')),
    bankAccountName: @js((string) setting('bank_account_name', '')),
    bankAccountNumber: @js((string) setting('bank_account_number', '')),
    bankIban: @js((string) setting('bank_iban', 'EG940003000000000123456789001')),
    bankSwift: @js((string) setting('bank_swift', 'NBEGEGCX')),
    instapayAddress: @js((string) setting('instapay_address', '')),
    showBankOnInvoice: @js((bool) setting('show_bank_details_on_invoice', true)),
    showBankOnQuotation: @js((bool) setting('show_bank_details_on_quotation', false)),
    showTafqeetOnInvoice: @js((bool) setting('show_tafqeet_on_invoice', true)),
    showStampOnInvoice: @js((bool) setting('show_stamp_on_invoice', true)),
    invoiceTerms: @js((string) setting('invoice_default_terms', 'تعتبر شهادات الفحص سارية فور استيفاء شروط السداد والاعتماد الفني.')),
    matches(section) {
        if (!this.searchQuery) return true;
        return section.toLowerCase().includes(this.searchQuery.toLowerCase());
    }
}" class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8 py-3 sm:py-4 space-y-3 sm:space-y-4 pb-28 md:pb-12">

    <!-- Top IsoOx Enterprise Control Panel for Settings (Image 1 Exact Match) -->
    <div class="bg-white rounded-xl border border-slate-200 px-3 sm:px-6 py-2.5 sm:py-3 flex flex-wrap items-center justify-between gap-3 shadow-xs lg:sticky lg:top-14 z-30">
        <div class="flex items-center gap-2.5 sm:gap-3">
            <div class="w-8 h-8 sm:w-9 sm:h-9 rounded-lg bg-[#0E4DA4]/10 flex items-center justify-center p-1.5 border border-[#0E4DA4]/20 text-[#0E4DA4] shrink-0">
                <img src="{{ asset('branding/IsoOx-icons/settings.svg') }}" class="w-5 h-5 sm:w-6 sm:h-6 object-contain" alt="Settings">
            </div>
            <div>
                <div class="flex items-center gap-2">
                    <h1 class="text-sm sm:text-lg font-black text-slate-900 tracking-tight leading-tight">{{ __('الإعدادات (Settings)') }}</h1>
                    <span class="text-[10px] font-bold bg-blue-50 text-[#0E4DA4] border border-blue-200 px-2 py-0.5 rounded-full font-mono">IsoOx v .1</span>
                </div>
                <p class="text-[11px] sm:text-xs text-slate-500 font-en hidden sm:block">Company Profile, Users, Branding, Localization &amp; SaaS Configuration</p>
            </div>
        </div>

        <!-- Action Buttons: Save & Discard (Image 1 Layout) -->
        <div class="flex items-center gap-2 ms-auto sm:ms-0">
            <button type="submit" 
                    form="settingsForm"
                    class="px-3 sm:px-4 py-1.5 sm:py-2 rounded-lg bg-[#0E4DA4] hover:bg-[#0a3a7d] text-white font-bold text-xs sm:text-sm shadow-xs transition flex items-center gap-1.5 active:scale-95 cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                <span>{{ __('حفظ (Save)') }}</span>
            </button>

            <a href="{{ route('apps') }}" 
               class="px-3 sm:px-3.5 py-1.5 sm:py-2 rounded-lg border border-slate-200 hover:bg-slate-50 text-slate-700 font-bold text-xs sm:text-sm transition">
                {{ __('تراجع (Discard)') }}
            </a>

            <!-- Quick Settings Search Box (Image 1 top right) -->
            <div class="relative hidden md:block w-48">
                <input type="text" 
                       x-model="searchQuery" 
                       placeholder="{{ __('بحث في الإعدادات...') }}" 
                       class="w-full pr-7 pl-2 py-1.5 rounded-lg border border-slate-200 text-xs focus:border-[#0E4DA4] focus:ring-1 focus:ring-[#0E4DA4] outline-none">
                <svg class="w-3.5 h-3.5 text-slate-400 absolute right-2 top-2.5 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
            </div>
        </div>
    </div>

    <!-- Mobile Horizontal Tabs Bar (Compact scrolling pills instead of giant vertical block) -->
    <div class="lg:hidden flex items-center gap-1.5 overflow-x-auto py-1 px-1 bg-white rounded-xl border border-slate-200 shadow-2xs scrollbar-none text-xs whitespace-nowrap">
        <button type="button" @click="activeTab = 'general'"
                :class="activeTab === 'general' ? 'bg-[#0E4DA4] text-white font-bold shadow-xs' : 'text-slate-700 bg-slate-50 hover:bg-slate-100 font-medium'"
                class="px-3 py-1.5 rounded-lg flex items-center gap-1.5 shrink-0 transition">
            <img src="{{ asset('branding/IsoOx-icons/settings.svg') }}" class="w-3.5 h-3.5 object-contain">
            <span>{{ __('العامة') }}</span>
        </button>
        <button type="button" @click="activeTab = 'company'"
                :class="activeTab === 'company' ? 'bg-[#0E4DA4] text-white font-bold shadow-xs' : 'text-slate-700 bg-slate-50 hover:bg-slate-100 font-medium'"
                class="px-3 py-1.5 rounded-lg flex items-center gap-1.5 shrink-0 transition">
            <img src="{{ asset('branding/IsoOx-icons/crm.svg') }}" class="w-3.5 h-3.5 object-contain">
            <span>{{ __('بيانات الشركة') }}</span>
        </button>
        <button type="button" @click="activeTab = 'billing'"
                :class="activeTab === 'billing' ? 'bg-[#0E4DA4] text-white font-bold shadow-xs' : 'text-slate-700 bg-slate-50 hover:bg-slate-100 font-medium'"
                class="px-3 py-1.5 rounded-lg flex items-center gap-1.5 shrink-0 transition">
            <img src="{{ asset('branding/IsoOx-icons/account.svg') }}" class="w-3.5 h-3.5 object-contain">
            <span>{{ __('الحساب البنكي والفواتير') }}</span>
        </button>
        <button type="button" @click="activeTab = 'branding'"
                :class="activeTab === 'branding' ? 'bg-[#0E4DA4] text-white font-bold shadow-xs' : 'text-slate-700 bg-slate-50 hover:bg-slate-100 font-medium'"
                class="px-3 py-1.5 rounded-lg flex items-center gap-1.5 shrink-0 transition">
            <img src="{{ asset('branding/IsoOx-icons/sign.svg') }}" class="w-3.5 h-3.5 object-contain">
            <span>{{ __('الهوية والأختام') }}</span>
        </button>
        <button type="button" @click="activeTab = 'certificates'"
                :class="activeTab === 'certificates' ? 'bg-[#0E4DA4] text-white font-bold shadow-xs' : 'text-slate-700 bg-slate-50 hover:bg-slate-100 font-medium'"
                class="px-3 py-1.5 rounded-lg flex items-center gap-1.5 shrink-0 transition">
            <img src="{{ asset('branding/IsoOx-icons/quality_control.svg') }}" class="w-3.5 h-3.5 object-contain">
            <span>{{ __('معايير الفحص') }}</span>
        </button>
        <button type="button" @click="activeTab = 'training'"
                :class="activeTab === 'training' ? 'bg-[#0E4DA4] text-white font-bold shadow-xs' : 'text-slate-700 bg-slate-50 hover:bg-slate-100 font-medium'"
                class="px-3 py-1.5 rounded-lg flex items-center gap-1.5 shrink-0 transition">
            <img src="{{ asset('branding/IsoOx-icons/industry_certification.svg') }}" class="w-3.5 h-3.5 object-contain">
            <span>{{ __('شهادات التدريب') }}</span>
        </button>
        <button type="button" @click="activeTab = 'saas'"
                :class="activeTab === 'saas' ? 'bg-[#0E4DA4] text-white font-bold shadow-xs' : 'text-slate-700 bg-slate-50 hover:bg-slate-100 font-medium'"
                class="px-3 py-1.5 rounded-lg flex items-center gap-1.5 shrink-0 transition">
            <img src="{{ asset('branding/IsoOx-icons/apps.svg') }}" class="w-3.5 h-3.5 object-contain">
            <span>{{ __('المديولات') }}</span>
        </button>
        <button type="button" @click="activeTab = 'technical'"
                :class="activeTab === 'technical' ? 'bg-[#0E4DA4] text-white font-bold shadow-xs' : 'text-slate-700 bg-slate-50 hover:bg-slate-100 font-medium'"
                class="px-3 py-1.5 rounded-lg flex items-center gap-1.5 shrink-0 transition">
            <img src="{{ asset('branding/IsoOx-icons/board.svg') }}" class="w-3.5 h-3.5 object-contain">
            <span>{{ __('عناصر القوائم') }}</span>
        </button>
        <button type="button" @click="activeTab = 'google_sheets'"
                :class="activeTab === 'google_sheets' ? 'bg-[#006837] text-white font-bold shadow-xs' : 'text-slate-700 bg-slate-50 hover:bg-slate-100 font-medium'"
                class="px-3 py-1.5 rounded-lg flex items-center gap-1.5 shrink-0 transition">
            <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            <span>{{ __('Google Sheets') }}</span>
        </button>
        <button type="button" @click="activeTab = 'backup'"
                :class="activeTab === 'backup' ? 'bg-[#0E4DA4] text-white font-bold shadow-xs' : 'text-slate-700 bg-slate-50 hover:bg-slate-100 font-medium'"
                class="px-3 py-1.5 rounded-lg flex items-center gap-1.5 shrink-0 transition">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4"/></svg>
            <span>{{ __('النسخ الاحتياطي') }}</span>
        </button>
    </div>

    <!-- Main Settings Two-Column Layout (IsoOx Enterprise Pattern from Image 1) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        
        <!-- Desktop Sidebar: Settings Navigation Tabs (Hidden on mobile) -->
        <div class="hidden lg:block lg:col-span-3 bg-white rounded-xl border border-slate-200 shadow-xs p-2 space-y-1 sticky top-32">
            <span class="px-3 pt-2 pb-1 text-[10px] font-bold text-slate-400 uppercase tracking-wider block">
                {{ __('أقسام التهيئة والتحكم (Configuration)') }}
            </span>

            <!-- Tab 1: General Settings (Image 1 Top Tab) -->
            <button type="button" 
                    @click="activeTab = 'general'"
                    :class="activeTab === 'general' ? 'bg-[#0E4DA4] text-white font-bold shadow-xs' : 'text-slate-700 hover:bg-slate-100 font-medium'"
                    class="w-full flex items-center gap-2.5 px-3 py-2.5 rounded-lg text-xs text-start transition">
                <img src="{{ asset('branding/IsoOx-icons/settings.svg') }}" class="w-4 h-4 object-contain">
                <span>{{ __('الإعدادات العامة (General Settings)') }}</span>
            </button>

            <!-- Tab 2: Company Profile -->
            <button type="button" 
                    @click="activeTab = 'company'"
                    :class="activeTab === 'company' ? 'bg-[#0E4DA4] text-white font-bold shadow-xs' : 'text-slate-700 hover:bg-slate-100 font-medium'"
                    class="w-full flex items-center gap-2.5 px-3 py-2.5 rounded-lg text-xs text-start transition">
                <img src="{{ asset('branding/IsoOx-icons/crm.svg') }}" class="w-4 h-4 object-contain">
                <span>{{ __('بيانات وهوية الشركة (Company)') }}</span>
            </button>

            <!-- Tab 2.5: Bank Account, Invoicing & Quotations -->
            <button type="button" 
                    @click="activeTab = 'billing'"
                    :class="activeTab === 'billing' ? 'bg-[#0E4DA4] text-white font-bold shadow-xs' : 'text-slate-700 hover:bg-slate-100 font-medium'"
                    class="w-full flex items-center justify-between px-3 py-2.5 rounded-lg text-xs text-start transition">
                <div class="flex items-center gap-2.5">
                    <img src="{{ asset('branding/IsoOx-icons/account.svg') }}" class="w-4 h-4 object-contain">
                    <span>{{ __('الحساب البنكي والفواتير (Billing)') }}</span>
                </div>
                <span class="text-[9px] px-1.5 py-0.5 rounded font-mono font-bold" :class="activeTab === 'billing' ? 'bg-white/20 text-white' : 'bg-blue-50 text-[#0E4DA4]'">IBAN</span>
            </button>

            <!-- Tab 3: Branding & Assets (Logo, Stamp, BG Image 5) -->
            <button type="button" 
                    @click="activeTab = 'branding'"
                    :class="activeTab === 'branding' ? 'bg-[#0E4DA4] text-white font-bold shadow-xs' : 'text-slate-700 hover:bg-slate-100 font-medium'"
                    class="w-full flex items-center gap-2.5 px-3 py-2.5 rounded-lg text-xs text-start transition">
                <img src="{{ asset('branding/IsoOx-icons/sign.svg') }}" class="w-4 h-4 object-contain">
                <span>{{ __('الشعار والأختام والقوالب (Branding)') }}</span>
            </button>

            <!-- Tab 4: Inspection & Certificates (Quality) -->
            <button type="button" 
                    @click="activeTab = 'certificates'"
                    :class="activeTab === 'certificates' ? 'bg-[#0E4DA4] text-white font-bold shadow-xs' : 'text-slate-700 hover:bg-slate-100 font-medium'"
                    class="w-full flex items-center gap-2.5 px-3 py-2.5 rounded-lg text-xs text-start transition">
                <img src="{{ asset('branding/IsoOx-icons/quality_control.svg') }}" class="w-4 h-4 object-contain">
                <span>{{ __('الفحص ومعايير الاعتماد (Inspection)') }}</span>
            </button>

            <!-- Tab 5: Training & Accreditations -->
            <button type="button" 
                    @click="activeTab = 'training'"
                    :class="activeTab === 'training' ? 'bg-[#0E4DA4] text-white font-bold shadow-xs' : 'text-slate-700 hover:bg-slate-100 font-medium'"
                    class="w-full flex items-center gap-2.5 px-3 py-2.5 rounded-lg text-xs text-start transition">
                <img src="{{ asset('branding/IsoOx-icons/industry_certification.svg') }}" class="w-4 h-4 object-contain">
                <span>{{ __('شهادات التدريب (Training)') }}</span>
            </button>

            <!-- Tab 6: SaaS & Extensibility -->
            <button type="button" 
                    @click="activeTab = 'saas'"
                    :class="activeTab === 'saas' ? 'bg-[#0E4DA4] text-white font-bold shadow-xs' : 'text-slate-700 hover:bg-slate-100 font-medium'"
                    class="w-full flex items-center gap-2.5 px-3 py-2.5 rounded-lg text-xs text-start transition">
                <img src="{{ asset('branding/IsoOx-icons/apps.svg') }}" class="w-4 h-4 object-contain">
                <span>{{ __('منصة SaaS والمديولات (Architecture)') }}</span>
            </button>

            <!-- Tab 7: Menu Items (Image 1 Red Highlight: Technical -> Menu Items) -->
            <button type="button" 
                    @click="activeTab = 'technical'"
                    :class="activeTab === 'technical' ? 'bg-[#0E4DA4] text-white font-bold shadow-xs ring-2 ring-red-400' : 'text-slate-700 hover:bg-slate-100 font-medium'"
                    class="w-full flex items-center justify-between px-3 py-2.5 rounded-lg text-xs text-start transition">
                <div class="flex items-center gap-2.5">
                    <img src="{{ asset('branding/IsoOx-icons/board.svg') }}" class="w-4 h-4 object-contain">
                    <span>{{ __('عناصر القوائم (Menu Items)') }}</span>
                </div>
                <span class="text-[9px] bg-red-100 text-red-700 px-1 py-0.5 rounded font-mono font-bold">Image 1</span>
            </button>

            <!-- Tab 8: Google Sheets Integration -->
            <button type="button" 
                    @click="activeTab = 'google_sheets'"
                    :class="activeTab === 'google_sheets' ? 'bg-[#006837] text-white font-bold shadow-xs ring-2 ring-emerald-400' : 'text-slate-700 hover:bg-slate-100 font-medium'"
                    class="w-full flex items-center justify-between px-3 py-2.5 rounded-lg text-xs text-start transition">
                <div class="flex items-center gap-2.5">
                    <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    <span>{{ __('ربط Google Sheets') }}</span>
                </div>
                <span class="text-[9px] px-1.5 py-0.5 rounded font-mono font-bold {{ setting('google_sheets_webhook_url') ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-600' }}">
                    {{ setting('google_sheets_webhook_url') ? 'متصل' : 'تهيئة' }}
                </span>
            </button>

            <!-- Tab 9: Full Backup & Restore -->
            <button type="button" 
                    @click="activeTab = 'backup'"
                    :class="activeTab === 'backup' ? 'bg-[#0E4DA4] text-white font-bold shadow-xs' : 'text-slate-700 hover:bg-slate-100 font-medium'"
                    class="w-full flex items-center justify-between px-3 py-2.5 rounded-lg text-xs text-start transition">
                <div class="flex items-center gap-2.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4"/></svg>
                    <span>{{ __('النسخ الاحتياطي والاسترداد') }}</span>
                </div>
                <span class="text-[9px] px-1.5 py-0.5 rounded font-mono font-bold bg-blue-50 text-[#0E4DA4]">
                    {{ isset($backups) ? $backups->count() : 0 }}
                </span>
            </button>

            <div class="pt-3 border-t border-slate-100 mt-2 px-3 text-[11px] text-slate-400 font-en">
                <span class="font-bold text-slate-600 block">Safero ERP Core v2.4</span>
                <span class="block text-[10px]">Open-Source &amp; Multi-Tenant SaaS</span>
            </div>
        </div>

        <!-- Right Main Panel: Settings Form Content -->
        <div class="lg:col-span-9 space-y-6">
            
            <!-- Global Form for Persistent Settings -->
            <form id="settingsForm" method="POST" action="{{ route('settings.update') }}" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="_tab" :value="activeTab">

                <!-- ================= TAB 1: General Settings (Image 1 Exact Layout: Users, Companies, Languages) ================= -->
                <div x-show="activeTab === 'general'" 
                     x-transition:enter="transition ease-out duration-150"
                     x-transition:enter-start="opacity-0 translate-y-1"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     class="space-y-6">
                    
                    <!-- 1. Users Section (Matches Image 1 "Users") -->
                    <div class="bg-white rounded-xl border border-slate-200 shadow-xs p-4 sm:p-6 space-y-4 sm:space-y-5">
                        <div class="border-b border-slate-100 pb-3 flex flex-col sm:flex-row sm:items-center justify-between gap-1 sm:gap-2">
                            <div>
                                <h2 class="text-sm sm:text-base font-extrabold text-slate-900">{{ __('المستخدمون وصلاحيات النظام (Users)') }}</h2>
                                <p class="text-[11px] sm:text-xs text-slate-500">{{ __('إدارة حسابات المهندسين والمفتشين ودعوة أعضاء فريق الفحص الجدد.') }}</p>
                            </div>
                            <span class="text-[10px] sm:text-xs font-mono font-bold text-slate-400 self-start sm:self-auto">IsoOx / Users</span>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-start">
                            <!-- Left Sub-col: Active Users Count & Manage Link (Image 1 Match) -->
                            <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/70 space-y-3">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-lg bg-blue-50 text-blue-700 flex items-center justify-center">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                                    </div>
                                    <div>
                                        <div class="flex items-center gap-1.5">
                                            <span class="text-base font-extrabold text-slate-900">{{ $userCount ?? 3 }} مستخدمين نشطين</span>
                                            <span class="text-xs text-slate-400 font-en">({{ $userCount ?? 3 }} Active Users)</span>
                                        </div>
                                        <span class="text-[11px] text-slate-500 block">{{ __('مشرفين، مدراء جودة، ومهندسي فحص معتمدين.') }}</span>
                                    </div>
                                </div>

                                <!-- Manage Users & Roles Action Buttons -->
                                <div class="pt-2 border-t border-slate-200/60 flex items-center justify-between gap-2">
                                    <a href="{{ route('users.index') }}" 
                                       class="text-xs font-bold text-[#0E4DA4] hover:underline flex items-center gap-1">
                                        <span>{{ __('إدارة المستخدمين (Manage Users)') }}</span>
                                        <span>&rarr;</span>
                                    </a>
                                    <a href="{{ route('users.create') }}" 
                                       class="px-2.5 py-1 rounded-md bg-[#0E4DA4] text-white font-bold text-[11px] hover:bg-[#0a3a7d] transition">
                                        + مستخدم جديد
                                    </a>
                                </div>
                            </div>

                            <!-- Right Sub-col: Invite New Users (Image 1 Match) -->
                            <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/70 space-y-3">
                                <span class="text-xs font-bold text-slate-900 block">{{ __('دعوة مستخدم جديد (Invite New Users)') }}</span>
                                
                                <div class="space-y-2">
                                    <div class="flex gap-2">
                                        <input type="email" 
                                               id="inviteEmailInput"
                                               name="invite_email"
                                               placeholder="{{ __('Enter e-mail address (أدخل البريد الإلكتروني)') }}" 
                                               class="flex-1 px-3 py-2 rounded-lg border border-slate-300 text-xs font-en focus:border-[#0E4DA4] outline-none bg-white">
                                        
                                        <button type="button" 
                                                onclick="submitInviteUser()"
                                                class="px-4 py-2 rounded-lg bg-[#0E4DA4] hover:bg-[#0a3a7d] text-white font-bold text-xs transition shrink-0 active:scale-95">
                                            دعوة (Invite)
                                        </button>
                                    </div>

                                    <div class="text-[11px] text-slate-400 flex items-center justify-between pt-1">
                                        <span>{{ __('الدعوات المعلقة (Pending Invitations):') }}</span>
                                        <span class="font-mono text-slate-500">demo@safero-eg.com</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 2. Companies Section (Matches Image 1 "Companies") -->
                    <div class="bg-white rounded-xl border border-slate-200 shadow-xs p-4 sm:p-6 space-y-4 sm:space-y-5">
                        <div class="border-b border-slate-100 pb-3 flex flex-col sm:flex-row sm:items-center justify-between gap-1 sm:gap-2">
                            <div>
                                <h2 class="text-sm sm:text-base font-extrabold text-slate-900">{{ __('الشركات والكيانات التابعة (Companies)') }}</h2>
                                <p class="text-[11px] sm:text-xs text-slate-500">{{ __('بيانات المقر الرئيسي للشركة المشغلة للمنصة والفروع المرخصة.') }}</p>
                            </div>
                            <span class="text-[10px] sm:text-xs font-mono font-bold text-slate-400 self-start sm:self-auto">IsoOx / Companies</span>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-start">
                            <!-- Left Sub-col: Primary Company Details (Image 1 Match: YourCompany) -->
                            <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/70 space-y-2.5">
                                <div class="flex items-start justify-between">
                                    <div>
                                        <h3 class="font-bold text-sm text-slate-900">{{ setting('company_name_ar', 'شركة سافيرو للخدمات والاستشارات الهندسية') }}</h3>
                                        <p class="text-xs text-slate-500 font-en font-medium">{{ setting('company_name_en', 'SAFERO Services & Consultations') }}</p>
                                    </div>
                                    <span class="text-[10px] bg-emerald-50 text-emerald-700 px-2 py-0.5 rounded font-bold border border-emerald-200">{{ __('الشركة الرئيسية (Primary)') }}</span>
                                </div>

                                <p class="text-xs text-slate-600 font-en leading-relaxed">
                                    {{ setting('company_address', '215- Sporting - Port Said Main Street - Sidi Gaber - Alexandria-Egypt') }}
                                </p>

                                <div class="text-[11px] text-slate-500 space-y-1 pt-1 font-mono">
                                    <div>{{ __('السجل التجاري (CR):') }} <strong class="text-slate-800">{{ setting('company_cr', '145892') }}</strong></div>
                                    <div>{{ __('البطاقة الضريبية (Tax ID):') }} <strong class="text-slate-800">{{ setting('company_tax_id', '741-982-310') }}</strong></div>
                                    <div>{{ __('الهاتف:') }} <strong class="text-slate-800" dir="ltr">{{ setting('company_phone', '+2-01508367666') }}</strong></div>
                                </div>

                                <div class="pt-2 border-t border-slate-200/60">
                                    <button type="button" 
                                            @click="activeTab = 'company'"
                                            class="text-xs font-bold text-[#0E4DA4] hover:underline flex items-center gap-1">
                                        <span>{{ __('تحديث بيانات الشركة (Update Info)') }}</span>
                                        <span>&rarr;</span>
                                    </button>
                                </div>
                            </div>

                            <!-- Right Sub-col: Multi-Company Info (Image 1 Match) -->
                            <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/70 space-y-3">
                                <div class="flex items-center justify-between">
                                    <span class="text-xs font-bold text-slate-900">{{ __('سجل الكيانات المرخصة') }}</span>
                                    <span class="text-xs font-mono font-bold text-slate-600">1 Company</span>
                                </div>

                                <p class="text-xs text-slate-500">
                                    يتيح نظام Safero ERP تشغيل عدة شركات وفروع مستقلة تحت نفس المنصة السحابية مع مشاركة الفنيين وقواعد البيانات.
                                </p>

                                <div class="p-3 rounded-lg bg-white border border-slate-200 flex items-center justify-between">
                                    <div class="flex items-center gap-2">
                                        <div class="w-7 h-7 rounded bg-[#0E4DA4] text-white flex items-center justify-center font-bold text-xs">S</div>
                                        <div>
                                            <span class="text-xs font-bold text-slate-800 block">{{ __('المقر الرئيسي - الإسكندرية') }}</span>
                                            <span class="text-[10px] text-slate-400">Headquarters - Alex Branch</span>
                                        </div>
                                    </div>
                                    <span class="text-[10px] bg-slate-100 text-slate-600 px-2 py-0.5 rounded font-bold">{{ __('نشط') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 3. Languages Section (Matches Image 1 "Languages") -->
                    <div class="bg-white rounded-xl border border-slate-200 shadow-xs p-4 sm:p-6 space-y-4 sm:space-y-5">
                        <div class="border-b border-slate-100 pb-3 flex flex-col sm:flex-row sm:items-center justify-between gap-1 sm:gap-2">
                            <div>
                                <h2 class="text-sm sm:text-base font-extrabold text-slate-900">{{ __('اللغات والموقع الجغرافي (Languages &amp; Translations)') }}</h2>
                                <p class="text-[11px] sm:text-xs text-slate-500">{{ __('ضبط اللغة الافتراضية للواجهة والتقارير الرسمية والمنطقة الزمنية والعملة.') }}</p>
                            </div>
                            <span class="text-[10px] sm:text-xs font-mono font-bold text-slate-400 self-start sm:self-auto">IsoOx / Languages</span>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-start">
                            <!-- Left Sub-col: Active Languages (Image 1 Match) -->
                            <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/70 space-y-3">
                                <div class="flex items-center justify-between">
                                    <span class="text-xs font-bold text-slate-900">{{ __('اللغات المفعلة بالنظام') }}</span>
                                    <span class="text-xs font-mono font-bold text-slate-600">2 Languages</span>
                                </div>

                                <div class="space-y-2">
                                    <div class="flex items-center justify-between p-2.5 rounded bg-white border border-slate-200 text-xs">
                                        <div class="flex items-center gap-2">
                                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                                            <span class="font-bold text-slate-800">{{ __('العربية (Arabic)') }}</span>
                                        </div>
                                        <span class="text-[10px] font-bold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded">{{ __('الافتراضية RTL') }}</span>
                                    </div>

                                    <div class="flex items-center justify-between p-2.5 rounded bg-white border border-slate-200 text-xs">
                                        <div class="flex items-center gap-2">
                                            <span class="w-2 h-2 rounded-full bg-blue-500"></span>
                                            <span class="font-bold text-slate-800">{{ __('English (الإنجليزية)') }}</span>
                                        </div>
                                        <span class="text-[10px] font-bold text-blue-700 bg-blue-50 px-2 py-0.5 rounded">{{ __('مفعلة LTR') }}</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Right Sub-col: Select Default Locale & Timezone -->
                            <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/70 space-y-3">
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1">{{ __('اللغة الافتراضية للنظام') }}</label>
                                    <select name="app_locale" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs focus:border-[#0E4DA4] outline-none bg-white">
                                        <option value="ar" {{ setting('app_locale', 'ar') === 'ar' ? 'selected' : '' }}>{{ __('العربية (Arabic - RTL)') }}</option>
                                        <option value="en" {{ setting('app_locale', 'ar') === 'en' ? 'selected' : '' }}>{{ __('English (الإنجليزية - LTR)') }}</option>
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1">{{ __('المنطقة الزمنية (Timezone)') }}</label>
                                    <select name="app_timezone" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs font-mono focus:border-[#0E4DA4] outline-none bg-white">
                                        <option value="Africa/Cairo" {{ setting('app_timezone', 'Africa/Cairo') === 'Africa/Cairo' ? 'selected' : '' }}>{{ __('Africa/Cairo (توقيت القاهرة GMT+2)') }}</option>
                                        <option value="Asia/Riyadh" {{ setting('app_timezone') === 'Asia/Riyadh' ? 'selected' : '' }}>{{ __('Asia/Riyadh (توقيت الرياض GMT+3)') }}</option>
                                        <option value="Asia/Dubai" {{ setting('app_timezone') === 'Asia/Dubai' ? 'selected' : '' }}>{{ __('Asia/Dubai (توقيت دبي GMT+4)') }}</option>
                                        <option value="UTC" {{ setting('app_timezone') === 'UTC' ? 'selected' : '' }}>{{ __('UTC (توقيت جرينتش)') }}</option>
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1">{{ __('العملة الافتراضية') }}</label>
                                    <select name="app_currency" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs font-mono focus:border-[#0E4DA4] outline-none bg-white">
                                        <option value="EGP" {{ setting('app_currency', 'EGP') === 'EGP' ? 'selected' : '' }}>{{ __('EGP - جنيه مصري') }}</option>
                                        <option value="USD" {{ setting('app_currency') === 'USD' ? 'selected' : '' }}>USD - US Dollar</option>
                                        <option value="SAR" {{ setting('app_currency') === 'SAR' ? 'selected' : '' }}>{{ __('SAR - ريال سعودي') }}</option>
                                        <option value="AED" {{ setting('app_currency') === 'AED' ? 'selected' : '' }}>{{ __('AED - درهم إماراتي') }}</option>
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1">{{ __('ضريبة القيمة المضافة الافتراضية (%)') }}</label>
                                    <input type="number" step="0.01" min="0" max="100"
                                           name="default_tax_rate"
                                           x-model="defaultTaxRate"
                                           placeholder="14"
                                           class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs font-mono font-bold focus:border-[#0E4DA4] outline-none bg-white" dir="ltr">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 3.5 Bank Account & Invoicing Quick Summary Card -->
                    <div class="bg-white rounded-xl border border-slate-200 shadow-xs p-4 sm:p-6 space-y-4">
                        <div class="border-b border-slate-100 pb-3 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-lg bg-blue-50 border border-blue-200 flex items-center justify-center shrink-0">
                                    <img src="{{ asset('branding/IsoOx-icons/account.svg') }}" class="w-5 h-5 object-contain" alt="Billing">
                                </div>
                                <div>
                                    <h2 class="text-sm sm:text-base font-extrabold text-slate-900">{{ __('الحساب البنكي وإعدادات الفواتير (Bank & Invoicing)') }}</h2>
                                    <p class="text-[11px] sm:text-xs text-slate-500">{{ __('بيانات التحويل البنكي (IBAN / SWIFT / InstaPay) وشروط السداد المطبوعة على الفواتير وعروض الأسعار.') }}</p>
                                </div>
                            </div>
                            <button type="button"
                                    @click="activeTab = 'billing'"
                                    class="px-3.5 py-1.5 rounded-lg bg-[#0E4DA4] hover:bg-[#0a3a7d] text-white font-bold text-xs transition flex items-center gap-1.5 shadow-xs self-start sm:self-auto cursor-pointer">
                                <span>{{ __('تعديل بيانات البنك والفواتير') }}</span>
                                <span>&larr;</span>
                            </button>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-3 text-xs">
                            <div class="p-3 rounded-lg bg-slate-50 border border-slate-200 space-y-0.5">
                                <span class="text-[10px] font-bold text-slate-400 block">{{ __('اسم البنك المعتمد:') }}</span>
                                <strong class="text-slate-900 block" x-text="bankName || '{{ __('غير محدد') }}'"></strong>
                            </div>
                            <div class="p-3 rounded-lg bg-slate-50 border border-slate-200 space-y-0.5">
                                <span class="text-[10px] font-bold text-slate-400 block">IBAN:</span>
                                <strong class="font-mono text-slate-900 block break-all" dir="ltr" x-text="bankIban || '-'"></strong>
                            </div>
                            <div class="p-3 rounded-lg bg-slate-50 border border-slate-200 space-y-0.5">
                                <span class="text-[10px] font-bold text-slate-400 block">SWIFT / InstaPay:</span>
                                <strong class="font-mono text-slate-900 block" dir="ltr" x-text="[bankSwift, instapayAddress].filter(Boolean).join(' • ') || '-'"></strong>
                            </div>
                        </div>
                    </div>

                    <!-- 4. Google Sheets Sync Integration Section (Quick Access) -->
                    <div class="bg-gradient-to-r from-emerald-50/60 to-white rounded-xl border border-emerald-200/80 shadow-xs p-6 space-y-4">
                        <div class="flex items-center justify-between pb-3 border-b border-emerald-100 flex-wrap gap-2">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-lg bg-emerald-600 text-white flex items-center justify-center font-bold shadow-xs">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                </div>
                                <div>
                                    <div class="flex items-center gap-2">
                                        <h2 class="text-base font-extrabold text-slate-900">{{ __('ربط وتزامن Google Sheets (Google Sheets Integration)') }}</h2>
                                        <span class="text-[10px] font-bold px-2 py-0.5 rounded-full {{ setting('google_sheets_webhook_url') ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                            {{ setting('google_sheets_webhook_url') ? 'متصل ومفعل' : 'بحاجة إلى تهيئة' }}
                                        </span>
                                    </div>
                                    <p class="text-xs text-slate-500">{{ __('مزامنة أوامر الشغل وجداول الفحص الميداني لحظياً وبشكل مجدول يومياً في تمام الساعة 06:00 صباحاً.') }}</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-2">
                                <button type="button" 
                                        @click="activeTab = 'google_sheets'"
                                        class="px-3.5 py-1.5 rounded-lg bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-xs transition flex items-center gap-1 shadow-xs">
                                    <span>{{ __('تهيئة وضبط الربط الكامل') }}</span>
                                    <span>&larr;</span>
                                </button>
                                <a href="{{ route('tasks.index') }}" class="px-3 py-1.5 rounded-lg border border-slate-200 hover:bg-white text-slate-700 font-bold text-xs transition">
                                    لوحة أوامر الشغل
                                </a>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
                            <div class="p-3 bg-white rounded-lg border border-emerald-100 space-y-1">
                                <span class="text-[11px] font-bold text-slate-500 block">{{ __('رابط Webhook المفعل حالياً:') }}</span>
                                <span class="font-mono text-slate-700 break-all text-[11px] block dir-ltr text-left">
                                    {{ setting('google_sheets_webhook_url') ?: 'لم يتم إدخال رابط Webhook بعد' }}
                                </span>
                            </div>
                            <div class="p-3 bg-white rounded-lg border border-emerald-100 space-y-1">
                                <span class="text-[11px] font-bold text-slate-500 block">{{ __('معرف جدول البيانات (Spreadsheet ID):') }}</span>
                                <span class="font-mono text-slate-700 break-all text-[11px] block dir-ltr text-left">
                                    {{ setting('google_sheet_id') ?: 'لم يتم إدخال ID الملف بعد' }}
                                </span>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- ================= TAB 2: Company Profile Section ================= -->
                <div x-show="activeTab === 'company'" 
                     x-transition:enter="transition ease-out duration-150"
                     x-transition:enter-start="opacity-0 translate-y-1"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     class="bg-white rounded-xl border border-slate-200 shadow-xs p-6 space-y-6">
                    
                    <div class="border-b border-slate-100 pb-3">
                        <h2 class="text-base font-extrabold text-slate-900">{{ __('بيانات وهوية الشركة القانونية (Company Profile)') }}</h2>
                        <p class="text-xs text-slate-500">{{ __('المعلومات القانونية والتجارية للشركة المستخدمة في الشهادات والمستندات الرسمية والفوترة.') }}</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- Arabic Name -->
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">{{ __('اسم الشركة (بالعربية) *') }}</label>
                            <input type="text" 
                                   name="company_name_ar" 
                                   value="{{ setting('company_name_ar', 'شركة سافيرو للخدمات والاستشارات الهندسية') }}" 
                                   required
                                   class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs focus:border-[#0E4DA4] focus:ring-1 focus:ring-[#0E4DA4] outline-none">
                        </div>

                        <!-- English Name -->
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">{{ __('اسم الشركة (بالإنجليزية) *') }}</label>
                            <input type="text" 
                                   name="company_name_en" 
                                   value="{{ setting('company_name_en', 'SAFERO Services & Consultations') }}" 
                                   required
                                   class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs font-en focus:border-[#0E4DA4] focus:ring-1 focus:ring-[#0E4DA4] outline-none">
                        </div>

                        <!-- Tagline -->
                        <div class="md:col-span-2">
                            <label class="block text-xs font-bold text-slate-700 mb-1">{{ __('الشعار والوصف القانوني المعتمد') }}</label>
                            <input type="text" 
                                   name="company_tagline" 
                                   value="{{ setting('company_tagline', 'Accredited Inspection Body (ISO/IEC 17020) & Lifting Equipment Certification') }}" 
                                   class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs font-en focus:border-[#0E4DA4] focus:ring-1 focus:ring-[#0E4DA4] outline-none">
                        </div>

                        <!-- Address -->
                        <div class="md:col-span-2">
                            <label class="block text-xs font-bold text-slate-700 mb-1">{{ __('العنوان والفرع الرئيسي *') }}</label>
                            <input type="text" 
                                   name="company_address" 
                                   value="{{ setting('company_address', '215- Sporting - Port Said Main Street - Sidi Gaber - Alexandria-Egypt') }}" 
                                   required
                                   class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs font-en focus:border-[#0E4DA4] focus:ring-1 focus:ring-[#0E4DA4] outline-none">
                        </div>

                        <!-- Phone -->
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">{{ __('رقم الهاتف / الواتساب الرسمي *') }}</label>
                            <input type="text" 
                                   name="company_phone" 
                                   value="{{ setting('company_phone', '+2-01508367666') }}" 
                                   required
                                   class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs font-mono focus:border-[#0E4DA4] focus:ring-1 focus:ring-[#0E4DA4] outline-none" dir="ltr">
                        </div>

                        <!-- Email -->
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">{{ __('البريد الإلكتروني الرسمي *') }}</label>
                            <input type="email" 
                                   name="company_email" 
                                   value="{{ setting('company_email', 'info@safero-eg.com') }}" 
                                   required
                                   class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs font-en focus:border-[#0E4DA4] focus:ring-1 focus:ring-[#0E4DA4] outline-none" dir="ltr">
                        </div>

                        <!-- Website -->
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">{{ __('الموقع الإلكتروني') }}</label>
                            <input type="url" 
                                   name="company_website" 
                                   value="{{ setting('company_website', 'https://safero-eg.com') }}" 
                                   class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs font-en focus:border-[#0E4DA4] focus:ring-1 focus:ring-[#0E4DA4] outline-none" dir="ltr">
                        </div>

                        <!-- WordPress Certificate Verification URL -->
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">{{ __('رابط التحقق من الشهادات (WordPress)') }}</label>
                            <input type="url" 
                                   name="wordpress_verify_url" 
                                   value="{{ setting('wordpress_verify_url', config('app.wordpress_verify_url', 'https://safero-eg.com/verification/')) }}" 
                                   placeholder="https://safero-eg.com/verification/"
                                   class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs font-en focus:border-[#0E4DA4] focus:ring-1 focus:ring-[#0E4DA4] outline-none" dir="ltr">
                        </div>

                        <!-- Commercial Registration -->
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">{{ __('رقم السجل التجاري (CR)') }}</label>
                            <input type="text" 
                                   name="company_cr" 
                                   value="{{ setting('company_cr', '145892') }}" 
                                   class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs font-mono focus:border-[#0E4DA4] focus:ring-1 focus:ring-[#0E4DA4] outline-none">
                        </div>

                        <!-- Tax ID -->
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">{{ __('رقم البطاقة الضريبية (Tax ID)') }}</label>
                            <input type="text" 
                                   name="company_tax_id" 
                                   value="{{ setting('company_tax_id', '741-982-310') }}" 
                                   class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs font-mono focus:border-[#0E4DA4] focus:ring-1 focus:ring-[#0E4DA4] outline-none">
                        </div>
                    </div>

                    <div class="pt-3 border-t border-slate-100 flex items-center justify-between flex-wrap gap-2">
                        <span class="text-xs text-slate-500">{{ __('لتعديل بيانات التحويل البنكي (IBAN / SWIFT) وشروط الفواتير المطبوعة:') }}</span>
                        <button type="button" @click="activeTab = 'billing'" class="text-xs font-bold text-[#0E4DA4] hover:underline flex items-center gap-1 cursor-pointer">
                            <span>{{ __('الانتقال إلى إعدادات الحساب البنكي والفواتير') }}</span>
                            <span>&larr;</span>
                        </button>
                    </div>
                </div>

                <!-- ================= TAB 2.5: Bank Account, Invoicing & Quotations Section ================= -->
                <div x-show="activeTab === 'billing'" 
                     x-transition:enter="transition ease-out duration-150"
                     x-transition:enter-start="opacity-0 translate-y-1"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     class="space-y-6">

                    <input type="hidden" name="_billing_booleans_present" value="1">

                    <!-- Section 1: Bank Account & Wire Transfer Details -->
                    <div class="bg-white rounded-xl border border-slate-200 shadow-xs p-5 sm:p-6 space-y-5">
                        <div class="border-b border-slate-100 pb-3 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-xl bg-[#0E4DA4]/10 border border-[#0E4DA4]/20 flex items-center justify-center shrink-0">
                                    <img src="{{ asset('branding/IsoOx-icons/account.svg') }}" class="w-5 h-5 object-contain" alt="Bank">
                                </div>
                                <div>
                                    <h2 class="text-base font-extrabold text-slate-900">{{ __('بيانات الحساب البنكي والتحويلات المالية (Bank Details)') }}</h2>
                                    <p class="text-xs text-slate-500">{{ __('تظهر هذه البيانات في جدول التحويل البنكي داخل الفواتير الضريبية وعروض الأسعار المعتمدة.') }}</p>
                                </div>
                            </div>
                            <span class="text-[10px] font-mono font-bold bg-blue-50 text-[#0E4DA4] border border-blue-200 px-2.5 py-1 rounded-full self-start sm:self-auto">
                                Invoice &amp; Wire Transfer
                            </span>
                        </div>

                        <!-- Visibility Toggles -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                            <div class="p-3.5 rounded-xl border border-slate-200 bg-slate-50/70 flex items-center justify-between gap-3">
                                <div>
                                    <span class="font-bold text-xs text-slate-900 block">{{ __('إظهار بيانات الحساب البنكي في الفواتير') }}</span>
                                    <span class="text-[11px] text-slate-500">{{ __('عرض صندوق (بيانات التحويل البنكي) أسفل الفاتورة المطبوعة.') }}</span>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer shrink-0">
                                    <input type="checkbox" name="show_bank_details_on_invoice" value="1" x-model="showBankOnInvoice" class="sr-only peer">
                                    <div class="w-11 h-6 bg-slate-300 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-[#006837]"></div>
                                </label>
                            </div>

                            <div class="p-3.5 rounded-xl border border-slate-200 bg-slate-50/70 flex items-center justify-between gap-3">
                                <div>
                                    <span class="font-bold text-xs text-slate-900 block">{{ __('إظهار بيانات الحساب البنكي في عروض الأسعار') }}</span>
                                    <span class="text-[11px] text-slate-500">{{ __('إدراج بيانات التحويل البنكي في صفحة عرض السعر ورسالة الواتساب.') }}</span>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer shrink-0">
                                    <input type="checkbox" name="show_bank_details_on_quotation" value="1" x-model="showBankOnQuotation" class="sr-only peer">
                                    <div class="w-11 h-6 bg-slate-300 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-[#006837]"></div>
                                </label>
                            </div>
                        </div>

                        <!-- Bank Account Inputs Grid -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <!-- Bank Name -->
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">{{ __('اسم البنك (Bank Name)') }}</label>
                                <input type="text"
                                       name="bank_name"
                                       x-model="bankName"
                                       placeholder="{{ __('مثال: البنك الأهلي المصري (NBE)') }}"
                                       class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs focus:border-[#0E4DA4] focus:ring-1 focus:ring-[#0E4DA4] outline-none">
                            </div>

                            <!-- Bank Branch -->
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">{{ __('الفرع (Bank Branch - اختياري)') }}</label>
                                <input type="text"
                                       name="bank_branch"
                                       x-model="bankBranch"
                                       placeholder="{{ __('مثال: فرع سبورتنج - الإسكندرية') }}"
                                       class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs focus:border-[#0E4DA4] focus:ring-1 focus:ring-[#0E4DA4] outline-none">
                            </div>

                            <!-- Beneficiary / Account Name -->
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">{{ __('اسم المستفيد / صاحب الحساب (اختياري)') }}</label>
                                <input type="text"
                                       name="bank_account_name"
                                       x-model="bankAccountName"
                                       placeholder="{{ __('مثال: شركة سافيرو للخدمات والاستشارات الهندسية') }}"
                                       class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs focus:border-[#0E4DA4] focus:ring-1 focus:ring-[#0E4DA4] outline-none">
                            </div>

                            <!-- Account Number -->
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">{{ __('رقم الحساب البنكي (Account No - اختياري)') }}</label>
                                <input type="text"
                                       name="bank_account_number"
                                       x-model="bankAccountNumber"
                                       placeholder="00300000000123456789"
                                       dir="ltr"
                                       class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs font-mono text-left focus:border-[#0E4DA4] focus:ring-1 focus:ring-[#0E4DA4] outline-none">
                            </div>

                            <!-- IBAN -->
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">{{ __('رقم الحساب الدولي (IBAN)') }}</label>
                                <input type="text"
                                       name="bank_iban"
                                       x-model="bankIban"
                                       placeholder="EG940003000000000123456789001"
                                       dir="ltr"
                                       class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs font-mono font-bold text-left focus:border-[#0E4DA4] focus:ring-1 focus:ring-[#0E4DA4] outline-none">
                            </div>

                            <!-- SWIFT / BIC -->
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">{{ __('كود السويفت (SWIFT / BIC Code)') }}</label>
                                <input type="text"
                                       name="bank_swift"
                                       x-model="bankSwift"
                                       placeholder="NBEGEGCX"
                                       dir="ltr"
                                       class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs font-mono font-bold text-left focus:border-[#0E4DA4] focus:ring-1 focus:ring-[#0E4DA4] outline-none">
                            </div>

                            <!-- InstaPay / E-Wallet -->
                            <div class="md:col-span-2">
                                <label class="block text-xs font-bold text-slate-700 mb-1">{{ __('عنوان إنستاباي أو المحفظة الإلكترونية (InstaPay / E-Wallet - اختياري)') }}</label>
                                <input type="text"
                                       name="instapay_address"
                                       x-model="instapayAddress"
                                       placeholder="safero@instapay / 01508367666"
                                       dir="ltr"
                                       class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs font-mono text-left focus:border-[#0E4DA4] focus:ring-1 focus:ring-[#0E4DA4] outline-none">
                                <span class="text-[10px] text-slate-400 block mt-1">{{ __('اترك أي حقل فارغاً إذا كنت لا ترغب في ظهوره داخل صندوق الفاتورة.') }}</span>
                            </div>
                        </div>

                        <!-- Live Invoice Box Preview (Matches Exact Invoice Layout) -->
                        <div class="pt-3 border-t border-slate-100">
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-[11px] font-bold text-slate-600">{{ __('معاينة حية لشكل الصندوق أسفل الفاتورة المطبوعة (Live Invoice Preview):') }}</span>
                                <span class="text-[10px] font-mono text-emerald-700 bg-emerald-50 border border-emerald-200 px-2 py-0.5 rounded">{{ __('تحديث لحظي') }}</span>
                            </div>

                            <div class="p-4 rounded-xl bg-slate-50/70 border border-dashed border-slate-300 max-w-xl space-y-2.5 text-[11px]">
                                <!-- Tafqeet Preview -->
                                <div x-show="showTafqeetOnInvoice" class="p-2.5 rounded-lg bg-white border border-slate-200">
                                    <span class="text-[10px] font-bold text-slate-400 block">{{ __('المبلغ بالحروف (Amount in Words):') }}</span>
                                    <span class="font-bold text-slate-900">{{ __('فقط تسعة آلاف ومائة وعشرون جنيه مصري لا غير') }}</span>
                                </div>

                                <!-- Bank Details Preview -->
                                <div x-show="showBankOnInvoice" class="p-2.5 rounded-lg bg-white border border-slate-200 space-y-1">
                                    <div class="font-bold text-slate-800 text-[10.5px]">{{ __('بيانات التحويل البنكي (Bank Details):') }}</div>
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-3 gap-y-0.5 text-[10px] text-slate-600 font-mono">
                                        <div x-show="bankName">
                                            {{ __('البنك:') }} <strong class="text-slate-800" x-text="bankName"></strong>
                                            <span x-show="bankBranch" class="text-slate-500" x-text="' - ' + bankBranch"></span>
                                        </div>
                                        <div x-show="bankSwift">SWIFT: <strong class="text-slate-800" dir="ltr" x-text="bankSwift"></strong></div>
                                        <div x-show="bankAccountName" class="sm:col-span-2">{{ __('المستفيد:') }} <strong class="text-slate-800" x-text="bankAccountName"></strong></div>
                                        <div x-show="bankAccountNumber" class="sm:col-span-2">{{ __('رقم الحساب:') }} <strong class="text-slate-900" dir="ltr" x-text="bankAccountNumber"></strong></div>
                                        <div x-show="bankIban" class="sm:col-span-2">IBAN: <strong class="text-slate-900" dir="ltr" x-text="bankIban"></strong></div>
                                        <div x-show="instapayAddress" class="sm:col-span-2">InstaPay: <strong class="text-slate-900" dir="ltr" x-text="instapayAddress"></strong></div>
                                    </div>
                                </div>

                                <!-- Default Terms Preview -->
                                <div class="text-[10.5px] text-slate-500 leading-relaxed pt-0.5">
                                    <p x-text="invoiceTerms || '{{ __('تعتبر شهادات الفحص سارية فور استيفاء شروط السداد والاعتماد الفني.') }}'"></p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Section 2: Invoice Defaults, Tax, Numbering & Print Options -->
                    <div class="bg-white rounded-xl border border-slate-200 shadow-xs p-5 sm:p-6 space-y-5">
                        <div class="border-b border-slate-100 pb-3">
                            <h3 class="text-base font-extrabold text-slate-900">{{ __('إعدادات الفواتير الضريبية وشروط السداد (Invoice Preferences)') }}</h3>
                            <p class="text-xs text-slate-500">{{ __('التحكم في الترقيم التلقائي، فترة الاستحقاق، الضريبة الافتراضية، الشروط المطبوعة، والختم الرسمي.') }}</p>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                            <!-- Invoice Prefix -->
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">{{ __('بادئة ترقيم الفواتير') }}</label>
                                <input type="text"
                                       name="invoice_prefix"
                                       value="{{ setting('invoice_prefix', 'INV') }}"
                                       placeholder="INV"
                                       dir="ltr"
                                       class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs font-mono font-bold text-left focus:border-[#0E4DA4] outline-none">
                                <span class="text-[10px] text-slate-400 block mt-0.5 font-mono">INV-{{ date('Y') }}-0001</span>
                            </div>

                            <!-- Default Due Days -->
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">{{ __('مهلة الاستحقاق (أيام)') }}</label>
                                <input type="number" min="0" max="365"
                                       name="invoice_due_days"
                                       value="{{ setting('invoice_due_days', 15) }}"
                                       dir="ltr"
                                       class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs font-mono font-bold text-left focus:border-[#0E4DA4] outline-none">
                                <span class="text-[10px] text-slate-400 block mt-0.5">{{ __('تاريخ الاستحقاق التلقائي') }}</span>
                            </div>

                            <!-- Default Payment Method -->
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">{{ __('طريقة السداد الافتراضية') }}</label>
                                <select name="invoice_default_payment_method" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs font-bold focus:border-[#0E4DA4] outline-none bg-white">
                                    <option value="cash" {{ setting('invoice_default_payment_method', 'cash') === 'cash' ? 'selected' : '' }}>{{ __('نقداً (كاش)') }}</option>
                                    <option value="bank_transfer" {{ setting('invoice_default_payment_method') === 'bank_transfer' ? 'selected' : '' }}>{{ __('تحويل بنكي (Bank Transfer)') }}</option>
                                    <option value="cheque" {{ setting('invoice_default_payment_method') === 'cheque' ? 'selected' : '' }}>{{ __('شيك مصرفي (Cheque)') }}</option>
                                    <option value="other" {{ setting('invoice_default_payment_method') === 'other' ? 'selected' : '' }}>{{ __('أخرى') }}</option>
                                </select>
                            </div>

                            <!-- Default VAT Synced Input -->
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">{{ __('ضريبة القيمة المضافة (%)') }}</label>
                                <input type="number" step="0.01" min="0" max="100"
                                       x-model="defaultTaxRate"
                                       placeholder="14"
                                       dir="ltr"
                                       class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs font-mono font-bold text-left focus:border-[#0E4DA4] outline-none">
                                <span class="text-[10px] text-slate-400 block mt-0.5">{{ __('تُطبق تلقائياً عند الإنشاء') }}</span>
                            </div>
                        </div>

                        <!-- Print Toggles: Tafqeet & Official Stamp -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                            <div class="p-3.5 rounded-xl border border-slate-200 bg-slate-50/70 flex items-center justify-between gap-3">
                                <div>
                                    <span class="font-bold text-xs text-slate-900 block">{{ __('إظهار تفقيط المبلغ بالحروف (Amount in Words)') }}</span>
                                    <span class="text-[11px] text-slate-500">{{ __('كتابة إجمالي الفاتورة باللغة العربية تلقائياً.') }}</span>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer shrink-0">
                                    <input type="checkbox" name="show_tafqeet_on_invoice" value="1" x-model="showTafqeetOnInvoice" class="sr-only peer">
                                    <div class="w-11 h-6 bg-slate-300 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-[#006837]"></div>
                                </label>
                            </div>

                            <div class="p-3.5 rounded-xl border border-slate-200 bg-slate-50/70 flex items-center justify-between gap-3">
                                <div>
                                    <span class="font-bold text-xs text-slate-900 block">{{ __('إظهار الختم والتوقيع المعتمد في الفاتورة') }}</span>
                                    <span class="text-[11px] text-slate-500">{{ __('طباعة ختم الشركة وتوقيع المدير أسفل الفاتورة.') }}</span>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer shrink-0">
                                    <input type="checkbox" name="show_stamp_on_invoice" value="1" x-model="showStampOnInvoice" class="sr-only peer">
                                    <div class="w-11 h-6 bg-slate-300 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-[#006837]"></div>
                                </label>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <!-- Default Invoice Terms -->
                            <div class="md:col-span-2">
                                <label class="block text-xs font-bold text-slate-700 mb-1">{{ __('شروط السداد والاعتماد الافتراضية أسفل الفاتورة') }}</label>
                                <input type="text"
                                       name="invoice_default_terms"
                                       x-model="invoiceTerms"
                                       placeholder="{{ __('تعتبر شهادات الفحص سارية فور استيفاء شروط السداد والاعتماد الفني.') }}"
                                       class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs focus:border-[#0E4DA4] focus:ring-1 focus:ring-[#0E4DA4] outline-none">
                            </div>

                            <!-- Default Invoice Notes -->
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">{{ __('ملاحظات افتراضية للفواتير الجديدة (اختياري)') }}</label>
                                <input type="text"
                                       name="invoice_default_notes"
                                       value="{{ setting('invoice_default_notes', '') }}"
                                       placeholder="{{ __('مثال: يرجى إرسال إيصال التحويل لإدارة الحسابات...') }}"
                                       class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs focus:border-[#0E4DA4] focus:ring-1 focus:ring-[#0E4DA4] outline-none">
                            </div>

                            <!-- Signatory Title -->
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">{{ __('مسمى التوقيع والاعتماد أسفل الفاتورة') }}</label>
                                <input type="text"
                                       name="invoice_signatory_title"
                                       value="{{ setting('invoice_signatory_title', 'إدارة الحسابات والختم الرسمي المعتمد') }}"
                                       placeholder="{{ __('إدارة الحسابات والختم الرسمي المعتمد') }}"
                                       class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs focus:border-[#0E4DA4] focus:ring-1 focus:ring-[#0E4DA4] outline-none">
                            </div>
                        </div>
                    </div>

                    <!-- Section 3: Quotations Defaults -->
                    <div class="bg-white rounded-xl border border-slate-200 shadow-xs p-5 sm:p-6 space-y-5">
                        <div class="border-b border-slate-100 pb-3">
                            <h3 class="text-base font-extrabold text-slate-900">{{ __('الإعدادات الافتراضية لعروض الأسعار (Quotations Defaults)') }}</h3>
                            <p class="text-xs text-slate-500">{{ __('تُملأ تلقائياً عند إنشاء عرض سعر جديد مع إمكانية تعديلها لكل عرض سعر.') }}</p>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <!-- Quotation Prefix -->
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">{{ __('بادئة ترقيم عروض الأسعار') }}</label>
                                <input type="text"
                                       name="quotation_prefix"
                                       value="{{ setting('quotation_prefix', 'QUO') }}"
                                       placeholder="QUO"
                                       dir="ltr"
                                       class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs font-mono font-bold text-left focus:border-[#0E4DA4] outline-none">
                                <span class="text-[10px] text-slate-400 block mt-0.5 font-mono">QUO-{{ date('Y') }}-0001</span>
                            </div>

                            <!-- Quotation Validity Days -->
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">{{ __('مدة صلاحية عرض السعر (أيام)') }}</label>
                                <input type="number" min="1" max="365"
                                       name="quotation_validity_days"
                                       value="{{ setting('quotation_validity_days', 30) }}"
                                       dir="ltr"
                                       class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs font-mono font-bold text-left focus:border-[#0E4DA4] outline-none">
                            </div>

                            <!-- Default Payment Terms -->
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">{{ __('شروط الدفع الافتراضية لعرض السعر') }}</label>
                                <input type="text"
                                       name="quotation_default_payment_terms"
                                       value="{{ setting('quotation_default_payment_terms', 'سداد 50% مقدم و 50% عند تسليم الشهادات') }}"
                                       class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs focus:border-[#0E4DA4] outline-none">
                            </div>

                            <!-- Default General Terms & Conditions -->
                            <div class="md:col-span-3">
                                <label class="block text-xs font-bold text-slate-700 mb-1">{{ __('الشروط والأحكام العامة الافتراضية لعروض الأسعار') }}</label>
                                <textarea name="quotation_default_terms" rows="3"
                                          class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs focus:border-[#0E4DA4] outline-none">{{ setting('quotation_default_terms', "1. الأسعار سارية لمدة 30 يوماً من تاريخه.\n2. تلتزم الشركة بتقديم أوزان المعايرة المعتمدة وسائقين مرخصين أثناء الاختبارات.\n3. تسلم الشهادات خلال 48 ساعة من تاريخ إتمام الفحص واعتماده.") }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ================= TAB 3: Branding & Assets Section (Logo, Stamp, BG Image 5) ================= -->
                <div x-show="activeTab === 'branding'" 
                     x-transition:enter="transition ease-out duration-150"
                     x-transition:enter-start="opacity-0 translate-y-1"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     class="bg-white rounded-xl border border-slate-200 shadow-xs p-6 space-y-6">
                    
                    <div class="border-b border-slate-100 pb-3">
                        <h2 class="text-base font-extrabold text-slate-900">{{ __('الشعار، الأختام، والقوالب الرسمية (Branding &amp; Assets)') }}</h2>
                        <p class="text-xs text-slate-500">{{ __('رفع وإدارة شعار الشركة، الختم الدائري المعتمد، ورقة القالب الخلفية للشهادات، والتوقيعات الرقمية.') }}</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        
                        <!-- 1. Company Logo -->
                        <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/60 space-y-3">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-bold text-slate-900">{{ __('شعار الشركة (Company Logo)') }}</span>
                                <span class="text-[10px] text-slate-400 font-en">PNG, JPG, SVG</span>
                            </div>

                            <div class="flex items-center gap-4">
                                <div class="w-20 h-20 rounded-xl bg-white border border-slate-200 p-2 flex items-center justify-center shrink-0 shadow-2xs">
                                    <img src="{{ asset(setting('logo_path', '/branding/safero_logo.jpg')) }}" alt="Logo" class="max-h-16 max-w-full object-contain">
                                </div>
                                <div class="flex-1 space-y-1.5">
                                    <input type="file" 
                                           name="logo_file" 
                                           accept="image/*"
                                           class="w-full text-xs text-slate-500 file:mr-2 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:text-xs file:font-bold file:bg-[#0E4DA4] file:text-white hover:file:bg-[#0a3a7d] cursor-pointer">
                                    <span class="text-[10px] text-slate-400 block">{{ __('يظهر في الهيدر، الفواتير، وبوابة التحقق QR.') }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- 2. Official Circular Stamp -->
                        <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/60 space-y-3">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-bold text-slate-900">{{ __('الختم الرسمي الدائري (Official Stamp)') }}</span>
                                <span class="text-[10px] text-slate-400 font-en">SVG, PNG</span>
                            </div>

                            <div class="flex items-center gap-4">
                                <div class="w-20 h-20 rounded-xl bg-white border border-slate-200 p-2 flex items-center justify-center shrink-0 shadow-2xs">
                                    <img src="{{ asset(setting('stamp_path', '/branding/stamp.svg')) }}" alt="Stamp" class="max-h-16 max-w-full object-contain">
                                </div>
                                <div class="flex-1 space-y-1.5">
                                    <input type="file" 
                                           name="stamp_file" 
                                           accept="image/*"
                                           class="w-full text-xs text-slate-500 file:mr-2 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:text-xs file:font-bold file:bg-[#0E4DA4] file:text-white hover:file:bg-[#0a3a7d] cursor-pointer">
                                    <span class="text-[10px] text-slate-400 block">{{ __('يُطبع رسمياً في شهادات الفحص وتقارير الـ PDF.') }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- 3. Certificate Letterhead Background (Image 5 Match) -->
                        <div class="md:col-span-2 p-4 rounded-xl border border-slate-200 bg-slate-50/60 space-y-3">
                            <div class="flex items-center justify-between">
                                <div>
                                    <span class="text-xs font-bold text-slate-900 block">{{ __('ورقة القالب الرسمي لشهادات الفحص (Letterhead Paper Background)') }}</span>
                                    <span class="text-[11px] text-slate-500">{{ __('الصورة الخلفية لشهادات الفحص بنسبة أبعاد A4 (شعار الشركة + كود الاعتماد EGAC + العلامة المائية الأمنية).') }}</span>
                                </div>
                                <span class="text-[10px] bg-blue-50 text-[#0E4DA4] px-2 py-0.5 rounded font-mono font-bold">A4 1414x2000 (Image 5)</span>
                            </div>

                            <div class="flex flex-col sm:flex-row items-center gap-4 pt-1">
                                <div class="w-24 h-32 rounded-lg bg-white border border-slate-300 p-1 flex items-center justify-center shrink-0 shadow-sm overflow-hidden">
                                    <img src="{{ asset(setting('letterhead_bg_path', '/branding/cert_inspect_bg.jpg')) }}" alt="Letterhead BG" class="w-full h-full object-cover rounded">
                                </div>
                                <div class="flex-1 space-y-2">
                                    <input type="file" 
                                           name="letterhead_bg_file" 
                                           accept="image/jpeg,image/png,image/webp"
                                           class="w-full text-xs text-slate-500 file:mr-2 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:text-xs file:font-bold file:bg-[#0E4DA4] file:text-white hover:file:bg-[#0a3a7d] cursor-pointer">
                                    <p class="text-[11px] text-slate-500">
                                        تستخدم تلقائياً كخلفية لورقة الشهادة عند العرض والطباعة وتصدير PDF المعتمد.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- 3b. Training Certificate Background (Landscape A4) -->
                        <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/60 space-y-3 md:col-span-2">
                            <div class="flex items-center justify-between">
                                <div>
                                    <span class="text-xs font-bold text-slate-900 block">{{ __('خلفية شهادات التدريب المعتمدة (Training Certificate Background)') }}</span>
                                    <span class="text-[11px] text-slate-500">{{ __('الصورة الخلفية لشهادات التدريب بنسبة أبعاد A4 أفقي (Landscape).') }}</span>
                                </div>
                                <span class="text-[10px] bg-emerald-50 text-emerald-700 px-2 py-0.5 rounded font-mono font-bold">A4 Landscape</span>
                            </div>

                            <div class="flex flex-col sm:flex-row items-center gap-4 pt-1">
                                <div class="w-36 h-24 rounded-lg bg-white border border-slate-300 p-1 flex items-center justify-center shrink-0 shadow-sm overflow-hidden">
                                    @if(setting('training_bg_path'))
                                        <img src="{{ asset(setting('training_bg_path')) }}" alt="Training Certificate BG" class="w-full h-full object-cover rounded">
                                    @else
                                        <span class="text-[10px] text-slate-400 font-semibold text-center px-2">{{ __('التصميم الافتراضي') }}</span>
                                    @endif
                                </div>
                                <div class="flex-1 space-y-2">
                                    <input type="file"
                                           name="training_bg_file"
                                           accept="image/jpeg,image/png,image/webp"
                                           class="w-full text-xs text-slate-500 file:mr-2 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:text-xs file:font-bold file:bg-[#006837] file:text-white hover:file:bg-[#00502a] cursor-pointer">
                                    <p class="text-[11px] text-slate-500">
                                        {{ __('تُستخدم تلقائياً كخلفية لشهادات التدريب عند المعاينة والطباعة وتصدير PDF.') }}
                                    </p>
                                    @if(setting('training_bg_path'))
                                        <label class="inline-flex items-center gap-1.5 text-[11px] text-red-600 font-semibold cursor-pointer">
                                            <input type="checkbox" name="remove_training_bg" value="1" class="rounded border-slate-300 text-red-600">
                                            <span>{{ __('إزالة الخلفية المخصصة والعودة للافتراضي') }}</span>
                                        </label>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- 4. Engineer Signature -->
                        <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/60 space-y-3">
                            <span class="text-xs font-bold text-slate-900 block">{{ __('توقيع مهندس الفحص الرقمي (Engineer Signature)') }}</span>
                            <div class="flex items-center gap-3">
                                <div class="w-16 h-12 rounded bg-white border border-slate-200 p-1 flex items-center justify-center shrink-0">
                                    <img src="{{ asset(setting('engineer_signature_path', '/branding/eng_signature.svg')) }}" class="max-h-8 max-w-full object-contain">
                                </div>
                                <input type="file" 
                                       name="eng_sign_file" 
                                       accept="image/*"
                                       class="w-full text-xs text-slate-500 file:py-1 file:px-2.5 file:rounded file:border-0 file:text-[11px] file:bg-slate-200 file:text-slate-700 cursor-pointer">
                            </div>
                        </div>

                        <!-- 5. Director Signature -->
                        <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/60 space-y-3">
                            <span class="text-xs font-bold text-slate-900 block">{{ __('توقيع معتمد الشهادة / المدير الفني (Director Signature)') }}</span>
                            <div class="flex items-center gap-3">
                                <div class="w-16 h-12 rounded bg-white border border-slate-200 p-1 flex items-center justify-center shrink-0">
                                    <img src="{{ asset(setting('director_signature_path', '/branding/director_signature.svg')) }}" class="max-h-8 max-w-full object-contain">
                                </div>
                                <input type="file" 
                                       name="dir_sign_file" 
                                       accept="image/*"
                                       class="w-full text-xs text-slate-500 file:py-1 file:px-2.5 file:rounded file:border-0 file:text-[11px] file:bg-slate-200 file:text-slate-700 cursor-pointer">
                            </div>
                        </div>

                        <!-- 5b. Training Instructor Signature & Default Name -->
                        <div class="p-4 rounded-xl border border-emerald-200 bg-emerald-50/40 space-y-3">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-bold text-slate-900">{{ __('توقيع مدرب التدريب الافتراضي (Training Instructor Signature)') }}</span>
                                @if(setting('training_instructor_signature_path'))
                                    <label class="inline-flex items-center gap-1 text-[11px] text-rose-600 font-bold cursor-pointer">
                                        <input type="checkbox" name="remove_training_instructor_sign" value="1" class="rounded border-slate-300 text-rose-600">
                                        <span>{{ __('حذف') }}</span>
                                    </label>
                                @endif
                            </div>
                            <div class="flex items-center gap-3">
                                <div class="w-16 h-12 rounded bg-white border border-slate-200 p-1 flex items-center justify-center shrink-0">
                                    @if(setting('training_instructor_signature_path'))
                                        <img src="{{ asset(setting('training_instructor_signature_path')) }}" class="max-h-8 max-w-full object-contain">
                                    @else
                                        <span class="text-[10px] text-slate-400">{{ __('لا يوجد') }}</span>
                                    @endif
                                </div>
                                <input type="file"
                                       name="training_instructor_sign_file"
                                       accept="image/*"
                                       class="w-full text-xs text-slate-500 file:py-1 file:px-2.5 file:rounded file:border-0 file:text-[11px] file:bg-[#006837] file:text-white cursor-pointer">
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold text-slate-600 mb-1">{{ __('اسم المدرب الافتراضي في شهادات التدريب') }}</label>
                                <input type="text" name="training_instructor_name" value="{{ setting('training_instructor_name', 'Dr. Hany Nabil') }}"
                                       class="w-full px-2.5 py-1.5 rounded-lg border border-slate-300 bg-white text-xs font-en outline-none focus:border-[#0E4DA4]">
                            </div>
                        </div>

                        <!-- 5c. Training Manager Signature & Default Name -->
                        <div class="p-4 rounded-xl border border-emerald-200 bg-emerald-50/40 space-y-3">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-bold text-slate-900">{{ __('توقيع مدير التدريب (Training Manager Signature)') }}</span>
                                @if(setting('training_manager_signature_path'))
                                    <label class="inline-flex items-center gap-1 text-[11px] text-rose-600 font-bold cursor-pointer">
                                        <input type="checkbox" name="remove_training_manager_sign" value="1" class="rounded border-slate-300 text-rose-600">
                                        <span>{{ __('حذف') }}</span>
                                    </label>
                                @endif
                            </div>
                            <div class="flex items-center gap-3">
                                <div class="w-16 h-12 rounded bg-white border border-slate-200 p-1 flex items-center justify-center shrink-0">
                                    @if(setting('training_manager_signature_path'))
                                        <img src="{{ asset(setting('training_manager_signature_path')) }}" class="max-h-8 max-w-full object-contain">
                                    @else
                                        <span class="text-[10px] text-slate-400">{{ __('لا يوجد') }}</span>
                                    @endif
                                </div>
                                <input type="file"
                                       name="training_manager_sign_file"
                                       accept="image/*"
                                       class="w-full text-xs text-slate-500 file:py-1 file:px-2.5 file:rounded file:border-0 file:text-[11px] file:bg-[#006837] file:text-white cursor-pointer">
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold text-slate-600 mb-1">{{ __('اسم مدير التدريب الافتراضي') }}</label>
                                <input type="text" name="training_manager_name" value="{{ setting('training_manager_name', 'Gehan Mahmoud') }}"
                                       class="w-full px-2.5 py-1.5 rounded-lg border border-slate-300 bg-white text-xs font-en outline-none focus:border-[#0E4DA4]">
                            </div>
                        </div>

                        <!-- 5d. Training Certificate Stamp -->
                        <div class="p-4 rounded-xl border border-emerald-200 bg-emerald-50/40 space-y-3">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-bold text-slate-900">{{ __('ختم شهادات التدريب (Training Stamp)') }}</span>
                                @if(setting('training_stamp_path'))
                                    <label class="inline-flex items-center gap-1 text-[11px] text-rose-600 font-bold cursor-pointer">
                                        <input type="checkbox" name="remove_training_stamp" value="1" class="rounded border-slate-300 text-rose-600">
                                        <span>{{ __('حذف') }}</span>
                                    </label>
                                @endif
                            </div>
                            <div class="flex items-center gap-3">
                                <div class="w-16 h-12 rounded bg-white border border-slate-200 p-1 flex items-center justify-center shrink-0">
                                    @if(setting('training_stamp_path'))
                                        <img src="{{ asset(setting('training_stamp_path')) }}" class="max-h-10 max-w-full object-contain">
                                    @else
                                        <img src="{{ asset(setting('stamp_path', '/branding/stamp.svg')) }}" class="max-h-10 max-w-full object-contain opacity-50">
                                    @endif
                                </div>
                                <input type="file"
                                       name="training_stamp_file"
                                       accept="image/*"
                                       class="w-full text-xs text-slate-500 file:py-1 file:px-2.5 file:rounded file:border-0 file:text-[11px] file:bg-[#006837] file:text-white cursor-pointer">
                            </div>
                            <p class="text-[11px] text-slate-500">{{ __('إذا لم يُرفع ختم مخصص للتدريب، يُستخدم الختم العام تلقائياً.') }}</p>
                        </div>

                        <!-- 5e. Training Certificate Bottom Accreditation Text -->
                        @php
                            $hasAccreditationSetting = \App\Models\Setting::where('key', 'training_accreditation_text')->exists();
                            $accreditationSettingVal = $hasAccreditationSetting
                                ? (string) setting('training_accreditation_text', '')
                                : "Safero Services & Consultations is Accredited by\nMinistry of Industry • Egyptian Organization for Standardization & Quality (EOS)\nNational Quality Institute — NQIT 347/686";
                        @endphp
                        <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/60 space-y-2 sm:col-span-2">
                            <label class="text-xs font-bold text-slate-900 block">{{ __('نص الاعتماد أسفل شهادة التدريب (اتركه فارغاً لإخفائه)') }}</label>
                            <textarea name="training_accreditation_text" rows="2"
                                      placeholder="{{ __('اتركه فارغاً إذا لم ترغب في طباعة نص اعتماد أسفل الشهادة') }}"
                                      class="w-full px-3 py-2 rounded-lg border border-slate-300 bg-white text-xs font-en outline-none focus:border-[#0E4DA4]">{{ $accreditationSettingVal }}</textarea>
                        </div>

                        <!-- 6. Favicon Icon (أيقونة المتصفح) -->
                        <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/60 space-y-3">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-bold text-slate-900">{{ __('أيقونة المتصفح (Favicon Icon)') }}</span>
                                <span class="text-[10px] text-slate-400 font-en">PNG, ICO, SVG</span>
                            </div>
                            <div class="flex items-center gap-4">
                                <div class="w-14 h-14 rounded-xl bg-white border border-slate-200 p-2 flex items-center justify-center shrink-0 shadow-2xs">
                                    <img src="{{ asset(setting('favicon_path') ?: setting('logo_path', '/branding/safero_logo.jpg')) }}" alt="Favicon" class="max-h-10 max-w-full object-contain">
                                </div>
                                <div class="flex-1 space-y-1">
                                    <input type="file" 
                                           name="favicon_file" 
                                           accept="image/*,.ico"
                                           class="w-full text-xs text-slate-500 file:mr-2 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:text-xs file:font-bold file:bg-[#0E4DA4] file:text-white hover:file:bg-[#0a3a7d] cursor-pointer">
                                    <span class="text-[10px] text-slate-400 block">{{ __('تظهر في علامات تبويب المتصفح وشريط العناوين.') }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- 7. Mobile App Icon (أيقونة التطبيق للشاشة الرئيسية PWA) -->
                        <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/60 space-y-3">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-bold text-slate-900">{{ __('أيقونة تطبيق الموبايل (PWA App Icon)') }}</span>
                                <span class="text-[10px] text-slate-400 font-en">PNG, 512x512</span>
                            </div>
                            <div class="flex items-center gap-4">
                                <div class="w-14 h-14 rounded-xl bg-white border border-slate-200 p-2 flex items-center justify-center shrink-0 shadow-2xs">
                                    <img src="{{ asset(setting('app_icon_path') ?: setting('favicon_path') ?: setting('logo_path', '/branding/safero_logo.jpg')) }}" alt="App Icon" class="max-h-10 max-w-full object-contain rounded-lg">
                                </div>
                                <div class="flex-1 space-y-1">
                                    <input type="file" 
                                           name="app_icon_file" 
                                           accept="image/png,image/jpeg,image/webp"
                                           class="w-full text-xs text-slate-500 file:mr-2 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:text-xs file:font-bold file:bg-[#0E4DA4] file:text-white hover:file:bg-[#0a3a7d] cursor-pointer">
                                    <span class="text-[10px] text-slate-400 block">{{ __('الأيقونة التي تظهر على شاشة الهاتف عند التثبيت كـ App.') }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- 8. Equipment Inspection Sticker Template (قالب استيكر / كارت فحص المعدة) -->
                        <div class="md:col-span-2 p-4 rounded-xl border-2 border-emerald-200 bg-emerald-50/30 space-y-3">
                            <div class="flex items-center justify-between flex-wrap gap-2">
                                <div class="flex items-center gap-2">
                                    <div class="w-7 h-7 rounded-lg bg-emerald-600 text-white flex items-center justify-center font-bold text-xs shadow-2xs">
                                        🏷️
                                    </div>
                                    <div>
                                        <span class="text-xs font-black text-slate-900 block">{{ __('قالب استيكر / كارت فحص المعدة (Equipment Inspection Sticker Template)') }}</span>
                                        <span class="text-[11px] text-slate-500">{{ __('خلفية كارت واستيكر فحص المعدات الميداني القابل للطباعة ووضع باركود الفحص (QR Code) وبيانات المعدة تلقائياً.') }}</span>
                                    </div>
                                </div>
                                <span class="text-[10px] bg-emerald-100 text-emerald-800 px-2 py-0.5 rounded font-mono font-bold">Sticker Tag</span>
                            </div>

                            <div class="flex flex-col sm:flex-row items-center gap-4 pt-1">
                                <div class="w-24 h-36 rounded-lg bg-white border border-slate-300 p-1 flex items-center justify-center shrink-0 shadow-sm overflow-hidden">
                                    <img src="{{ asset(setting('sticker_template_path', '/branding/sticker_template.png')) }}" alt="Sticker Template" class="w-full h-full object-contain rounded">
                                </div>
                                <div class="flex-1 space-y-3 w-full">
                                    <div>
                                        <label class="block text-[11px] font-bold text-slate-700 mb-1">{{ __('رفع صورة أو قالب خلفية الاستيكر (PNG / JPG / WebP)') }}</label>
                                        <input type="file" 
                                               name="sticker_template_file" 
                                               accept="image/jpeg,image/png,image/webp,application/pdf"
                                               class="w-full text-xs text-slate-500 file:mr-2 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:text-xs file:font-bold file:bg-[#006837] file:text-white hover:file:bg-[#00502a] cursor-pointer">
                                    </div>

                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                        <div>
                                            <label class="block text-[11px] font-bold text-slate-700 mb-1">{{ __('رقم هاتف الدعم والتواصل على الاستيكر') }}</label>
                                            <input type="text" 
                                                   name="sticker_phone" 
                                                   value="{{ setting('sticker_phone', '01508367666') }}"
                                                   placeholder="01508367666"
                                                   class="w-full px-2.5 py-1.5 rounded-lg border border-slate-300 text-xs font-mono focus:border-emerald-600 focus:ring-1 focus:ring-emerald-600 outline-none" dir="ltr">
                                        </div>
                                        <div>
                                            <label class="block text-[11px] font-bold text-slate-700 mb-1">{{ __('الموقع الإلكتروني على الاستيكر') }}</label>
                                            <input type="text" 
                                                   name="sticker_website" 
                                                   value="{{ setting('sticker_website', 'www.safero-eg.com') }}"
                                                   placeholder="www.safero-eg.com"
                                                   class="w-full px-2.5 py-1.5 rounded-lg border border-slate-300 text-xs font-mono focus:border-emerald-600 focus:ring-1 focus:ring-emerald-600 outline-none" dir="ltr">
                                        </div>
                                    </div>

                                    <p class="text-[11px] text-slate-500">
                                        عند اكتمال فحص أي معدة أو إصدار شهادة، يتم توليد الاستيكر فورياً بحجم مناسب للطابعات الحرارية وطابعات الباركود A6 / 80x120mm مع كود التحقق QR.
                                    </p>
                                </div>
                            </div>
                        </div>

                    </div>

                    <!-- ================= PWA Mobile App Card & Install Button ================= -->
                    <div class="mt-6 pt-6 border-t border-slate-200 bg-gradient-to-br from-blue-50/60 to-blue-50/60 p-5 rounded-2xl border border-blue-200/80 space-y-4">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div class="flex items-start gap-3">
                                <div class="w-10 h-10 rounded-xl bg-[#0E4DA4] text-white flex items-center justify-center shrink-0 shadow-sm">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                                </div>
                                <div>
                                    <div class="flex items-center gap-2">
                                        <h3 class="text-sm font-black text-slate-900">{{ __('تطبيق الهاتف الذكي') }} </h3>
                                    </div>
                                    <p class="text-xs text-slate-600 mt-0.5">{{ __('يمكنك تثبيت نظام Safero ERP مباشرة على هاتفك للعمل بشاشة كاملة وسرعة فائقة بدون الحاجة لمتجر التطبيقات.') }}</p>
                                </div>
                            </div>

                            <!-- Install App Action Button -->
                            <button type="button" 
                                    onclick="triggerPwaInstall()" 
                                    id="installPwaActionBtn"
                                    class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-[#0E4DA4] to-[#2563EB] hover:from-[#0b3b7e] hover:to-[#1e40af] text-white font-extrabold text-xs sm:text-sm shadow-md hover:shadow-lg transition flex items-center justify-center gap-2 active:scale-95 shrink-0 cursor-pointer">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                <span> {{ __('وتثبيت التطبيق') }} </span>
                            </button>
                        </div>

                        <!-- Step-by-step Quick Guide -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3 pt-2 text-[11px]">
                            <!-- Android / Chrome -->
                            <div class="p-3 rounded-xl bg-white border border-slate-200/80 shadow-2xs space-y-1">
                                <div class="font-bold text-slate-900 flex items-center gap-1.5">
                                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                                    <span>{{ __('هواتف أندرويد (Google Chrome / Edge)') }}</span>
                                </div>
                                <p class="text-slate-600 leading-relaxed">
                                    اضغط على زر التثبيت الأزرق أعلاه، أو اضغط على قائمة المتصفح (⋮) في أعلى الشاشة ثم اختر <strong>{{ __('"تثبيت التطبيق"') }}</strong> {{ __('أو') }} <strong>{{ __('"إضافة إلى الشاشة الرئيسية"') }}</strong>.
                                </p>
                            </div>

                            <!-- iOS / Apple Safari -->
                            <div class="p-3 rounded-xl bg-white border border-slate-200/80 shadow-2xs space-y-1">
                                <div class="font-bold text-slate-900 flex items-center gap-1.5">
                                    <span class="w-2 h-2 rounded-full bg-blue-500"></span>
                                    <span>{{ __('هواتف آيفون (Apple Safari)') }}</span>
                                </div>
                                <p class="text-slate-600 leading-relaxed">
                                    افتح الموقع في متصفح سفاري، ثم اضغط على زر المشاركة أسفل الشاشة <span class="font-bold text-blue-600">➦</span> {{ __('ثم مرر لأسفل واختر') }} <strong>{{ __('"إضافة إلى الشاشة الرئيسية (Add to Home Screen)"') }}</strong>.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <script>
                    function triggerPwaInstall() {
                        if (window.deferredPwaPrompt) {
                            window.deferredPwaPrompt.prompt();
                            window.deferredPwaPrompt.userChoice.then((choiceResult) => {
                                if (choiceResult.outcome === 'accepted') {
                                    alert('🎉 تم تثبيت تطبيق Safero ERP بنجاح على شاشة هاتفك الرئيسية!');
                                }
                                window.deferredPwaPrompt = null;
                            });
                        } else {
                            // If prompt is not available or iOS
                            alert('📱 لتثبيت التطبيق على هاتفك:\n\n• على هواتف أندرويد: افتح قائمة المتصفح (⋮) ثم اضغط "تثبيت التطبيق" أو "إضافة إلى الشاشة الرئيسية".\n\n• على هواتف آيفون (Safari): اضغط على زر المشاركة (➦) ثم اختر "إضافة إلى الشاشة الرئيسية (Add to Home Screen)".');
                        }
                    }

                    // Auto-listen to PWA prompt availability
                    window.addEventListener('pwa-prompt-ready', () => {
                        const btn = document.getElementById('installPwaActionBtn');
                        if (btn) {
                            btn.classList.add('ring-4', 'ring-blue-300/60');
                        }
                    });
                </script>

                <!-- ================= TAB 4: Certificates & Accreditation Section ================= -->
                <div x-show="activeTab === 'certificates'" 
                     x-transition:enter="transition ease-out duration-150"
                     x-transition:enter-start="opacity-0 translate-y-1"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     class="bg-white rounded-xl border border-slate-200 shadow-xs p-6 space-y-6">
                    
                    <div class="border-b border-slate-100 pb-3">
                        <h2 class="text-base font-extrabold text-slate-900">{{ __('شهادات الفحص والاعتماد الهندسي (Inspection &amp; LOLER Standards)') }}</h2>
                        <p class="text-xs text-slate-500">{{ __('إعدادات جهات الاعتماد الدولية (EGAC)، صلاحية الفحص الدوري، والترقيم التسلسلي التلقائي.') }}</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- Accreditation Body -->
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">{{ __('جهة الاعتماد الرسمية') }}</label>
                            <input type="text" 
                                   name="accreditation_body" 
                                   value="{{ setting('accreditation_body', 'EGAC & ilac-MRA') }}" 
                                   class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs font-en focus:border-[#0E4DA4] outline-none">
                        </div>

                        <!-- Accreditation Number -->
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">{{ __('رقم شهادة اعتماد جهاز التفتيش (CAB Number)') }}</label>
                            <input type="text" 
                                   name="accreditation_number" 
                                   value="{{ setting('accreditation_number', 'CAB # 0326001') }}" 
                                   class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs font-mono focus:border-[#0E4DA4] outline-none">
                        </div>

                        <!-- Certificate Prefix -->
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">{{ __('بادئة الترقيم التسلسلي للشهادات') }}</label>
                            <input type="text" 
                                   name="certificate_prefix" 
                                   value="{{ setting('certificate_prefix', 'SAF') }}" 
                                   class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs font-mono font-bold focus:border-[#0E4DA4] outline-none">
                            <span class="text-[10px] text-slate-400 block mt-0.5">{{ __('مثال: SAF/2026/001') }}</span>
                        </div>

                        <!-- Validity Months -->
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">{{ __('صلاحية الفحص الدوري الافتراضية (بالشهور)') }}</label>
                            <select name="certificate_validity_months" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs focus:border-[#0E4DA4] outline-none bg-white">
                                <option value="6" {{ setting('certificate_validity_months', 12) == 6 ? 'selected' : '' }}>{{ __('6 شهور (فحص نصف سنوي - معدات الرفع للأشخاص)') }}</option>
                                <option value="12" {{ setting('certificate_validity_months', 12) == 12 ? 'selected' : '' }}>{{ __('12 شهر (فحص سنوي قياسي - LOLER 1998)') }}</option>
                                <option value="24" {{ setting('certificate_validity_months', 12) == 24 ? 'selected' : '' }}>{{ __('24 شهر (سنتين)') }}</option>
                            </select>
                        </div>

                        <!-- Default Inspector -->
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">{{ __('مهندس الفحص الافتراضي (Default Inspector)') }}</label>
                            <input type="text" 
                                   name="default_inspector_name" 
                                   value="{{ setting('default_inspector_name', 'Eng. Mohamed Fathy') }}" 
                                   class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs font-en focus:border-[#0E4DA4] outline-none">
                        </div>

                        <!-- Default Authenticator -->
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">{{ __('معتمد الشهادات / المدير الفني (Default Authenticator)') }}</label>
                            <input type="text" 
                                   name="default_authenticator_name" 
                                   value="{{ setting('default_authenticator_name', 'Dr. Hany Taher') }}" 
                                   class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs font-en focus:border-[#0E4DA4] outline-none">
                        </div>
                    </div>
                </div>

                <!-- ================= TAB 5: Training Module Section ================= -->
                <div x-show="activeTab === 'training'" 
                     x-transition:enter="transition ease-out duration-150"
                     x-transition:enter-start="opacity-0 translate-y-1"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     class="bg-white rounded-xl border border-slate-200 shadow-xs p-6 space-y-6">
                    
                    <div class="border-b border-slate-100 pb-3">
                        <h2 class="text-base font-extrabold text-slate-900">{{ __('شهادات التدريب وتأهيل الأفراد (Training &amp; Competency)') }}</h2>
                        <p class="text-xs text-slate-500">{{ __('معايير دورات تدريب مشغلي الأوناش والسلامة المهنية وإصدار شهادات الكفاءة.') }}</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="p-4 rounded-xl border border-emerald-200 bg-emerald-50/50 space-y-2">
                            <span class="text-xs font-bold text-emerald-900 block">{{ __('شهادات التدريب المعتمدة') }}</span>
                            <span class="text-2xl font-black text-emerald-700 font-mono">100%</span>
                            <p class="text-[11px] text-emerald-800">{{ __('شهادات متوافقة مع معايير OSHA و LOLER للأفراد والمشغلين.') }}</p>
                            <a href="{{ route('training-certificates.index') }}" class="text-xs font-bold text-emerald-700 hover:underline block pt-1">{{ __('سجل شهادات التدريب &rarr;') }}</a>
                        </div>

                        <div class="p-4 rounded-xl border border-slate-200 bg-slate-50 space-y-2">
                            <span class="text-xs font-bold text-slate-900 block">{{ __('قاعدة بيانات المتدربين') }}</span>
                            <span class="text-2xl font-black text-slate-700 font-mono">CRM</span>
                            <p class="text-[11px] text-slate-500">{{ __('إدارة السجلات المدنية وأرقام الهويات الوطنية والشركات التابعة.') }}</p>
                            <a href="{{ route('trainees.index') }}" class="text-xs font-bold text-[#0E4DA4] hover:underline block pt-1">{{ __('دليل المتدربين &rarr;') }}</a>
                        </div>

                        <div class="p-4 rounded-xl border border-blue-200 bg-blue-50/50 space-y-2">
                            <span class="text-xs font-bold text-blue-900 block">{{ __('فحص الشهادات بالـ QR') }}</span>
                            <span class="text-2xl font-black text-blue-700 font-mono">Instant</span>
                            <p class="text-[11px] text-blue-800">{{ __('التحقق اللحظي عبر مسح الباركود على بطاقة المتدرب.') }}</p>
                            <a href="{{ route('certificates.verify.lookup') }}" class="text-xs font-bold text-blue-700 hover:underline block pt-1">{{ __('أداة الفحص &rarr;') }}</a>
                        </div>
                    </div>
                </div>

                <!-- ================= TAB 6: SaaS & Extensibility Section ================= -->
                <div x-show="activeTab === 'saas'" 
                     x-transition:enter="transition ease-out duration-150"
                     x-transition:enter-start="opacity-0 translate-y-1"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     class="bg-white rounded-xl border border-slate-200 shadow-xs p-6 space-y-6">
                    
                    <div class="border-b border-slate-100 pb-3">
                        <div class="flex items-center gap-2">
                            <h2 class="text-base font-extrabold text-slate-900">{{ __('بنية منصة SaaS وقابلية التوسع (SaaS &amp; Open-Source ERP)') }}</h2>
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">SaaS Ready</span>
                        </div>
                        <p class="text-xs text-slate-500">{{ __('جاهزية النظام ليعمل كمنصة سحابية متقدمة (Multi-tenant SaaS) أو كنظام مفتوح المصدر قابل لتركيب وتوسعة المديولات.') }}</p>
                    </div>

                    <!-- SaaS Toggles -->
                    <div class="space-y-4">
                        <div class="p-4 rounded-xl border border-slate-200 bg-slate-50 flex items-center justify-between">
                            <div>
                                <span class="font-bold text-xs text-slate-900 block">{{ __('وضع الشركات المتعددة (Multi-Company SaaS Mode)') }}</span>
                                <span class="text-[11px] text-slate-500">{{ __('السماح بتشغيل عدة شركات ومستأجرين منفصلين بقواعد بيانات ومعايير مستقلة.') }}</span>
                            </div>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" name="saas_enabled" value="1" {{ setting('saas_enabled') ? 'checked' : '' }} class="sr-only peer">
                                <div class="w-11 h-6 bg-slate-300 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-[#006837]"></div>
                            </label>
                        </div>

                        <div class="p-4 rounded-xl border border-slate-200 bg-slate-50 flex items-center justify-between">
                            <div>
                                <span class="font-bold text-xs text-slate-900 block">{{ __('التسجيل الذاتي للشركات والمصانع (Self-service Portal)') }}</span>
                                <span class="text-[11px] text-slate-500">{{ __('إتاحة بوابة للعملاء لطلب شهادات الفحص والاطلاع على سجلات معداتهم وفحصها ذاتياً.') }}</span>
                            </div>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" name="saas_allow_registration" value="1" {{ setting('saas_allow_registration') ? 'checked' : '' }} class="sr-only peer">
                                <div class="w-11 h-6 bg-slate-300 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-[#006837]"></div>
                            </label>
                        </div>
                    </div>

                    <!-- Active Modules Registry -->
                    <div class="pt-4 border-t border-slate-100">
                        <span class="text-xs font-bold text-slate-900 block mb-2">{{ __('سجل المديولات المثبتة في النواة (Installed Modules Registry)') }}</span>
                        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3">
                            
                            <div class="p-3 rounded-lg border border-emerald-200 bg-emerald-50/50 flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <img src="{{ asset('branding/IsoOx-icons/quality_control.svg') }}" class="w-5 h-5">
                                    <span class="text-xs font-bold text-slate-800">{{ __('شهادات الفحص') }}</span>
                                </div>
                                <span class="text-[10px] font-bold text-emerald-700 bg-white px-1.5 py-0.5 rounded border border-emerald-200">{{ __('مفعل v2.4') }}</span>
                            </div>

                            <div class="p-3 rounded-lg border border-emerald-200 bg-emerald-50/50 flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <img src="{{ asset('branding/IsoOx-icons/industry_certification.svg') }}" class="w-5 h-5">
                                    <span class="text-xs font-bold text-slate-800">{{ __('شهادات التدريب') }}</span>
                                </div>
                                <span class="text-[10px] font-bold text-emerald-700 bg-white px-1.5 py-0.5 rounded border border-emerald-200">{{ __('مفعل v2.1') }}</span>
                            </div>

                            <div class="p-3 rounded-lg border border-emerald-200 bg-emerald-50/50 flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <img src="{{ asset('branding/IsoOx-icons/contacts.svg') }}" class="w-5 h-5">
                                    <span class="text-xs font-bold text-slate-800">{{ __('سجل المتدربين') }}</span>
                                </div>
                                <span class="text-[10px] font-bold text-emerald-700 bg-white px-1.5 py-0.5 rounded border border-emerald-200">{{ __('مفعل v1.8') }}</span>
                            </div>

                            <div class="p-3 rounded-lg border border-emerald-200 bg-emerald-50/50 flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <img src="{{ asset('branding/IsoOx-icons/crm.svg') }}" class="w-5 h-5">
                                    <span class="text-xs font-bold text-slate-800">{{ __('دليل العملاء CRM') }}</span>
                                </div>
                                <span class="text-[10px] font-bold text-emerald-700 bg-white px-1.5 py-0.5 rounded border border-emerald-200">{{ __('مفعل v1.5') }}</span>
                            </div>

                            <div class="p-3 rounded-lg border border-emerald-200 bg-emerald-50/50 flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <img src="{{ asset('branding/IsoOx-icons/approvals.svg') }}" class="w-5 h-5">
                                    <span class="text-xs font-bold text-slate-800">{{ __('بوابة التحقق الذكي QR') }}</span>
                                </div>
                                <span class="text-[10px] font-bold text-emerald-700 bg-white px-1.5 py-0.5 rounded border border-emerald-200">{{ __('مفعل v2.0') }}</span>
                            </div>

                            <div class="p-3 rounded-lg border border-slate-200 bg-slate-50 flex items-center justify-between opacity-80">
                                <div class="flex items-center gap-2">
                                    <img src="{{ asset('branding/IsoOx-icons/industry_environmental_agency.svg') }}" class="w-5 h-5">
                                    <span class="text-xs font-bold text-slate-700">{{ __('الدراسات البيئية') }}</span>
                                </div>
                                <span class="text-[10px] font-bold text-slate-500 bg-white px-1.5 py-0.5 rounded border border-slate-200">{{ __('قيد التطوير') }}</span>
                            </div>

                        </div>
                    </div>

                </div>

                <!-- ================= TAB 7: Technical -> Menu Items (Image 1 Red Box Exact Feature) ================= -->
                <div x-show="activeTab === 'technical'" 
                     x-transition:enter="transition ease-out duration-150"
                     x-transition:enter-start="opacity-0 translate-y-1"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     class="bg-white rounded-xl border border-slate-200 shadow-xs p-6 space-y-6">
                    
                    <div class="border-b border-slate-100 pb-3 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div>
                            <div class="flex items-center gap-2">
                                <h2 class="text-base font-extrabold text-slate-900">{{ __('عناصر القوائم (Menu Items)') }}</h2>
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-red-100 text-red-700 border border-red-200 font-mono">Image 1 Highlight</span>
                            </div>
                            <p class="text-xs text-slate-500">{{ __('إدارة شجرة القوائم والمديولات، الترتيب التسلسلي، ومسارات التنقل في Safero ERP.') }}</p>
                        </div>

                        <div class="flex items-center gap-2">
                            <span class="text-xs font-mono font-bold text-slate-500">{{ count($menuItems ?? []) }} Menu Items</span>
                        </div>
                    </div>

                    <!-- Menu Items Table (IsoOx 17 Technical List View) -->
                    <div class="overflow-x-auto border border-slate-200 rounded-lg">
                        <table class="w-full text-right text-xs">
                            <thead class="bg-slate-50 border-b border-slate-200 text-slate-600 font-bold text-[11px]">
                                <tr>
                                    <th class="py-2.5 px-3">#</th>
                                    <th class="py-2.5 px-3">{{ __('اسم القائمة') }}</th>
                                    <th class="py-2.5 px-3">Menu Name (EN)</th>
                                    <th class="py-2.5 px-3">{{ __('الموديل الأب (Parent)') }}</th>
                                    <th class="py-2.5 px-3">{{ __('المسار (Route)') }}</th>
                                    <th class="py-2.5 px-3 text-center">{{ __('الأيقونة') }}</th>
                                    <th class="py-2.5 px-3 text-center">{{ __('الترتيب') }}</th>
                                    <th class="py-2.5 px-3 text-center">{{ __('الحالة') }}</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @forelse($menuItems ?? [] as $m)
                                    <tr class="hover:bg-slate-50/80 transition">
                                        <td class="py-2 px-3 font-mono text-slate-400 font-bold">{{ $m['id'] }}</td>
                                        <td class="py-2 px-3 font-bold text-slate-800">
                                            <a href="{{ $m['url'] }}" class="hover:text-[#0E4DA4] hover:underline flex items-center gap-2">
                                                <span>{{ $m['name_ar'] }}</span>
                                            </a>
                                        </td>
                                        <td class="py-2 px-3 font-en text-slate-600">{{ $m['name_en'] }}</td>
                                        <td class="py-2 px-3">
                                            <span class="px-2 py-0.5 rounded text-[10px] bg-slate-100 text-slate-700 font-medium">
                                                {{ $m['parent'] }}
                                            </span>
                                        </td>
                                        <td class="py-2 px-3 font-mono text-[11px] text-slate-500" dir="ltr">
                                            {{ $m['route'] }}
                                        </td>
                                        <td class="py-2 px-3 text-center">
                                            <div class="w-6 h-6 rounded bg-slate-100 p-1 mx-auto flex items-center justify-center">
                                                <img src="{{ asset($m['icon']) }}" class="w-4 h-4 object-contain">
                                            </div>
                                        </td>
                                        <td class="py-2 px-3 text-center font-mono text-slate-600 font-bold">
                                            {{ $m['sequence'] }}
                                        </td>
                                        <td class="py-2 px-3 text-center">
                                            <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                مفعل (Active)
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="py-6 text-center text-slate-400">{{ __('لا توجد عناصر قوائم معرفة') }}</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Google Sheets & Task Sync Integration Box -->
                    <div class="bg-white rounded-xl border border-slate-200 shadow-xs p-6 space-y-4">
                        <div class="border-b border-slate-100 pb-3 flex items-center justify-between">
                            <div class="flex items-center gap-2.5">
                                <div class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-700 flex items-center justify-center border border-emerald-200">
                                    <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                </div>
                                <div>
                                    <h3 class="text-sm font-extrabold text-slate-900">{{ __('ربط وتزامن Google Sheets (Google Sheets Sync)') }}</h3>
                                    <p class="text-xs text-slate-500">{{ __('تحديث أوامر الشغل وجداول الفحص اليومية تلقائياً في جداول بيانات جوجل.') }}</p>
                                </div>
                            </div>
                            <a href="{{ route('tasks.index') }}" class="text-xs font-bold text-[#0E4DA4] hover:underline flex items-center gap-1">
                                <span>{{ __('شاشة المهام') }}</span>
                                <span>&rarr;</span>
                            </a>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="google_sheets_webhook_url" class="block text-xs font-bold text-slate-700 mb-1">
                                    رابط Google Apps Script Webhook URL
                                </label>
                                <input type="url" 
                                       name="google_sheets_webhook_url" 
                                       id="google_sheets_webhook_url" 
                                       value="{{ setting('google_sheets_webhook_url') }}" 
                                       dir="ltr"
                                       placeholder="https://script.google.com/macros/s/.../exec" 
                                       class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs font-mono focus:border-[#0E4DA4] outline-hidden text-left bg-white">
                                <span class="text-[10px] text-slate-400 mt-1 block">{{ __('رابط Webhook لتحديث الصفوف في Google Sheet فورياً وبشكل مجدول يومياً.') }}</span>
                            </div>

                            <div>
                                <label for="google_sheet_id" class="block text-xs font-bold text-slate-700 mb-1">
                                    معرف ملف الشيت (Google Spreadsheet ID)
                                </label>
                                <input type="text" 
                                       name="google_sheet_id" 
                                       id="google_sheet_id" 
                                       value="{{ setting('google_sheet_id') }}" 
                                       dir="ltr"
                                       placeholder="1BxiMVs0XRA5nFMdKvBdBZjgmUUqptlbs74OgvE2upms" 
                                       class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs font-mono focus:border-[#0E4DA4] outline-hidden text-left bg-white">
                                <span class="text-[10px] text-slate-400 mt-1 block">{{ __('معرف جدول البيانات المستخرج من الرابط العام.') }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Technical Meta Card -->
                    <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/70 text-xs text-slate-600 space-y-1 font-mono">
                        <div class="flex items-center justify-between">
                            <span>Framework: Laravel {{ app()->version() }} | PHP {{ phpversion() }}</span>
                            <span class="text-emerald-700 font-bold">Database: MySQL (Connected)</span>
                        </div>
                        <div>IsoOx Engine: IsoOx v .1 Web Components Emulation</div>
                    </div>
                </div>

                <!-- ================= TAB 8: Google Sheets Dedicated Integration Hub ================= -->
                <div x-show="activeTab === 'google_sheets'" 
                     x-transition:enter="transition ease-out duration-150"
                     x-transition:enter-start="opacity-0 translate-y-1"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     class="space-y-6">

                    <!-- Top Overview Banner -->
                    <div class="bg-gradient-to-l from-emerald-700 to-[#006837] text-white rounded-xl p-6 shadow-md flex flex-col md:flex-row md:items-center justify-between gap-4">
                        <div class="space-y-1">
                            <div class="flex items-center gap-2">
                                <span class="px-2 py-0.5 rounded bg-white/20 text-white font-mono text-[10px] font-bold uppercase tracking-wider">Cloud Integration</span>
                                <span class="text-xs text-emerald-100">Live 2-Way Task Sync</span>
                            </div>
                            <h2 class="text-xl font-black">{{ __('ربط ومزامنة جداول بيانات Google Sheets') }}</h2>
                            <p class="text-xs text-emerald-100 leading-relaxed max-w-2xl">
                                ربط مباشر بين أوامر شغل الفحص الميداني وشيتات جوجل. يتم تحديث أوامر الشغل والشيك ليست تلقائياً وفورياً عند الحفظ، بالإضافة إلى تشغيل مزامنة مجمعة مجدولة يومياً كل صباح.
                            </p>
                        </div>

                        <div class="flex items-center gap-2 flex-wrap md:flex-nowrap">
                            <a href="https://script.google.com/home" 
                               target="_blank" 
                               rel="noopener noreferrer" 
                               class="px-4 py-2 rounded-lg bg-emerald-500 hover:bg-emerald-400 text-white font-black text-xs shadow-md transition flex items-center gap-1.5 whitespace-nowrap border border-emerald-400 active:scale-95">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                <span>{{ __('صفحة استخراج لينك الربط (Apps Script) &rarr;') }}</span>
                            </a>
                            <a href="https://sheets.new" 
                               target="_blank" 
                               rel="noopener noreferrer" 
                               class="px-3.5 py-2 rounded-lg bg-white/20 hover:bg-white/30 text-white border border-white/30 font-bold text-xs transition flex items-center gap-1.5 whitespace-nowrap">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                <span>{{ __('إنشاء شيت جديد') }}</span>
                            </a>
                            @if(setting('google_sheet_id'))
                                <a href="https://docs.google.com/spreadsheets/d/{{ setting('google_sheet_id') }}/edit" 
                                   target="_blank" 
                                   rel="noopener noreferrer" 
                                   class="px-3.5 py-2 rounded-lg bg-white text-emerald-900 font-bold text-xs shadow-xs hover:bg-emerald-50 transition flex items-center gap-1.5 whitespace-nowrap">
                                    <svg class="w-4 h-4 text-emerald-700" fill="currentColor" viewBox="0 0 24 24"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-7 14H7v-2h5v2zm5-4H7v-2h10v2zm0-4H7V7h10v2z"/></svg>
                                    <span>{{ __('فتح الشيت الحالي') }}</span>
                                </a>
                            @endif
                            <a href="{{ route('tasks.index') }}" 
                               class="px-3.5 py-2 rounded-lg bg-white/10 hover:bg-white/20 text-white border border-white/20 font-bold text-xs transition flex items-center gap-1 whitespace-nowrap">
                                <span>{{ __('أوامر الشغل') }}</span>
                            </a>
                        </div>
                    </div>

                    <!-- Connection Credentials Box -->
                    <div class="bg-white rounded-xl border border-slate-200 shadow-xs p-6 space-y-5">
                        <div class="border-b border-slate-100 pb-3 flex items-center justify-between">
                            <div>
                                <h3 class="text-base font-extrabold text-slate-900">{{ __('بيانات الاتصال بـ Google Apps Script') }}</h3>
                                <p class="text-xs text-slate-500">{{ __('أدخل رابط الـ Webhook الصادر من نشر السكربت ورمز الـ Spreadsheet ID.') }}</p>
                            </div>
                            <span class="text-xs font-mono font-bold text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-full border border-emerald-200">
                                {{ setting('google_sheets_webhook_url') ? 'حالة الربط: متصل ومفعل' : 'حالة الربط: في انتظار الإعداد' }}
                            </span>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <div class="flex items-center justify-between mb-1.5 flex-wrap gap-1">
                                    <label for="tab_webhook_url" class="block text-xs font-bold text-slate-800">
                                        رابط الويب هوك (Google Apps Script Webhook URL) *
                                    </label>
                                    <a href="https://script.google.com/home" 
                                       target="_blank" 
                                       rel="noopener noreferrer" 
                                       class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md bg-emerald-100 hover:bg-emerald-200 text-emerald-900 font-bold text-[11px] transition shadow-2xs border border-emerald-300">
                                        <svg class="w-3.5 h-3.5 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                        <span>{{ __('صفحة استخراج لينك الربط (اضغط هنا)') }}</span>
                                    </a>
                                </div>
                                <input type="url" 
                                       name="google_sheets_webhook_url" 
                                       id="tab_webhook_url" 
                                       value="{{ setting('google_sheets_webhook_url') }}" 
                                       dir="ltr"
                                       placeholder="https://script.google.com/macros/s/AKfycb.../exec" 
                                       class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-xs font-mono focus:border-emerald-600 focus:ring-1 focus:ring-emerald-600 outline-none text-left bg-slate-50/50">
                                <span class="text-[11px] text-slate-400 mt-1.5 block">
                                    الرابط الصادر من Google Apps Script بعد اختيار Deploy &rarr; Web app (Anyone).
                                </span>
                            </div>

                            <div>
                                <div class="flex items-center justify-between mb-1.5 flex-wrap gap-1">
                                    <label for="tab_sheet_id" class="block text-xs font-bold text-slate-800">
                                        معرف جدول البيانات (Google Spreadsheet ID)
                                    </label>
                                    <a href="https://sheets.new" 
                                       target="_blank" 
                                       rel="noopener noreferrer" 
                                       class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md bg-blue-100 hover:bg-blue-200 text-blue-900 font-bold text-[11px] transition shadow-2xs border border-blue-300">
                                        <svg class="w-3.5 h-3.5 text-blue-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                        <span>{{ __('إنشاء شيت جديد (sheets.new)') }}</span>
                                    </a>
                                </div>
                                <input type="text" 
                                       name="google_sheet_id" 
                                       id="tab_sheet_id" 
                                       value="{{ setting('google_sheet_id') }}" 
                                       dir="ltr"
                                       placeholder="1BxiMVs0XRA5nFMdKvBdBZjgmUUqptlbs74OgvE2upms" 
                                       class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-xs font-mono focus:border-emerald-600 focus:ring-1 focus:ring-emerald-600 outline-none text-left bg-slate-50/50">
                                <span class="text-[11px] text-slate-400 mt-1.5 block">
                                    الرمز المقتطع من رابط ملف الشيت بين /d/ و /edit في المتصفح.
                                </span>
                            </div>
                        </div>

                        <div class="pt-4 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3">
                            <div class="flex items-center gap-2">
                                <button type="submit" 
                                        class="px-5 py-2.5 rounded-lg bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-xs sm:text-sm shadow-xs transition flex items-center gap-2 active:scale-95">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                    <span>{{ __('حفظ بيانات الربط (Save Integration)') }}</span>
                                </button>
                            </div>

                            <div class="flex items-center gap-2">
                                <span class="text-xs text-slate-500">{{ __('مزامنة تلقائية يومية:') }}</span>
                                <span class="font-bold text-xs text-slate-800 font-mono bg-slate-100 px-2 py-0.5 rounded">06:00 AM Daily</span>
                            </div>
                        </div>
                    </div>

                    <!-- Step-by-Step Instructions & Apps Script Code Box -->
                    <div class="bg-white rounded-xl border border-slate-200 shadow-xs p-6 space-y-4" x-data="{ copied: false }">
                        <div class="border-b border-slate-100 pb-3 flex items-center justify-between flex-wrap gap-2">
                            <div>
                                <h3 class="text-sm font-extrabold text-slate-900">{{ __('كود Google Apps Script الجاهز لملف الشيت') }}</h3>
                                <p class="text-xs text-slate-500">{{ __('انسخ هذا الكود بالكامل وضعه في Google Sheets &rarr; Extensions &rarr; Apps Script ثم اضغط Deploy كـ Web app.') }}</p>
                            </div>
                            <div class="flex items-center gap-2">
                                <a href="https://script.google.com/home" 
                                   target="_blank" 
                                   rel="noopener noreferrer" 
                                   class="px-3 py-1.5 rounded-md bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs transition flex items-center gap-1 shadow-xs">
                                    <span>{{ __('فتح Google Apps Script') }}</span>
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                </a>
                                <button type="button" 
                                        @click="
                                            navigator.clipboard.writeText(document.getElementById('scriptCodeBlock').innerText);
                                            copied = true;
                                            setTimeout(() => copied = false, 2500);
                                        "
                                        class="px-3.5 py-1.5 rounded-md bg-slate-800 hover:bg-slate-700 text-white font-bold text-xs transition flex items-center gap-1.5 shadow-xs">
                                    <svg class="w-3.5 h-3.5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                                    <span x-text="copied ? 'تم نسخ الكود!' : 'نسخ الكود بالكامل (Copy)'"></span>
                                </button>
                            </div>
                        </div>

                        <div class="relative bg-slate-900 text-slate-100 rounded-lg p-4 font-mono text-xs overflow-x-auto text-left" dir="ltr">
                            <pre><code id="scriptCodeBlock">function doPost(e) {
  var sheet = SpreadsheetApp.getActiveSpreadsheet().getActiveSheet();
  var data = JSON.parse(e.postData.contents);
  
  if (sheet.getLastRow() === 0) {
    sheet.appendRow([
      "Task Number", "Customer", "Equipment", "Inspector", 
      "Scheduled Date", "Status", "Score", "Certificate", "Synced At"
    ]);
  }
  
  sheet.appendRow([
    data.task_id, data.customer_name, data.equipment_type, data.inspector, 
    data.scheduled_date, data.status, data.checklist_score, data.certificate_number, new Date()
  ]);
  
  return ContentService.createTextOutput(JSON.stringify({result: "success"}))
    .setMimeType(ContentService.MimeType.JSON);
}</code></pre>
                        </div>
                    </div>

                </div>

            </form>

            <!-- ================= TAB 9: FULL BACKUP & RESTORE (Outside Global Form) ================= -->
            <div x-show="activeTab === 'backup'" x-cloak class="space-y-5">
                
                <!-- 1. Create Backup Card -->
                <div class="bg-white rounded-xl border border-slate-200 shadow-xs p-5 sm:p-6 space-y-4">
                    <div class="border-b border-slate-100 pb-3 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <div>
                            <h2 class="text-sm sm:text-base font-extrabold text-slate-900">{{ __('النسخ الاحتياطي الكامل (Full System Backup)') }}</h2>
                            <p class="text-[11px] sm:text-xs text-slate-500">{{ __('إنشاء حزمة ZIP تحتوي على قاعدة البيانات بالكامل + صور المعدات + الشعار والأختام والتوقيعات.') }}</p>
                        </div>
                        <span class="text-[10px] sm:text-xs font-mono font-bold text-slate-400">IsoOx / Backup</span>
                    </div>

                    <div class="flex items-center gap-3 flex-wrap">
                        <form method="POST" action="{{ route('settings.backups.create') }}">
                            @csrf
                            <input type="hidden" name="scope" value="full">
                            <button type="submit" class="px-4 py-2.5 rounded-lg bg-[#0E4DA4] hover:bg-[#0a3a7d] text-white font-bold text-xs shadow-xs transition flex items-center gap-2 cursor-pointer active:scale-95">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                <span>{{ __('إنشاء نسخة احتياطية كاملة الآن (DB + Files)') }}</span>
                            </button>
                        </form>

                        <form method="POST" action="{{ route('settings.backups.create') }}">
                            @csrf
                            <input type="hidden" name="scope" value="db_only">
                            <button type="submit" class="px-4 py-2.5 rounded-lg border border-slate-200 bg-slate-50 hover:bg-slate-100 text-slate-800 font-bold text-xs transition flex items-center gap-2 cursor-pointer">
                                <svg class="w-4 h-4 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4"/></svg>
                                <span>{{ __('نسخة قاعدة البيانات فقط (DB Only)') }}</span>
                            </button>
                        </form>
                    </div>
                </div>

                <!-- 2. Upload & Restore Card -->
                <div class="bg-white rounded-xl border border-amber-200 shadow-xs p-5 sm:p-6 space-y-4">
                    <div class="border-b border-amber-100 pb-3">
                        <h3 class="text-sm font-extrabold text-slate-900">{{ __('استرداد كامل من ملف خارجي (Restore from ZIP)') }}</h3>
                        <p class="text-[11px] text-amber-700 mt-0.5">{{ __('تنبيه: سيقوم النظام تلقائياً بأخذ نسخة أمان احتياطية قبل الاستبدال، ثم استعادة قاعدة البيانات والملفات من الملف المرفوع.') }}</p>
                    </div>

                    <form method="POST" action="{{ route('settings.backups.restore') }}" enctype="multipart/form-data"
                          onsubmit="return confirm('{{ __('هل أنت متأكد تماماً من استبدال النظام الحالي بالنسخة الاحتياطية المرفوعة؟ (سيتم أخذ نسخة أمان تلقائية قبل التنفيذ)') }}');"
                          class="flex flex-col sm:flex-row items-start sm:items-center gap-3">
                        @csrf
                        <input type="file" name="backup_file" accept=".zip,application/zip" required
                               class="flex-1 w-full text-xs text-slate-600 file:me-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-amber-50 file:text-amber-800 hover:file:bg-amber-100 border border-slate-200 rounded-lg p-1.5 cursor-pointer">
                        <button type="submit" class="px-4 py-2.5 rounded-lg bg-amber-600 hover:bg-amber-700 text-white font-bold text-xs shadow-xs transition shrink-0 cursor-pointer">
                            {{ __('رفع واسترداد كامل الآن') }}
                        </button>
                    </form>
                </div>

                <!-- 3. Stored Backups Table -->
                <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
                    <div class="p-4 border-b border-slate-100 flex items-center justify-between">
                        <h3 class="font-bold text-sm text-slate-900">{{ __('النسخ الاحتياطية المحفوظة على السيرفر') }}</h3>
                        <span class="text-xs font-mono text-slate-400">{{ isset($backups) ? $backups->count() : 0 }} {{ __('نسخة') }}</span>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-right text-xs">
                            <thead class="bg-slate-50 text-slate-500 border-b border-slate-200">
                                <tr>
                                    <th class="py-2.5 px-4">{{ __('اسم الملف') }}</th>
                                    <th class="py-2.5 px-4">{{ __('النوع') }}</th>
                                    <th class="py-2.5 px-4">{{ __('الحجم') }}</th>
                                    <th class="py-2.5 px-4">{{ __('التاريخ') }}</th>
                                    <th class="py-2.5 px-4 text-center">{{ __('الإجراءات') }}</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @forelse(($backups ?? collect()) as $bk)
                                    <tr class="hover:bg-slate-50">
                                        <td class="py-2.5 px-4 font-mono font-bold text-slate-800">{{ $bk['filename'] }}</td>
                                        <td class="py-2.5 px-4">
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $bk['scope'] === 'full' ? 'bg-blue-50 text-[#0E4DA4]' : 'bg-slate-100 text-slate-700' }}">
                                                {{ $bk['scope'] === 'full' ? __('كاملة (DB + Files)') : __('قاعدة البيانات فقط') }}
                                            </span>
                                        </td>
                                        <td class="py-2.5 px-4 font-mono text-slate-600">{{ $bk['size_human'] }}</td>
                                        <td class="py-2.5 px-4 font-mono text-slate-500">{{ $bk['created_at'] }}</td>
                                        <td class="py-2.5 px-4">
                                            <div class="flex items-center justify-center gap-1.5">
                                                <a href="{{ route('settings.backups.download', $bk['filename']) }}" class="px-2.5 py-1 rounded bg-slate-100 hover:bg-slate-200 text-slate-800 font-bold text-[11px]">
                                                    {{ __('تحميل') }}
                                                </a>
                                                <form method="POST" action="{{ route('settings.backups.restore') }}" onsubmit="return confirm('{{ __('تأكيد استرداد النظام من هذه النسخة؟') }}');">
                                                    @csrf
                                                    <input type="hidden" name="existing_filename" value="{{ $bk['filename'] }}">
                                                    <button type="submit" class="px-2.5 py-1 rounded bg-amber-50 hover:bg-amber-100 text-amber-800 font-bold text-[11px] cursor-pointer">
                                                        {{ __('استرداد') }}
                                                    </button>
                                                </form>
                                                <form method="POST" action="{{ route('settings.backups.destroy', $bk['filename']) }}" onsubmit="return confirm('{{ __('حذف ملف النسخة الاحتياطية نهائياً؟') }}');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="px-2.5 py-1 rounded bg-red-50 hover:bg-red-100 text-red-700 font-bold text-[11px] cursor-pointer">
                                                        {{ __('حذف') }}
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="py-8 text-center text-slate-400">{{ __('لا توجد نسخ احتياطية محفوظة حتى الآن.') }}</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Test Sync and Sync All Actions Bar (Outside Global Form to prevent conflicts) -->
            <div x-show="activeTab === 'google_sheets'" class="bg-slate-50 rounded-xl border border-slate-200/90 p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <span class="text-xs font-extrabold text-slate-800 block">{{ __('إجراءات المزامنة الفورية والاختبار:') }}</span>
                    <span class="text-[11px] text-slate-500">{{ __('يمكنك اختبار الاتصال الآن أو دفع كافة أوامر الشغل الحالية لشيت جوجل.') }}</span>
                </div>

                <div class="flex items-center gap-2 flex-wrap">
                    <form method="POST" action="{{ route('settings.test_google_sheets') }}" class="inline">
                        @csrf
                        <button type="submit" 
                                class="px-4 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs transition shadow-xs flex items-center gap-1.5 active:scale-95">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                            <span>{{ __('اختبار الاتصال والمزامنة الآن') }}</span>
                        </button>
                    </form>

                    <form method="POST" action="{{ route('tasks.sync_all') }}" class="inline">
                        @csrf
                        <button type="submit" 
                                class="px-4 py-2 rounded-lg bg-[#0E4DA4] hover:bg-[#0a3a7d] text-white font-bold text-xs transition shadow-xs flex items-center gap-1.5 active:scale-95">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                            <span>{{ __('مزامنة كافة أوامر الشغل الحالية') }}</span>
                        </button>
                    </form>
                </div>
            </div>

        </div>

    </div>

</div>

<!-- Hidden Form to submit User Invitation (Matches Image 1) -->
<form id="inviteUserForm" method="POST" action="{{ route('settings.invite_user') }}" class="hidden">
    @csrf
    <input type="hidden" name="email" id="inviteFormEmail">
</form>

<script>
    function submitInviteUser() {
        const emailInput = document.getElementById('inviteEmailInput');
        if (!emailInput || !emailInput.value) {
            alert('يرجى إدخال البريد الإلكتروني للمستخدم المراد دعوته.');
            return;
        }
        document.getElementById('inviteFormEmail').value = emailInput.value;
        document.getElementById('inviteUserForm').submit();
    }
</script>
@endsection
