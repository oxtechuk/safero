@extends('layouts.app')

@section('title', __('النماذج الرقمية وسجل السجلات'))

@section('content')
@php
    $templatesJson = $templates->map(fn ($t) => [
        'id' => $t->id,
        'code' => $t->code,
        'title' => $t->title,
        'description' => $t->description,
        'fields' => $t->fields ?? [],
        'submitUrl' => route('iso.forms.submit', $t),
    ])->values();
@endphp

<script>
window.isoFormsApp = function () {
    return {
        activeTemplate: null,
        showDesigner: false,
        designerFields: [{ label: '', type: 'text' }],
        templates: @json($templatesJson),
        tableRows: {},
        riskValues: {},
        openForm(tpl) {
            this.activeTemplate = tpl;
            this.showDesigner = false;
            this.tableRows = {};
            this.riskValues = {};
            (tpl.fields || []).forEach(f => {
                if (f.type === 'table') {
                    const emptyRow = {};
                    (f.columns || []).forEach(c => emptyRow[c.key] = '');
                    this.tableRows[f.key] = [emptyRow];
                }
                if (f.type === 'risk-matrix') {
                    this.riskValues[f.key] = { l: 2, s: 3 };
                }
            });
            this.$nextTick(() => {
                const canvas = document.getElementById('isoSigCanvas');
                if (canvas) canvas.getContext('2d').clearRect(0, 0, canvas.width, canvas.height);
                const sigInput = document.getElementById('isoSignatureInput');
                if (sigInput) sigInput.value = '';
                window.scrollTo({ top: 180, behavior: 'smooth' });
            });
        },
        addTableRow(fieldKey, columns) {
            const row = {};
            (columns || []).forEach(c => row[c.key] = '');
            if (!this.tableRows[fieldKey]) this.tableRows[fieldKey] = [];
            this.tableRows[fieldKey].push(row);
        },
        removeTableRow(fieldKey, idx) {
            if (this.tableRows[fieldKey] && this.tableRows[fieldKey].length > 1) {
                this.tableRows[fieldKey].splice(idx, 1);
            }
        }
    };
};
</script>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-5 pb-10" x-data="isoFormsApp()">

    @include('iso.partials.nav')

    @if(session('success'))
        <div class="p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-[#006837] text-xs font-bold">{{ session('success') }}</div>
    @endif

    <!-- Header & Search/Filter Bar -->
    <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-2xs space-y-3">
        <div class="flex items-center justify-between flex-wrap gap-3">
            <div>
                <h1 class="text-lg font-black text-slate-900">{{ __('النماذج الرقمية وسجل السجلات') }} ({{ $templates->count() }})</h1>
                <p class="text-xs text-slate-500">{{ __('اختر أي نموذج لتعبئته إلكترونياً وربطه بعميل أو شهادة أو مهمة فحص، أو صمم نموذجاً جديداً') }}</p>
            </div>
            <button type="button" @click="showDesigner = !showDesigner; activeTemplate = null"
                    class="px-4 py-2 rounded-xl bg-[#006837] hover:bg-[#00522c] text-white text-xs font-bold shadow-2xs transition">
                + {{ __('تصميم نموذج رقمي جديد') }}
            </button>
        </div>

        <form method="GET" action="{{ route('iso.forms') }}" class="flex flex-wrap items-center gap-2 pt-2 border-t border-slate-100 text-xs">
            <input type="text" name="search" value="{{ $search }}" placeholder="{{ __('ابحث برمز النموذج (مثال: SAF-F-24) أو الاسم...') }}"
                   class="flex-1 min-w-[220px] px-3 py-1.5 rounded-lg border border-slate-300 bg-slate-50 focus:bg-white outline-none focus:border-[#0E4DA4]">
            <select name="department" onchange="this.form.submit()" class="px-3 py-1.5 rounded-lg border border-slate-300 bg-white font-bold text-slate-700">
                <option value="">{{ __('كل الإدارات') }}</option>
                @foreach($departments as $dept)
                    <option value="{{ $dept }}" @selected($department === $dept)>{{ $dept }}</option>
                @endforeach
            </select>
            <button type="submit" class="px-4 py-1.5 rounded-lg bg-[#0E4DA4] text-white font-bold">{{ __('بحث') }}</button>
            @if($search || $department)
                <a href="{{ route('iso.forms') }}" class="px-3 py-1.5 rounded-lg bg-slate-100 text-slate-600 font-bold">{{ __('الكل') }}</a>
            @endif
        </form>
    </div>

    <!-- Custom Form Designer Panel -->
    <form x-show="showDesigner" x-cloak method="POST" action="{{ route('iso.forms.store_template') }}"
          class="bg-white rounded-2xl border-2 border-[#006837] p-5 shadow-md space-y-4 text-xs">
        @csrf
        <div class="flex items-center justify-between border-b border-slate-100 pb-2">
            <h2 class="text-sm font-black text-slate-900">{{ __('مصمم النماذج الرقمية (Form Designer)') }}</h2>
            <button type="button" @click="showDesigner = false" class="text-slate-500 font-bold">✕</button>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-4 gap-3">
            <div>
                <label class="block font-bold text-slate-700 mb-1">{{ __('كود النموذج *') }}</label>
                <input type="text" name="code" required placeholder="SAF-F-99" class="w-full px-3 py-1.5 rounded-lg border border-slate-300 font-en">
            </div>
            <div class="sm:col-span-2">
                <label class="block font-bold text-slate-700 mb-1">{{ __('اسم النموذج *') }}</label>
                <input type="text" name="title" required class="w-full px-3 py-1.5 rounded-lg border border-slate-300">
            </div>
            <div>
                <label class="block font-bold text-slate-700 mb-1">{{ __('الإدارة') }}</label>
                <input type="text" name="department" value="الجودة ونظام الإدارة" class="w-full px-3 py-1.5 rounded-lg border border-slate-300">
            </div>
        </div>
        <div class="space-y-2">
            <div class="flex items-center justify-between">
                <span class="font-bold text-slate-700">{{ __('حقول النموذج:') }}</span>
                <button type="button" @click="designerFields.push({ label: '', type: 'text' })" class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-slate-200 font-bold">+ {{ __('إضافة حقل') }}</button>
            </div>
            <template x-for="(df, idx) in designerFields" :key="idx">
                <div class="flex items-center gap-2">
                    <input type="text" :name="`fields[${idx}][label]`" x-model="df.label" required placeholder="{{ __('عنوان الحقل') }}" class="flex-1 px-3 py-1.5 rounded-lg border border-slate-300">
                    <select :name="`fields[${idx}][type]`" x-model="df.type" class="px-3 py-1.5 rounded-lg border border-slate-300 bg-white font-bold">
                        <option value="text">{{ __('نص قصير') }}</option>
                        <option value="textarea">{{ __('نص طويل') }}</option>
                        <option value="date">{{ __('تاريخ') }}</option>
                        <option value="select">{{ __('قائمة مطابقة') }}</option>
                        <option value="risk-matrix">{{ __('مصفوفة مخاطر 5×5') }}</option>
                    </select>
                    <button type="button" x-show="designerFields.length > 1" @click="designerFields.splice(idx, 1)" class="px-2 text-red-600 font-bold">✕</button>
                </div>
            </template>
        </div>
        <div class="flex justify-end">
            <button type="submit" class="px-5 py-2 rounded-lg bg-[#006837] text-white font-bold">{{ __('حفظ النموذج') }}</button>
        </div>
    </form>

    <!-- Dynamic Form Runner Panel -->
    <div x-show="activeTemplate" x-cloak class="bg-white rounded-2xl border-2 border-[#0E4DA4] p-5 shadow-md space-y-4">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
            <div>
                <span class="px-2 py-0.5 rounded bg-blue-50 text-[#0E4DA4] font-mono font-bold text-xs" x-text="activeTemplate?.code"></span>
                <h2 class="text-sm font-black text-slate-900 mt-1" x-text="activeTemplate?.title"></h2>
            </div>
            <button type="button" @click="activeTemplate = null" class="px-3 py-1 rounded-lg bg-slate-100 text-slate-600 text-xs font-bold">✕ {{ __('إغلاق') }}</button>
        </div>

        <form method="POST" :action="activeTemplate?.submitUrl" class="space-y-4 text-xs"
              onsubmit="const c = document.getElementById('isoSigCanvas'); if(c) document.getElementById('isoSignatureInput').value = c.toDataURL();">
            @csrf

            <!-- ERP Integration Links -->
            <div class="grid grid-cols-1 sm:grid-cols-4 gap-3 bg-slate-50 p-3 rounded-xl border border-slate-200">
                <div>
                    <label class="block font-bold text-slate-700 mb-1">{{ __('تاريخ السجل *') }}</label>
                    <input type="date" name="submission_date" value="{{ now()->toDateString() }}" required class="w-full px-2.5 py-1.5 rounded-lg border border-slate-300 bg-white font-en">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">{{ __('ربط بعميل (اختياري)') }}</label>
                    <select name="customer_id" class="w-full px-2.5 py-1.5 rounded-lg border border-slate-300 bg-white">
                        <option value="">-- {{ __('داخلي / بدون عميل') }} --</option>
                        @foreach($customers as $cust)
                            <option value="{{ $cust->id }}">{{ $cust->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">{{ __('ربط بمهمة فحص') }}</label>
                    <select name="inspection_task_id" class="w-full px-2.5 py-1.5 rounded-lg border border-slate-300 bg-white">
                        <option value="">-- {{ __('بدون مهمة') }} --</option>
                        @foreach($tasks as $t)
                            <option value="{{ $t->id }}">{{ $t->task_number }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">{{ __('ربط بشهادة فحص') }}</label>
                    <select name="certificate_id" class="w-full px-2.5 py-1.5 rounded-lg border border-slate-300 bg-white">
                        <option value="">-- {{ __('بدون شهادة') }} --</option>
                        @foreach($certificates as $c)
                            <option value="{{ $c->id }}">{{ $c->certificate_number }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Dynamic Fields (including table, checkbox-group, risk-matrix) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <template x-for="field in (activeTemplate?.fields || [])" :key="field.key">
                    <div :class="(field.type === 'textarea' || field.type === 'table' || field.type === 'checkbox-group' || field.type === 'risk-matrix' || field.colSpan === 'full') ? 'sm:col-span-2' : ''">
                        <label class="block font-bold text-slate-700 mb-1">
                            <span x-text="field.label"></span>
                            <span x-show="field.required" class="text-red-500">*</span>
                        </label>

                        <template x-if="field.type === 'textarea'">
                            <textarea :name="`data[${field.key}]`" :required="field.required" rows="2" class="w-full px-3 py-1.5 rounded-lg border border-slate-300 outline-none focus:border-[#0E4DA4]"></textarea>
                        </template>

                        <template x-if="field.type === 'select'">
                            <select :name="`data[${field.key}]`" :required="field.required" class="w-full px-3 py-1.5 rounded-lg border border-slate-300 bg-white outline-none focus:border-[#0E4DA4]">
                                <option value="">-- {{ __('اختر') }} --</option>
                                <template x-for="opt in (field.options || [])" :key="opt">
                                    <option :value="opt" x-text="opt"></option>
                                </template>
                            </select>
                        </template>

                        <template x-if="field.type === 'checkbox-group'">
                            <div class="flex flex-wrap gap-2 p-2.5 rounded-lg border border-slate-200 bg-slate-50">
                                <template x-for="opt in (field.options || [])" :key="opt">
                                    <label class="inline-flex items-center gap-1.5 bg-white px-2.5 py-1 rounded border border-slate-200 cursor-pointer">
                                        <input type="checkbox" :name="`data[${field.key}][]`" :value="opt" class="rounded border-slate-300 text-[#0E4DA4]">
                                        <span x-text="opt"></span>
                                    </label>
                                </template>
                            </div>
                        </template>

                        <template x-if="field.type === 'risk-matrix'">
                            <div class="flex flex-wrap items-center gap-3 p-3 rounded-lg border border-slate-200 bg-slate-50">
                                <div>
                                    <span class="text-[11px] font-bold text-slate-600 block">{{ __('الاحتمالية (1-5)') }}</span>
                                    <input type="number" min="1" max="5" x-model.number="riskValues[field.key].l" class="w-20 px-2 py-1 rounded border border-slate-300 bg-white font-en">
                                </div>
                                <div>
                                    <span class="text-[11px] font-bold text-slate-600 block">{{ __('الشدة (1-5)') }}</span>
                                    <input type="number" min="1" max="5" x-model.number="riskValues[field.key].s" class="w-20 px-2 py-1 rounded border border-slate-300 bg-white font-en">
                                </div>
                                <div class="px-3 py-1.5 rounded-lg bg-white border border-slate-200 font-black text-[#0E4DA4] font-en">
                                    Score: <span x-text="(riskValues[field.key]?.l || 1) * (riskValues[field.key]?.s || 1)"></span> / 25
                                </div>
                                <input type="hidden" :name="`data[${field.key}]`" :value="`L:${riskValues[field.key]?.l || 1} × S:${riskValues[field.key]?.s || 1} = ${(riskValues[field.key]?.l || 1) * (riskValues[field.key]?.s || 1)}`">
                            </div>
                        </template>

                        <template x-if="field.type === 'table'">
                            <div class="border border-slate-200 rounded-xl overflow-hidden">
                                <div class="overflow-x-auto">
                                    <table class="w-full text-xs text-right">
                                        <thead class="bg-slate-50 border-b border-slate-200">
                                            <tr>
                                                <template x-for="col in (field.columns || [])" :key="col.key">
                                                    <th class="px-2.5 py-2 font-bold text-slate-700" x-text="col.label"></th>
                                                </template>
                                                <th class="w-10"></th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-slate-100">
                                            <template x-for="(row, rIdx) in (tableRows[field.key] || [])" :key="rIdx">
                                                <tr>
                                                    <template x-for="col in (field.columns || [])" :key="col.key">
                                                        <td class="p-1.5">
                                                            <template x-if="col.type === 'select'">
                                                                <select :name="`data[${field.key}][${rIdx}][${col.key}]`" x-model="row[col.key]" class="w-full px-2 py-1 rounded border border-slate-300 bg-white">
                                                                    <option value="">--</option>
                                                                    <template x-for="o in (col.options || [])" :key="o">
                                                                        <option :value="o" x-text="o"></option>
                                                                    </template>
                                                                </select>
                                                            </template>
                                                            <template x-if="col.type !== 'select'">
                                                                <input :type="col.type === 'date' ? 'date' : 'text'" :name="`data[${field.key}][${rIdx}][${col.key}]`" x-model="row[col.key]" class="w-full px-2 py-1 rounded border border-slate-300">
                                                            </template>
                                                        </td>
                                                    </template>
                                                    <td class="p-1.5 text-center">
                                                        <button type="button" @click="removeTableRow(field.key, rIdx)" class="text-red-500 font-bold">✕</button>
                                                    </td>
                                                </tr>
                                            </template>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="p-2 bg-slate-50 border-t border-slate-200">
                                    <button type="button" @click="addTableRow(field.key, field.columns)" class="px-3 py-1 rounded-lg bg-white border border-slate-300 text-[#0E4DA4] font-bold">
                                        + {{ __('إضافة صف') }}
                                    </button>
                                </div>
                            </div>
                        </template>

                        <template x-if="!['textarea', 'select', 'checkbox-group', 'risk-matrix', 'table'].includes(field.type)">
                            <input :type="field.type === 'date' ? 'date' : (field.type === 'number' ? 'number' : 'text')" :name="`data[${field.key}]`" :required="field.required" class="w-full px-3 py-1.5 rounded-lg border border-slate-300 outline-none focus:border-[#0E4DA4]">
                        </template>
                    </div>
                </template>
            </div>

            <!-- Digital Signature Pad -->
            <div class="space-y-1.5">
                <div class="flex items-center justify-between">
                    <label class="font-bold text-slate-700">{{ __('التوقيع الرقمي للمسؤول') }}</label>
                    <button type="button" onclick="const c=document.getElementById('isoSigCanvas'); c.getContext('2d').clearRect(0,0,c.width,c.height);" class="text-[11px] text-slate-500 hover:text-red-600 font-bold">{{ __('مسح التوقيع') }}</button>
                </div>
                <canvas id="isoSigCanvas" width="420" height="100"
                        class="border border-slate-300 rounded-lg bg-slate-50 cursor-crosshair touch-none max-w-full"
                        onpointerdown="this.drawing=true; const r=this.getBoundingClientRect(); const ctx=this.getContext('2d'); ctx.beginPath(); ctx.moveTo(event.clientX-r.left, event.clientY-r.top);"
                        onpointermove="if(!this.drawing)return; const r=this.getBoundingClientRect(); const ctx=this.getContext('2d'); ctx.lineWidth=2; ctx.strokeStyle='#0E4DA4'; ctx.lineTo(event.clientX-r.left, event.clientY-r.top); ctx.stroke();"
                        onpointerup="this.drawing=false"
                        onpointerleave="this.drawing=false"></canvas>
                <input type="hidden" name="signature_data" id="isoSignatureInput">
            </div>

            <div class="flex justify-end gap-2">
                <button type="button" @click="activeTemplate = null" class="px-4 py-2 rounded-lg border border-slate-200 text-slate-600 font-bold">{{ __('إلغاء') }}</button>
                <button type="submit" class="px-6 py-2 rounded-lg bg-[#006837] hover:bg-[#00522c] text-white font-bold transition">{{ __('حفظ واعتماد السجل') }}</button>
            </div>
        </form>
    </div>

    <!-- Form Templates Cards Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-3.5">
        @foreach($templates as $tpl)
            <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-2xs flex flex-col justify-between space-y-3 hover:border-[#0E4DA4] transition">
                <div class="space-y-1.5">
                    <div class="flex items-center justify-between gap-2">
                        <span class="px-2 py-0.5 rounded bg-blue-50 text-[#0E4DA4] font-mono font-bold text-[11px]">{{ $tpl->code }}</span>
                        <span class="text-[10px] text-slate-400 font-semibold truncate">{{ $tpl->department }}</span>
                    </div>
                    <h3 class="text-xs font-extrabold text-slate-900 leading-snug">{{ $tpl->title }}</h3>
                    <p class="text-[11px] text-slate-500 line-clamp-2">{{ $tpl->description }}</p>
                </div>
                <button type="button"
                        @click="openForm(templates.find(x => x.id === {{ $tpl->id }}))"
                        class="w-full py-2 rounded-lg bg-[#0E4DA4] hover:bg-[#0a3a7d] text-white text-xs font-bold transition">
                    {{ __('تعبئة النموذج') }}
                </button>
            </div>
        @endforeach
    </div>

    <!-- Submissions Log -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-2xs overflow-hidden">
        <div class="px-4 py-3 border-b border-slate-100 flex items-center justify-between">
            <h2 class="text-sm font-extrabold text-slate-900">{{ __('سجل النماذج المعبأة والمعتمدة') }}</h2>
            <span class="text-xs text-slate-500 font-en">{{ $submissions->total() }}</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-xs text-right">
                <thead class="bg-slate-50 text-slate-600 font-bold border-b border-slate-200">
                    <tr>
                        <th class="px-4 py-2.5">{{ __('رقم السجل') }}</th>
                        <th class="px-4 py-2.5">{{ __('النموذج') }}</th>
                        <th class="px-4 py-2.5">{{ __('العميل / الربط') }}</th>
                        <th class="px-4 py-2.5">{{ __('بواسطة') }}</th>
                        <th class="px-4 py-2.5 text-center">{{ __('التاريخ') }}</th>
                        <th class="px-4 py-2.5 text-center">PDF</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($submissions as $sub)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-4 py-2.5 font-mono font-bold text-[#0E4DA4]">{{ $sub->submission_number }}</td>
                            <td class="px-4 py-2.5 font-bold text-slate-800">{{ $sub->template?->title }}</td>
                            <td class="px-4 py-2.5 text-slate-600">
                                @if($sub->customer)
                                    <a href="{{ route('customers.show', $sub->customer) }}" class="text-[#0E4DA4] font-bold hover:underline">{{ $sub->customer->name }}</a>
                                @endif
                                @if($sub->certificate)
                                    <span class="px-1.5 py-0.5 rounded bg-slate-100 text-[10px] font-mono">{{ $sub->certificate->certificate_number }}</span>
                                @endif
                                @if($sub->inspectionTask)
                                    <span class="px-1.5 py-0.5 rounded bg-blue-50 text-[#0E4DA4] text-[10px] font-mono">{{ $sub->inspectionTask->task_number }}</span>
                                @endif
                            </td>
                            <td class="px-4 py-2.5 text-slate-600">{{ $sub->submitter?->name ?? '—' }}</td>
                            <td class="px-4 py-2.5 text-center font-en">{{ $sub->submission_date?->format('Y-m-d') }}</td>
                            <td class="px-4 py-2.5 text-center">
                                <a href="{{ route('iso.submissions.pdf', $sub) }}" target="_blank" class="px-2.5 py-1 rounded border border-slate-200 text-[#0E4DA4] font-bold hover:bg-slate-100">PDF</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-slate-400">{{ __('لا توجد سجلات معبأة حتى الآن.') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($submissions->hasPages())
            <div class="p-3 border-t border-slate-100">{{ $submissions->links() }}</div>
        @endif
    </div>

</div>
@endsection
