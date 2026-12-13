@extends('layouts.app')

@section('title', __('المخاطر والقوانين ومعايرة الأجهزة'))

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-5 pb-10" x-data="{ tab: 'calibration', showForm: false }">

    @include('iso.partials.nav')

    @if(session('success'))
        <div class="p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-[#006837] text-xs font-bold">{{ session('success') }}</div>
    @endif

    <div class="flex items-center justify-between flex-wrap gap-3">
        <div class="flex items-center gap-2 flex-wrap">
            <button type="button" @click="tab = 'calibration'; showForm = false" :class="tab === 'calibration' ? 'bg-[#0E4DA4] text-white' : 'bg-white text-slate-700 border border-slate-200'" class="px-3.5 py-2 rounded-xl text-xs font-bold transition">
                {{ __('معايرة أجهزة الفحص') }} ({{ $calibrations->count() }})
            </button>
            <button type="button" @click="tab = 'risks'; showForm = false" :class="tab === 'risks' ? 'bg-[#0E4DA4] text-white' : 'bg-white text-slate-700 border border-slate-200'" class="px-3.5 py-2 rounded-xl text-xs font-bold transition">
                {{ __('سجل المخاطر (5×5)') }} ({{ $risks->count() }})
            </button>
            <button type="button" @click="tab = 'legal'; showForm = false" :class="tab === 'legal' ? 'bg-[#0E4DA4] text-white' : 'bg-white text-slate-700 border border-slate-200'" class="px-3.5 py-2 rounded-xl text-xs font-bold transition">
                {{ __('التراخيص والمتطلبات القانونية') }} ({{ $legalItems->count() }})
            </button>
        </div>

        <button type="button" @click="showForm = !showForm" class="px-3.5 py-2 rounded-xl bg-[#006837] hover:bg-[#00522c] text-white text-xs font-bold transition">
            + {{ __('إضافة سجل جديد') }}
        </button>
    </div>

    <!-- Calibration Form & Table -->
    <div x-show="tab === 'calibration'" class="space-y-4">
        <form x-show="showForm" x-cloak method="POST" action="{{ route('iso.calibrations.store') }}" class="bg-white rounded-xl border border-slate-200 p-4 shadow-2xs grid grid-cols-1 sm:grid-cols-4 gap-3 text-xs">
            @csrf
            <div>
                <label class="block font-bold text-slate-700 mb-1">{{ __('كود الجهاز *') }}</label>
                <input type="text" name="asset_code" required placeholder="CAL-LOAD-02" class="w-full px-3 py-1.5 rounded-lg border border-slate-300 font-en">
            </div>
            <div class="sm:col-span-2">
                <label class="block font-bold text-slate-700 mb-1">{{ __('اسم الجهاز *') }}</label>
                <input type="text" name="name" required class="w-full px-3 py-1.5 rounded-lg border border-slate-300">
            </div>
            <div>
                <label class="block font-bold text-slate-700 mb-1">{{ __('السيريال') }}</label>
                <input type="text" name="serial_number" class="w-full px-3 py-1.5 rounded-lg border border-slate-300 font-en">
            </div>
            <div>
                <label class="block font-bold text-slate-700 mb-1">{{ __('جهة المعايرة') }}</label>
                <input type="text" name="calibration_lab" class="w-full px-3 py-1.5 rounded-lg border border-slate-300">
            </div>
            <div>
                <label class="block font-bold text-slate-700 mb-1">{{ __('رقم شهادة المعايرة') }}</label>
                <input type="text" name="certificate_number" class="w-full px-3 py-1.5 rounded-lg border border-slate-300 font-en">
            </div>
            <div>
                <label class="block font-bold text-slate-700 mb-1">{{ __('تاريخ انتهاء المعايرة *') }}</label>
                <input type="date" name="next_calibration_date" required class="w-full px-3 py-1.5 rounded-lg border border-slate-300 font-en">
            </div>
            <div class="flex items-end">
                <button type="submit" class="w-full py-2 rounded-lg bg-[#006837] text-white font-bold">{{ __('حفظ الجهاز') }}</button>
            </div>
        </form>

        <div class="bg-white rounded-xl border border-slate-200 shadow-2xs overflow-hidden">
            <table class="w-full text-xs text-right">
                <thead class="bg-slate-50 text-slate-600 font-bold border-b border-slate-200">
                    <tr>
                        <th class="px-4 py-2.5">{{ __('الكود') }}</th>
                        <th class="px-4 py-2.5">{{ __('الجهاز') }}</th>
                        <th class="px-4 py-2.5">{{ __('جهة المعايرة / الشهادة') }}</th>
                        <th class="px-4 py-2.5 text-center">{{ __('تاريخ المعايرة القادمة') }}</th>
                        <th class="px-4 py-2.5 text-center">{{ __('الحالة') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($calibrations as $cal)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-4 py-2.5 font-mono font-bold text-[#0E4DA4]">{{ $cal->asset_code }}</td>
                            <td class="px-4 py-2.5 font-bold text-slate-900">{{ $cal->name }} <span class="text-[11px] text-slate-400 font-mono block">{{ $cal->serial_number }}</span></td>
                            <td class="px-4 py-2.5 text-slate-600">{{ $cal->calibration_lab }} <span class="font-mono text-[11px] block">{{ $cal->certificate_number }}</span></td>
                            <td class="px-4 py-2.5 text-center font-en font-bold">{{ $cal->next_calibration_date?->format('Y-m-d') }}</td>
                            <td class="px-4 py-2.5 text-center">
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $cal->status === 'valid' ? 'bg-emerald-50 text-[#006837]' : ($cal->status === 'due_soon' ? 'bg-amber-50 text-amber-800' : 'bg-red-50 text-red-700') }}">
                                    {{ $cal->status }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Risks Form & Table -->
    <div x-show="tab === 'risks'" x-cloak class="space-y-4">
        <form x-show="showForm" x-cloak method="POST" action="{{ route('iso.risks.store') }}" class="bg-white rounded-xl border border-slate-200 p-4 shadow-2xs grid grid-cols-1 sm:grid-cols-4 gap-3 text-xs">
            @csrf
            <div class="sm:col-span-2">
                <label class="block font-bold text-slate-700 mb-1">{{ __('وصف الخطر *') }}</label>
                <input type="text" name="title" required class="w-full px-3 py-1.5 rounded-lg border border-slate-300">
            </div>
            <div>
                <label class="block font-bold text-slate-700 mb-1">{{ __('الاحتمالية (1-5)') }}</label>
                <input type="number" name="likelihood" value="2" min="1" max="5" class="w-full px-3 py-1.5 rounded-lg border border-slate-300 font-en">
            </div>
            <div>
                <label class="block font-bold text-slate-700 mb-1">{{ __('الشدة (1-5)') }}</label>
                <input type="number" name="severity" value="3" min="1" max="5" class="w-full px-3 py-1.5 rounded-lg border border-slate-300 font-en">
            </div>
            <div class="sm:col-span-3">
                <label class="block font-bold text-slate-700 mb-1">{{ __('خطة المعالجة') }}</label>
                <input type="text" name="mitigation_plan" class="w-full px-3 py-1.5 rounded-lg border border-slate-300">
            </div>
            <div class="flex items-end">
                <button type="submit" class="w-full py-2 rounded-lg bg-[#006837] text-white font-bold">{{ __('حفظ الخطر') }}</button>
            </div>
        </form>

        <div class="bg-white rounded-xl border border-slate-200 shadow-2xs overflow-hidden">
            <table class="w-full text-xs text-right">
                <thead class="bg-slate-50 text-slate-600 font-bold border-b border-slate-200">
                    <tr>
                        <th class="px-4 py-2.5">{{ __('الكود') }}</th>
                        <th class="px-4 py-2.5">{{ __('الخطر') }}</th>
                        <th class="px-4 py-2.5 text-center">{{ __('التقييم') }}</th>
                        <th class="px-4 py-2.5">{{ __('خطة المعالجة') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($risks as $r)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-4 py-2.5 font-mono font-bold text-[#0E4DA4]">{{ $r->risk_code }}</td>
                            <td class="px-4 py-2.5 font-bold text-slate-900">{{ $r->title }}</td>
                            <td class="px-4 py-2.5 text-center font-en font-black {{ $r->risk_score >= 12 ? 'text-red-600' : ($r->risk_score >= 6 ? 'text-amber-700' : 'text-[#006837]') }}">{{ $r->risk_score }} / 25</td>
                            <td class="px-4 py-2.5 text-slate-600">{{ $r->mitigation_plan }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Legal Requirements Form & Table -->
    <div x-show="tab === 'legal'" x-cloak class="space-y-4">
        <form x-show="showForm" x-cloak method="POST" action="{{ route('iso.legal.store') }}" class="bg-white rounded-xl border border-slate-200 p-4 shadow-2xs grid grid-cols-1 sm:grid-cols-4 gap-3 text-xs">
            @csrf
            <div>
                <label class="block font-bold text-slate-700 mb-1">{{ __('الكود *') }}</label>
                <input type="text" name="code" required placeholder="LEG-02" class="w-full px-3 py-1.5 rounded-lg border border-slate-300 font-en">
            </div>
            <div class="sm:col-span-2">
                <label class="block font-bold text-slate-700 mb-1">{{ __('المتطلب / الترخيص *') }}</label>
                <input type="text" name="title" required class="w-full px-3 py-1.5 rounded-lg border border-slate-300">
            </div>
            <div>
                <label class="block font-bold text-slate-700 mb-1">{{ __('تاريخ الانتهاء') }}</label>
                <input type="date" name="expiry_date" class="w-full px-3 py-1.5 rounded-lg border border-slate-300 font-en">
            </div>
            <div class="sm:col-span-3">
                <label class="block font-bold text-slate-700 mb-1">{{ __('الجهة المانحة') }}</label>
                <input type="text" name="authority" class="w-full px-3 py-1.5 rounded-lg border border-slate-300">
            </div>
            <div class="flex items-end">
                <button type="submit" class="w-full py-2 rounded-lg bg-[#006837] text-white font-bold">{{ __('حفظ') }}</button>
            </div>
        </form>

        <div class="bg-white rounded-xl border border-slate-200 shadow-2xs overflow-hidden">
            <table class="w-full text-xs text-right">
                <thead class="bg-slate-50 text-slate-600 font-bold border-b border-slate-200">
                    <tr>
                        <th class="px-4 py-2.5">{{ __('الكود') }}</th>
                        <th class="px-4 py-2.5">{{ __('الاعتماد / الترخيص') }}</th>
                        <th class="px-4 py-2.5">{{ __('الجهة') }}</th>
                        <th class="px-4 py-2.5 text-center">{{ __('تاريخ الانتهاء') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($legalItems as $leg)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-4 py-2.5 font-mono font-bold text-[#0E4DA4]">{{ $leg->code }}</td>
                            <td class="px-4 py-2.5 font-bold text-slate-900">{{ $leg->title }}</td>
                            <td class="px-4 py-2.5 text-slate-600">{{ $leg->authority }}</td>
                            <td class="px-4 py-2.5 text-center font-en">{{ $leg->expiry_date?->format('Y-m-d') ?: '—' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
