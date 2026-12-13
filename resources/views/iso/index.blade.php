@extends('layouts.app')

@section('title', __('نظام إدارة الأيزو (ISO IMS)'))

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-5 pb-10">

    @include('iso.partials.nav')

    <!-- KPI Cards -->
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
        <a href="{{ route('iso.standards') }}" class="bg-white rounded-xl border border-slate-200 p-3.5 shadow-2xs hover:border-[#0E4DA4] transition">
            <span class="text-[11px] font-bold text-slate-500 block">{{ __('المواصفات المفعلة') }}</span>
            <span class="text-2xl font-black text-[#0E4DA4] font-en mt-1 block">{{ $stats['standards_active'] }}</span>
        </a>
        <a href="{{ route('iso.procedures') }}" class="bg-white rounded-xl border border-slate-200 p-3.5 shadow-2xs hover:border-[#0E4DA4] transition">
            <span class="text-[11px] font-bold text-slate-500 block">{{ __('الإجراءات والسياسات') }}</span>
            <span class="text-2xl font-black text-slate-900 font-en mt-1 block">{{ $stats['procedures_count'] + $stats['policies_count'] }}</span>
        </a>
        <a href="{{ route('iso.forms') }}" class="bg-white rounded-xl border border-slate-200 p-3.5 shadow-2xs hover:border-[#0E4DA4] transition">
            <span class="text-[11px] font-bold text-slate-500 block">{{ __('النماذج والسجلات') }}</span>
            <span class="text-2xl font-black text-[#006837] font-en mt-1 block">{{ $stats['submissions_count'] }} <span class="text-xs text-slate-400">/ {{ $stats['templates_count'] }}</span></span>
        </a>
        <a href="{{ route('iso.audits') }}" class="bg-white rounded-xl border border-slate-200 p-3.5 shadow-2xs hover:border-[#0E4DA4] transition">
            <span class="text-[11px] font-bold text-slate-500 block">{{ __('حالات CAPA المفتوحة') }}</span>
            <span class="text-2xl font-black {{ $stats['open_capas'] > 0 ? 'text-amber-600' : 'text-[#006837]' }} font-en mt-1 block">{{ $stats['open_capas'] }}</span>
        </a>
        <a href="{{ route('iso.risks') }}" class="bg-white rounded-xl border border-slate-200 p-3.5 shadow-2xs hover:border-[#0E4DA4] transition">
            <span class="text-[11px] font-bold text-slate-500 block">{{ __('المخاطر النشطة') }}</span>
            <span class="text-2xl font-black text-slate-900 font-en mt-1 block">{{ $stats['active_risks'] }}</span>
        </a>
        <a href="{{ route('iso.risks') }}" class="bg-white rounded-xl border border-slate-200 p-3.5 shadow-2xs hover:border-[#0E4DA4] transition">
            <span class="text-[11px] font-bold text-slate-500 block">{{ __('معايرة تنتهي قريباً') }}</span>
            <span class="text-2xl font-black {{ $stats['calibration_due'] > 0 ? 'text-red-600' : 'text-[#006837]' }} font-en mt-1 block">{{ $stats['calibration_due'] }}</span>
        </a>
    </div>

    <!-- Active Standards Strip -->
    <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-5 gap-3">
        @foreach($standards as $std)
            <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-2xs space-y-2">
                <div class="flex items-center justify-between gap-2">
                    <span class="px-2 py-0.5 rounded text-[11px] font-extrabold font-en bg-blue-50 text-[#0E4DA4]">{{ $std->code }}</span>
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $std->is_active ? 'bg-emerald-50 text-[#006837]' : 'bg-slate-100 text-slate-500' }}">
                        {{ $std->is_active ? __('مفعل') : __('معطل') }}
                    </span>
                </div>
                <h3 class="text-xs font-extrabold text-slate-900 leading-snug">{{ $std->name_ar }}</h3>
                <p class="text-[11px] text-slate-500 line-clamp-2">{{ $std->scope }}</p>
            </div>
        @endforeach
    </div>

    <!-- Alerts Engine & Open CAPAs -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
        <!-- Compliance Alerts -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-2xs overflow-hidden">
            <div class="px-4 py-3 border-b border-slate-100 flex items-center justify-between">
                <h2 class="text-sm font-extrabold text-slate-900">{{ __('محرك تنبيهات الامتثال الآلي') }}</h2>
                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ count($alerts) > 0 ? 'bg-amber-50 text-amber-800' : 'bg-emerald-50 text-[#006837]' }}">
                    {{ count($alerts) }} {{ __('تنبيه') }}
                </span>
            </div>
            <div class="divide-y divide-slate-100 max-h-80 overflow-y-auto">
                @forelse($alerts as $alert)
                    <a href="{{ $alert['route'] }}" class="flex items-center justify-between gap-3 px-4 py-3 hover:bg-slate-50 transition">
                        <div class="flex items-center gap-2.5 min-w-0">
                            <span class="w-2.5 h-2.5 rounded-full shrink-0 {{ $alert['severity'] === 'critical' ? 'bg-red-600' : 'bg-amber-500' }}"></span>
                            <div class="min-w-0">
                                <div class="text-xs font-bold text-slate-800 truncate">{{ $alert['title'] }}</div>
                                <div class="text-[11px] text-slate-500 font-en">{{ $alert['meta'] }}</div>
                            </div>
                        </div>
                        <span class="text-[11px] font-bold text-[#0E4DA4] shrink-0">{{ __('عرض') }}</span>
                    </a>
                @empty
                    <div class="p-8 text-center text-xs text-slate-400">
                        {{ __('جميع أنظمة الامتثال والمعايرة والوثائق محدثة ولا توجد تنبيهات.') }}
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Recent Digital Form Submissions -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-2xs overflow-hidden">
            <div class="px-4 py-3 border-b border-slate-100 flex items-center justify-between">
                <h2 class="text-sm font-extrabold text-slate-900">{{ __('أحدث السجلات الرقمية المربوطة بالنظام') }}</h2>
                <a href="{{ route('iso.forms') }}" class="text-xs font-bold text-[#0E4DA4] hover:underline">{{ __('كل النماذج') }}</a>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse($recentSubmissions as $sub)
                    <div class="flex items-center justify-between gap-3 px-4 py-3 hover:bg-slate-50">
                        <div class="min-w-0">
                            <div class="text-xs font-bold text-slate-800 truncate">{{ $sub->template?->title }}</div>
                            <div class="text-[11px] text-slate-500">
                                <span class="font-mono text-[#0E4DA4]">{{ $sub->submission_number }}</span>
                                @if($sub->customer)
                                    &bull; {{ $sub->customer->name }}
                                @endif
                            </div>
                        </div>
                        <a href="{{ route('iso.submissions.pdf', $sub) }}" target="_blank"
                           class="px-2.5 py-1 rounded-lg border border-slate-200 text-slate-700 hover:bg-slate-100 text-[11px] font-bold shrink-0">
                            PDF
                        </a>
                    </div>
                @empty
                    <div class="p-8 text-center text-xs text-slate-400">
                        {{ __('لم يتم تعبئة أي نماذج رقمية بعد.') }}
                    </div>
                @endforelse
            </div>
        </div>
    </div>

</div>
@endsection
