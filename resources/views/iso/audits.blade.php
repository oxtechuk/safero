@extends('layouts.app')

@section('title', __('التدقيق الداخلي وعدم المطابقة CAPA'))

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-5 pb-10" x-data="{ tab: 'capas', showAuditForm: false, showCapaForm: false }">

    @include('iso.partials.nav')

    @if(session('success'))
        <div class="p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-[#006837] text-xs font-bold">{{ session('success') }}</div>
    @endif

    <div class="flex items-center justify-between flex-wrap gap-3">
        <div class="flex items-center gap-2">
            <button type="button" @click="tab = 'capas'" :class="tab === 'capas' ? 'bg-[#0E4DA4] text-white' : 'bg-white text-slate-700 border border-slate-200'" class="px-3.5 py-2 rounded-xl text-xs font-bold transition">
                {{ __('عدم المطابقة والإجراءات التصحيحية (CAPA)') }} ({{ $capas->count() }})
            </button>
            <button type="button" @click="tab = 'audits'" :class="tab === 'audits' ? 'bg-[#0E4DA4] text-white' : 'bg-white text-slate-700 border border-slate-200'" class="px-3.5 py-2 rounded-xl text-xs font-bold transition">
                {{ __('برامج وتقارير التدقيق') }} ({{ $audits->count() }})
            </button>
        </div>

        <div class="flex items-center gap-2">
            <button type="button" @click="showCapaForm = !showCapaForm; showAuditForm = false" class="px-3.5 py-2 rounded-xl bg-[#006837] hover:bg-[#00522c] text-white text-xs font-bold transition">
                + {{ __('فتح CAPA / عدم مطابقة') }}
            </button>
            <button type="button" @click="showAuditForm = !showAuditForm; showCapaForm = false" class="px-3.5 py-2 rounded-xl bg-[#0E4DA4] hover:bg-[#0a3a7d] text-white text-xs font-bold transition">
                + {{ __('خطة تدقيق جديدة') }}
            </button>
        </div>
    </div>

    <!-- New CAPA Form -->
    <form x-show="showCapaForm" x-cloak method="POST" action="{{ route('iso.capas.store') }}" class="bg-white rounded-xl border border-slate-200 p-4 shadow-2xs space-y-3 text-xs">
        @csrf
        <h3 class="font-extrabold text-slate-900">{{ __('تسجيل حالة عدم مطابقة / إجراء تصحيحي (CAPA)') }}</h3>
        <div class="grid grid-cols-1 sm:grid-cols-4 gap-3">
            <div class="sm:col-span-2">
                <label class="block font-bold text-slate-700 mb-1">{{ __('عنوان الحالة *') }}</label>
                <input type="text" name="title" required class="w-full px-3 py-1.5 rounded-lg border border-slate-300 outline-none">
            </div>
            <div>
                <label class="block font-bold text-slate-700 mb-1">{{ __('المصدر *') }}</label>
                <select name="source" class="w-full px-3 py-1.5 rounded-lg border border-slate-300 bg-white">
                    <option value="audit">{{ __('تدقيق داخلي/خارجي') }}</option>
                    <option value="customer_complaint">{{ __('شكوى عميل') }}</option>
                    <option value="inspection">{{ __('ملاحظة فحص ميداني') }}</option>
                    <option value="incident">{{ __('واقعة سلامة') }}</option>
                </select>
            </div>
            <div>
                <label class="block font-bold text-slate-700 mb-1">{{ __('الخطورة *') }}</label>
                <select name="severity" class="w-full px-3 py-1.5 rounded-lg border border-slate-300 bg-white">
                    <option value="minor">{{ __('بسيطة (Minor)') }}</option>
                    <option value="major">{{ __('جسيمة (Major)') }}</option>
                    <option value="critical">{{ __('حرجة (Critical)') }}</option>
                    <option value="observation">{{ __('ملاحظة تحسين') }}</option>
                </select>
            </div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-4 gap-3">
            <div>
                <label class="block font-bold text-slate-700 mb-1">{{ __('ربط بعميل') }}</label>
                <select name="customer_id" class="w-full px-3 py-1.5 rounded-lg border border-slate-300 bg-white">
                    <option value="">-- {{ __('اختياري') }} --</option>
                    @foreach($customers as $c)
                        <option value="{{ $c->id }}">{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block font-bold text-slate-700 mb-1">{{ __('ربط بشهادة') }}</label>
                <select name="certificate_id" class="w-full px-3 py-1.5 rounded-lg border border-slate-300 bg-white">
                    <option value="">-- {{ __('اختياري') }} --</option>
                    @foreach($certificates as $cert)
                        <option value="{{ $cert->id }}">{{ $cert->certificate_number }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block font-bold text-slate-700 mb-1">{{ __('المسؤول عن الإغلاق') }}</label>
                <select name="assigned_to" class="w-full px-3 py-1.5 rounded-lg border border-slate-300 bg-white">
                    <option value="">-- {{ __('اختر') }} --</option>
                    @foreach($users as $u)
                        <option value="{{ $u->id }}">{{ $u->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block font-bold text-slate-700 mb-1">{{ __('تاريخ الاستحقاق') }}</label>
                <input type="date" name="due_date" value="{{ now()->addDays(14)->toDateString() }}" class="w-full px-3 py-1.5 rounded-lg border border-slate-300 font-en">
            </div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
                <label class="block font-bold text-slate-700 mb-1">{{ __('تحليل السبب الجذري (Root Cause)') }}</label>
                <textarea name="root_cause" rows="2" class="w-full px-3 py-1.5 rounded-lg border border-slate-300"></textarea>
            </div>
            <div>
                <label class="block font-bold text-slate-700 mb-1">{{ __('الإجراء التصحيحي المطلوب') }}</label>
                <textarea name="corrective_action" rows="2" class="w-full px-3 py-1.5 rounded-lg border border-slate-300"></textarea>
            </div>
        </div>
        <div class="flex justify-end">
            <button type="submit" class="px-5 py-2 rounded-lg bg-[#006837] text-white font-bold">{{ __('حفظ الـ CAPA') }}</button>
        </div>
    </form>

    <!-- New Audit Form -->
    <form x-show="showAuditForm" x-cloak method="POST" action="{{ route('iso.audits.store') }}" class="bg-white rounded-xl border border-slate-200 p-4 shadow-2xs space-y-3 text-xs">
        @csrf
        <h3 class="font-extrabold text-slate-900">{{ __('جدولة / تسجيل عملية تدقيق') }}</h3>
        <div class="grid grid-cols-1 sm:grid-cols-4 gap-3">
            <div class="sm:col-span-2">
                <label class="block font-bold text-slate-700 mb-1">{{ __('عنوان التدقيق *') }}</label>
                <input type="text" name="title" required class="w-full px-3 py-1.5 rounded-lg border border-slate-300">
            </div>
            <div>
                <label class="block font-bold text-slate-700 mb-1">{{ __('المواصفة') }}</label>
                <select name="standard_code" class="w-full px-3 py-1.5 rounded-lg border border-slate-300 bg-white">
                    @foreach($standards as $st)
                        <option value="{{ $st->code }}">{{ $st->code }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block font-bold text-slate-700 mb-1">{{ __('النوع') }}</label>
                <select name="audit_type" class="w-full px-3 py-1.5 rounded-lg border border-slate-300 bg-white">
                    <option value="internal">{{ __('تدقيق داخلي') }}</option>
                    <option value="external">{{ __('تدقيق خارجي / مانح') }}</option>
                    <option value="customer">{{ __('تدقيق عميل') }}</option>
                    <option value="supplier">{{ __('تدقيق مورد') }}</option>
                </select>
            </div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-4 gap-3">
            <div>
                <label class="block font-bold text-slate-700 mb-1">{{ __('تاريخ التدقيق *') }}</label>
                <input type="date" name="audit_date" value="{{ now()->toDateString() }}" required class="w-full px-3 py-1.5 rounded-lg border border-slate-300 font-en">
            </div>
            <div>
                <label class="block font-bold text-slate-700 mb-1">{{ __('كبير المدققين') }}</label>
                <select name="lead_auditor_id" class="w-full px-3 py-1.5 rounded-lg border border-slate-300 bg-white">
                    @foreach($users as $u)
                        <option value="{{ $u->id }}">{{ $u->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block font-bold text-slate-700 mb-1">{{ __('العميل (إن وجد)') }}</label>
                <select name="customer_id" class="w-full px-3 py-1.5 rounded-lg border border-slate-300 bg-white">
                    <option value="">-- {{ __('تدقيق داخلي') }} --</option>
                    @foreach($customers as $c)
                        <option value="{{ $c->id }}">{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block font-bold text-slate-700 mb-1">{{ __('الدرجة (%)') }}</label>
                <input type="number" name="score" min="0" max="100" class="w-full px-3 py-1.5 rounded-lg border border-slate-300 font-en">
            </div>
        </div>
        <div class="flex justify-end">
            <button type="submit" class="px-5 py-2 rounded-lg bg-[#0E4DA4] text-white font-bold">{{ __('حفظ التدقيق') }}</button>
        </div>
    </form>

    <!-- CAPA Table -->
    <div x-show="tab === 'capas'" class="bg-white rounded-xl border border-slate-200 shadow-2xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-xs text-right">
                <thead class="bg-slate-50 text-slate-600 font-bold border-b border-slate-200">
                    <tr>
                        <th class="px-4 py-2.5">CAPA #</th>
                        <th class="px-4 py-2.5">{{ __('الحالة / الموضوع') }}</th>
                        <th class="px-4 py-2.5">{{ __('الربط (عميل / شهادة)') }}</th>
                        <th class="px-4 py-2.5">{{ __('المسؤول') }}</th>
                        <th class="px-4 py-2.5 text-center">{{ __('الاستحقاق') }}</th>
                        <th class="px-4 py-2.5 text-center">{{ __('تحديث الحالة') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($capas as $capa)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-4 py-2.5 font-mono font-bold text-[#0E4DA4]">{{ $capa->capa_number }}</td>
                            <td class="px-4 py-2.5">
                                <div class="font-bold text-slate-900">{{ $capa->title }}</div>
                                <div class="text-[11px] text-slate-500">{{ $capa->severity }} &bull; {{ $capa->source }}</div>
                            </td>
                            <td class="px-4 py-2.5 text-slate-600">
                                @if($capa->customer)
                                    <a href="{{ route('customers.show', $capa->customer) }}" class="text-[#0E4DA4] font-bold hover:underline block">{{ $capa->customer->name }}</a>
                                @endif
                                @if($capa->certificate)
                                    <span class="font-mono text-[11px]">{{ $capa->certificate->certificate_number }}</span>
                                @endif
                            </td>
                            <td class="px-4 py-2.5">{{ $capa->assignee?->name ?? '—' }}</td>
                            <td class="px-4 py-2.5 text-center font-en">{{ $capa->due_date?->format('Y-m-d') ?: '—' }}</td>
                            <td class="px-4 py-2.5 text-center">
                                <form method="POST" action="{{ route('iso.capas.status', $capa) }}">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" onchange="this.form.submit()" class="px-2 py-1 rounded-lg border border-slate-200 text-[11px] font-bold bg-slate-50">
                                        <option value="open" @selected($capa->status === 'open')>{{ __('مفتوح') }}</option>
                                        <option value="in_progress" @selected($capa->status === 'in_progress')>{{ __('قيد التنفيذ') }}</option>
                                        <option value="verified" @selected($capa->status === 'verified')>{{ __('تم التحقق') }}</option>
                                        <option value="closed" @selected($capa->status === 'closed')>{{ __('مغلق') }}</option>
                                    </select>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-8 text-center text-slate-400">{{ __('لا توجد حالات CAPA مسجلة.') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Audits Table -->
    <div x-show="tab === 'audits'" x-cloak class="bg-white rounded-xl border border-slate-200 shadow-2xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-xs text-right">
                <thead class="bg-slate-50 text-slate-600 font-bold border-b border-slate-200">
                    <tr>
                        <th class="px-4 py-2.5">{{ __('الرقم') }}</th>
                        <th class="px-4 py-2.5">{{ __('العنوان') }}</th>
                        <th class="px-4 py-2.5">{{ __('المواصفة') }}</th>
                        <th class="px-4 py-2.5">{{ __('المدقق') }}</th>
                        <th class="px-4 py-2.5 text-center">{{ __('التاريخ') }}</th>
                        <th class="px-4 py-2.5 text-center">{{ __('النتيجة') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($audits as $aud)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-4 py-2.5 font-mono font-bold text-[#0E4DA4]">{{ $aud->audit_number }}</td>
                            <td class="px-4 py-2.5 font-bold text-slate-900">{{ $aud->title }}</td>
                            <td class="px-4 py-2.5 font-en">{{ $aud->standard_code }}</td>
                            <td class="px-4 py-2.5">{{ $aud->leadAuditor?->name ?? '—' }}</td>
                            <td class="px-4 py-2.5 text-center font-en">{{ $aud->audit_date?->format('Y-m-d') }}</td>
                            <td class="px-4 py-2.5 text-center font-en font-bold text-[#006837]">{{ $aud->score !== null ? $aud->score . '%' : $aud->status }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-8 text-center text-slate-400">{{ __('لا توجد خطط تدقيق مسجلة.') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
