<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'بوابة العميل - Safero')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800;900&family=JetBrains+Mono:wght@400;500;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body { font-family: 'Cairo', sans-serif; }
        .font-mono, .font-en { font-family: 'JetBrains Mono', monospace; }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen flex flex-col antialiased">

    <!-- Top Navigation Bar for Customer Portal -->
    <header class="bg-white border-b border-slate-200 sticky top-0 z-40 shadow-2xs">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 gap-4">
                
                <!-- Logo & Portal Badge -->
                <div class="flex items-center gap-3">
                    <a href="{{ route('portal.dashboard') }}" class="flex items-center gap-2">
                        <img src="{{ asset(setting('logo_path', '/branding/safero_logo.jpg')) }}" 
                             alt="{{ setting('company_name_en', 'Safero') }}" 
                             class="h-9 w-auto object-contain">
                    </a>
                    <div class="hidden sm:block border-s border-slate-200 ps-3">
                        <span class="text-xs font-black text-[#0E4DA4] block leading-tight">{{ __('بوابة خدمة العملاء') }}</span>
                        <span class="text-[10px] text-slate-400 font-en block">Customer Self-Service Portal</span>
                    </div>
                </div>

                <!-- Navigation Links -->
                <nav class="hidden md:flex items-center gap-1 text-xs font-bold">
                    <a href="{{ route('portal.dashboard') }}" 
                       class="px-3 py-2 rounded-lg transition {{ request()->routeIs('portal.dashboard') ? 'bg-[#0E4DA4] text-white shadow-xs' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
                        {{ __('لوحة المؤشرات') }}
                    </a>
                    <a href="{{ route('portal.certificates') }}" 
                       class="px-3 py-2 rounded-lg transition {{ request()->routeIs('portal.certificates*') ? 'bg-[#0E4DA4] text-white shadow-xs' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
                        {{ __('شهادات الفحص الهندسي') }}
                    </a>
                    <a href="{{ route('portal.training_certificates') }}" 
                       class="px-3 py-2 rounded-lg transition {{ request()->routeIs('portal.training_certificates') ? 'bg-[#0E4DA4] text-white shadow-xs' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
                        {{ __('شهادات التدريب') }}
                    </a>
                    <a href="{{ route('portal.invoices') }}" 
                       class="px-3 py-2 rounded-lg transition {{ request()->routeIs('portal.invoices') ? 'bg-[#0E4DA4] text-white shadow-xs' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
                        {{ __('سجل الفواتير') }}
                    </a>
                </nav>

                <!-- User Profile & Logout -->
                <div class="flex items-center gap-3">
                    <div class="text-end hidden sm:block">
                        <span class="block text-xs font-bold text-slate-900">{{ auth()->user()->customer?->name ?? auth()->user()->name }}</span>
                        <span class="block text-[10px] text-slate-400 font-en">{{ auth()->user()->email }}</span>
                    </div>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" 
                                class="p-2 rounded-lg text-slate-400 hover:text-red-600 hover:bg-red-50 transition" 
                                title="{{ __('تسجيل الخروج') }}">
                            <svg class="w-5 h-5 rtl:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Mobile Quick Tabs -->
        <div class="md:hidden flex items-center justify-around border-t border-slate-100 py-1.5 px-2 bg-slate-50 text-[11px] font-bold">
            <a href="{{ route('portal.dashboard') }}" class="{{ request()->routeIs('portal.dashboard') ? 'text-[#0E4DA4]' : 'text-slate-600' }} py-1 px-2">
                {{ __('الرئيسية') }}
            </a>
            <a href="{{ route('portal.certificates') }}" class="{{ request()->routeIs('portal.certificates*') ? 'text-[#0E4DA4]' : 'text-slate-600' }} py-1 px-2">
                {{ __('شهادات الفحص') }}
            </a>
            <a href="{{ route('portal.training_certificates') }}" class="{{ request()->routeIs('portal.training_certificates') ? 'text-[#0E4DA4]' : 'text-slate-600' }} py-1 px-2">
                {{ __('التدريب') }}
            </a>
            <a href="{{ route('portal.invoices') }}" class="{{ request()->routeIs('portal.invoices') ? 'text-[#0E4DA4]' : 'text-slate-600' }} py-1 px-2">
                {{ __('الفواتير') }}
            </a>
        </div>
    </header>

    <!-- Main Content Container -->
    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-6">
        @if(session('success'))
            <div class="mb-5 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold flex items-center gap-2 shadow-2xs">
                <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-slate-200 py-4 text-center text-xs text-slate-400">
        <p>{{ setting('company_name_ar', 'شركة سافيرو للخدمات والاستشارات الهندسية والتفتيش') }} &bull; {{ __('بوابة التحقق ومتابعة الشهادات المعتمدة') }}</p>
    </footer>

</body>
</html>
