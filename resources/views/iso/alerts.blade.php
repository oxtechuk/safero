@extends('layouts.app')

@section('title', __('مركز التنبيهات وقواعد المتابعة - ISO'))

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-5 pb-10">

    @include('iso.partials.nav')

    @if(session('success'))
        <div class="p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-[#006837] text-xs font-bold">
            {{ session('success') }}
        </div>
    @endif

    <div class="flex items-center justify-between flex-wrap gap-3">
        <div>
            <h1 class="text-lg font-black text-slate-900">{{ __('مركز التنبيهات وقواعد المراقبة الآلية') }}</h1>
            <p class="text-xs text-slate-500">{{ __('رصد الاستحقاقات الحرجة للمعايرة والتدقيق والامتثال القانوني مع التحكم في قواعد التنبيه الدورية') }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
        <!-- Active Live Alerts -->
        <div class="lg:col-span-1 space-y-3">
            <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-2xs space-y-3">
                <div class="flex items-center justify-between pb-2 border-b border-slate-100">
                    <h2 class="text-sm font-extrabold text-slate-900">{{ __('التنبيهات النشطة حالياً') }}</h2>
                    <span class="px-2 py-0.5 rounded-full bg-rose-50 text-rose-700 text-[11px] font-black font-en">{{ count($alerts) }}</span>
                </div>

                @forelse($alerts as $alert)
                    @php
                        $sevClass = match($alert['severity'] ?? 'warning') {
                            'critical', 'danger' => 'border-rose-200 bg-rose-50/70 text-rose-900',
                            'warning' => 'border-amber-200 bg-amber-50/70 text-amber-900',
                            default => 'border-blue-200 bg-blue-50/70 text-slate-900',
                        };
                    @endphp
                    <a href="{{ $alert['route'] ?? '#' }}" class="block p-3 rounded-xl border {{ $sevClass }} space-y-1 hover:opacity-90 transition">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-xs font-extrabold">{{ $alert['title'] ?? __('تنبيه') }}</span>
                            @if(!empty($alert['type']))
                                <span class="text-[10px] font-bold px-1.5 py-0.5 rounded bg-white/80 font-en">{{ $alert['type'] }}</span>
                            @endif
                        </div>
                        @if(!empty($alert['meta']))
                            <p class="text-[11px] opacity-85 font-en">{{ $alert['meta'] }}</p>
                        @endif
                    </a>
                @empty
                    <div class="p-4 text-center text-xs text-slate-500 bg-slate-50 rounded-xl border border-slate-100">
                        {{ __('لا توجد تنبيهات حرجة حالياً — جميع المؤشرات ضمن النطاق الآمن.') }}
                    </div>
                @endforelse
            </div>

            <!-- Add New Alert Rule -->
            <form method="POST" action="{{ route('iso.alerts.rules.store') }}" class="bg-white rounded-2xl border border-slate-200 p-4 shadow-2xs space-y-3">
                @csrf
                <h2 class="text-sm font-extrabold text-slate-900 pb-2 border-b border-slate-100">{{ __('إضافة قاعدة تنبيه جديدة') }}</h2>

                <div class="grid grid-cols-2 gap-2.5 text-xs">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">{{ __('كود القاعدة') }}</label>
                        <input type="text" name="rule_code" required placeholder="RULE-CUSTOM-01" class="w-full px-2.5 py-1.5 rounded-lg border border-slate-300 font-mono text-xs outline-none focus:border-[#0E4DA4]">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">{{ __('الوحدة') }}</label>
                        <select name="module" class="w-full px-2.5 py-1.5 rounded-lg border border-slate-300 text-xs outline-none focus:border-[#0E4DA4]">
                            <option value="audit">التدقيق</option>
                            <option value="capa">CAPA</option>
                            <option value="calibration">المعايرة</option>
                            <option value="legal">الامتثال القانوني</option>
                            <option value="risk">المخاطر</option>
                            <option value="hr">الموارد البشرية</option>
                        </select>
                    </div>
                </div>

                <div class="text-xs">
                    <label class="block font-bold text-slate-700 mb-1">{{ __('عنوان القاعدة') }}</label>
                    <input type="text" name="title" required placeholder="تنبيه انتهاء صلاحية شهادات المعايرة" class="w-full px-2.5 py-1.5 rounded-lg border border-slate-300 text-xs outline-none focus:border-[#0E4DA4]">
                </div>

                <div class="grid grid-cols-3 gap-2.5 text-xs">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">{{ __('قبل (يوم)') }}</label>
                        <input type="number" name="lead_days" value="14" min="1" max="365" required class="w-full px-2.5 py-1.5 rounded-lg border border-slate-300 text-xs font-en outline-none focus:border-[#0E4DA4]">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">{{ __('الأولوية') }}</label>
                        <select name="severity" class="w-full px-2.5 py-1.5 rounded-lg border border-slate-300 text-xs outline-none focus:border-[#0E4DA4]">
                            <option value="warning">تحذير</option>
                            <option value="critical">حرج</option>
                            <option value="info">معلومة</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">{{ __('الإجراء') }}</label>
                        <input type="text" name="procedure_ref" placeholder="SAF-P-12" class="w-full px-2.5 py-1.5 rounded-lg border border-slate-300 text-xs font-mono outline-none focus:border-[#0E4DA4]">
                    </div>
                </div>

                <button type="submit" class="w-full py-2 rounded-xl bg-[#0E4DA4] hover:bg-[#0B3D84] text-white text-xs font-bold transition">
                    {{ __('حفظ قاعدة التنبيه') }}
                </button>
            </form>
        </div>

        <!-- Alert Rules List -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-2xs space-y-3">
                <div class="flex items-center justify-between pb-2 border-b border-slate-100">
                    <h2 class="text-sm font-extrabold text-slate-900">{{ __('قواعد المراقبة والتنبيه التلقائية') }}</h2>
                    <span class="text-xs font-bold text-slate-500">{{ $rules->where('enabled', true)->count() }} / {{ $rules->count() }} {{ __('مفعل') }}</span>
                </div>

                <div class="divide-y divide-slate-100">
                    @foreach($rules as $rule)
                        <div class="py-3 flex items-center justify-between gap-3 flex-wrap">
                            <div class="space-y-1">
                                <div class="flex items-center gap-2 flex-wrap">
                                    <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-700 font-mono text-[10px] font-bold">{{ $rule->rule_code }}</span>
                                    @if($rule->procedure_ref)
                                        <span class="px-2 py-0.5 rounded bg-blue-50 text-[#0E4DA4] font-mono text-[10px] font-bold">{{ $rule->procedure_ref }}</span>
                                    @endif
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $rule->severity === 'critical' ? 'bg-rose-50 text-rose-700' : 'bg-amber-50 text-amber-700' }}">
                                        {{ $rule->severity }}
                                    </span>
                                </div>
                                <h3 class="text-xs font-extrabold text-slate-900">{{ $rule->title }}</h3>
                                <p class="text-[11px] text-slate-500">
                                    {{ __('الوحدة:') }} <strong class="font-en">{{ $rule->module }}</strong>
                                    &bull; {{ __('مهلة التنبيه:') }} <strong class="font-en">{{ $rule->lead_days }} {{ __('يوم') }}</strong>
                                    @if($rule->frequency_label) &bull; {{ $rule->frequency_label }} @endif
                                </p>
                            </div>

                            <form method="POST" action="{{ route('iso.alerts.rules.toggle', $rule) }}">
                                @csrf
                                <button type="submit"
                                        class="px-3 py-1.5 rounded-lg text-xs font-bold border transition {{ $rule->enabled ? 'bg-emerald-50 text-[#006837] border-emerald-200 hover:bg-emerald-100' : 'bg-slate-100 text-slate-500 border-slate-200 hover:bg-slate-200' }}">
                                    {{ $rule->enabled ? __('مفعّل') : __('معطّل') }}
                                </button>
                            </form>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
