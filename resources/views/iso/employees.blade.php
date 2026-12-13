@extends('layouts.app')

@section('title', __('بوابة كفاءات الموظفين والأيزو'))

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-5 pb-10" x-data="{ tab: 'staff' }">

    @include('iso.partials.nav')

    <div class="flex items-center justify-between flex-wrap gap-3">
        <div>
            <h1 class="text-lg font-black text-slate-900">{{ __('بوابة الموظفين والكفاءات والأوصاف الوظيفية') }}</h1>
            <p class="text-xs text-slate-500">{{ __('ربط الكوادر البشرية بشهادات التدريب المعتمدة، الإجراءات المسؤولة، والأوصاف الوظيفية المعتمدة SAF-F-14') }}</p>
        </div>

        <div class="flex items-center gap-1.5 bg-slate-100 p-1 rounded-xl border border-slate-200">
            <button type="button" @click="tab = 'staff'"
                    :class="tab === 'staff' ? 'bg-[#0E4DA4] text-white shadow-xs' : 'text-slate-600 hover:text-slate-900'"
                    class="px-3.5 py-1.5 rounded-lg text-xs font-bold transition">
                {{ __('كفاءات الموظفين') }} ({{ $employees->count() }})
            </button>
            <button type="button" @click="tab = 'jobs'"
                    :class="tab === 'jobs' ? 'bg-[#0E4DA4] text-white shadow-xs' : 'text-slate-600 hover:text-slate-900'"
                    class="px-3.5 py-1.5 rounded-lg text-xs font-bold transition">
                {{ __('الأوصاف الوظيفية SAF-F-14') }} ({{ $jobDescriptions->count() }})
            </button>
        </div>
    </div>

    <div x-show="tab === 'staff'" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        @foreach($employees as $emp)
            @php $u = $emp['user']; @endphp
            <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-2xs space-y-3">
                <div class="flex items-center justify-between gap-2 pb-2.5 border-b border-slate-100">
                    <div>
                        <h2 class="text-sm font-extrabold text-slate-900">{{ $u->name }}</h2>
                        <span class="text-[11px] text-slate-500">{{ $u->job_title_ar ?? $u->title ?? $u->role }}</span>
                    </div>
                    <span class="px-2 py-0.5 rounded bg-blue-50 text-[#0E4DA4] text-[10px] font-bold font-en">{{ $u->role }}</span>
                </div>

                <div class="grid grid-cols-3 gap-2 text-center text-[11px]">
                    <div class="p-2 rounded-lg bg-slate-50 border border-slate-100">
                        <span class="block text-slate-500">{{ __('التدريب') }}</span>
                        <strong class="text-sm font-black text-[#006837] font-en">{{ $emp['training_certs']->count() }}</strong>
                    </div>
                    <div class="p-2 rounded-lg bg-slate-50 border border-slate-100">
                        <span class="block text-slate-500">{{ __('الإجراءات') }}</span>
                        <strong class="text-sm font-black text-[#0E4DA4] font-en">{{ $emp['procedures']->count() }}</strong>
                    </div>
                    <div class="p-2 rounded-lg bg-slate-50 border border-slate-100">
                        <span class="block text-slate-500">CAPA</span>
                        <strong class="text-sm font-black {{ $emp['open_capas'] > 0 ? 'text-amber-600' : 'text-slate-700' }} font-en">{{ $emp['open_capas'] }}</strong>
                    </div>
                </div>

                @if($emp['assets']->isNotEmpty())
                    <div class="pt-2 border-t border-slate-100 space-y-1">
                        <span class="text-[11px] font-bold text-slate-600 block">{{ __('أجهزة المعايرة بعهدته:') }}</span>
                        @foreach($emp['assets'] as $asset)
                            <div class="text-[11px] flex items-center justify-between bg-slate-50 px-2 py-1 rounded">
                                <span class="truncate">{{ $asset->name }}</span>
                                <span class="font-mono text-[#0E4DA4] font-bold">{{ $asset->asset_code }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        @endforeach
    </div>

    <div x-show="tab === 'jobs'" style="display: none;" class="grid grid-cols-1 lg:grid-cols-2 gap-4">
        @foreach($jobDescriptions as $jd)
            <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-2xs space-y-3">
                <div class="flex items-start justify-between gap-2 pb-2.5 border-b border-slate-100">
                    <div>
                        <span class="inline-block px-2 py-0.5 rounded bg-blue-50 text-[#0E4DA4] text-[10px] font-bold font-mono mb-1">{{ $jd->code }}</span>
                        <h2 class="text-sm font-extrabold text-slate-900">{{ $jd->title }}</h2>
                        <span class="text-[11px] text-slate-500">{{ $jd->department }} @if($jd->reports_to) &bull; {{ __('يتبع:') }} {{ $jd->reports_to }} @endif</span>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-[11px]">
                    @if($jd->education)
                        <div class="p-2 rounded-lg bg-slate-50 border border-slate-100">
                            <span class="font-bold text-slate-700 block">{{ __('المؤهل العلمي:') }}</span>
                            <span class="text-slate-600">{{ $jd->education }}</span>
                        </div>
                    @endif
                    @if($jd->experience)
                        <div class="p-2 rounded-lg bg-slate-50 border border-slate-100">
                            <span class="font-bold text-slate-700 block">{{ __('الخبرة المطلوبة:') }}</span>
                            <span class="text-slate-600">{{ $jd->experience }}</span>
                        </div>
                    @endif
                </div>

                @if(!empty($jd->responsibilities))
                    <div class="space-y-1">
                        <span class="text-[11px] font-bold text-slate-700 block">{{ __('المهام والمسؤوليات:') }}</span>
                        <ul class="list-disc list-inside text-[11px] text-slate-600 space-y-0.5">
                            @foreach($jd->responsibilities as $resp)
                                <li>{{ $resp }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if(!empty($jd->competencies))
                    <div class="pt-2 border-t border-slate-100 space-y-1.5">
                        <span class="text-[11px] font-bold text-slate-700 block">{{ __('مصفوفة الكفاءات:') }}</span>
                        <div class="flex flex-wrap gap-1.5">
                            @foreach($jd->competencies as $comp)
                                <span class="px-2 py-0.5 rounded-md bg-emerald-50 text-[#006837] border border-emerald-200 text-[10px] font-bold">
                                    {{ $comp['name'] ?? '' }} (L{{ $comp['requiredLevel'] ?? 3 }})
                                </span>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if(!empty($jd->linked_procedures))
                    <div class="pt-2 border-t border-slate-100 flex flex-wrap items-center gap-1">
                        <span class="text-[10px] font-bold text-slate-500">{{ __('الإجراءات المرتبطة:') }}</span>
                        @foreach($jd->linked_procedures as $procCode)
                            <span class="px-1.5 py-0.5 rounded bg-slate-100 text-slate-700 font-mono text-[10px] font-bold">{{ $procCode }}</span>
                        @endforeach
                    </div>
                @endif
            </div>
        @endforeach
    </div>

</div>
@endsection
