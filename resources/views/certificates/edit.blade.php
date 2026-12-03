@extends('layouts.app')

@php
    $type = $certificate->equipment_type ?? 'crane';
    $typeTitles = [
        'crane' => [
            'ar' => 'فحص الأوناش والروافع المتنقلة',
            'en' => 'Lifting Appliances (Mobile Cranes)',
            'icon' => 'M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10',
        ],
        'accessory' => [
            'ar' => 'فحص مهمات الرفع والحبال والشكالات',
            'en' => 'Lifting Accessories (Slings)',
            'icon' => 'M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1',
        ],
        'general' => [
            'ar' => 'فحص المعدات العامة ووحدات الشحن والباليتات',
            'en' => 'General Cargo Units',
            'icon' => 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4',
        ],
    ];
    $activeMeta = $typeTitles[$type] ?? $typeTitles['crane'];
@endphp

@section('title', __('تعديل شهادة:') . ' ' . $certificate->certificate_number)

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 space-y-4">

   

    <!-- Main Edit Form -->
    <form method="POST" action="{{ route('certificates.update', $certificate) }}" id="certEditForm" enctype="multipart/form-data" class="space-y-4">
        @csrf
        @method('PUT')
        <input type="hidden" name="equipment_type" value="{{ $type }}">

        <!-- CARD 1: Meta -->
        <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-2xs space-y-3">
            <div class="flex items-center justify-between pb-2 border-b border-slate-100">
                <div class="flex items-center gap-2">
                    <span class="w-5 h-5 rounded bg-blue-50 text-[#0E4DA4] text-[11px] font-bold flex items-center justify-center">1</span>
                    <h2 class="font-bold text-slate-800 text-xs">{{ __('معلومات الشهادة والعميل وموقع الفحص') }}</h2>
                </div>
                <span class="text-[11px] text-slate-400 font-en">General Metadata</span>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-xs">
                <div>
                    <label for="certificate_number" class="block font-bold text-slate-700 mb-1">{{ __('رقم الشهادة') }}</label>
                    <input type="text" name="certificate_number" id="certificate_number" value="{{ old('certificate_number', $certificate->certificate_number) }}" required class="w-full px-2.5 py-1.5 rounded-lg border border-slate-300 font-en font-bold text-[#0E4DA4] bg-slate-50 outline-none">
                </div>

                <div>
                    <label for="order_no" class="block font-bold text-slate-700 mb-1">{{ __('رقم أمر الشغل') }}</label>
                    <input type="text" name="order_no" id="order_no" value="{{ old('order_no', $certificate->order_no) }}" class="w-full px-2.5 py-1.5 rounded-lg border border-slate-300 font-en outline-none">
                </div>

                <div>
                    <label for="customer_id" class="block font-bold text-slate-700 mb-1">{{ __('اسم العميل') }}</label>
                    <select name="customer_id" id="customer_id" required class="w-full px-2.5 py-1.5 rounded-lg border border-slate-300 bg-white outline-none">
                        @foreach($customers as $c)
                            <option value="{{ $c->id }}" {{ (old('customer_id', $certificate->customer_id) == $c->id) ? 'selected' : '' }}>
                                {{ $c->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="examination_address" class="block font-bold text-slate-700 mb-1">{{ __('موقع الفحص') }}</label>
                    <input type="text" name="examination_address" id="examination_address" value="{{ old('examination_address', $certificate->examination_address) }}" required class="w-full px-2.5 py-1.5 rounded-lg border border-slate-300 outline-none">
                </div>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-xs pt-1">
                <div>
                    <label for="thorough_examination_date" class="block font-bold text-slate-700 mb-1">{{ __('تاريخ الفحص') }}</label>
                    <input type="date" name="thorough_examination_date" id="thorough_examination_date" value="{{ old('thorough_examination_date', $certificate->thorough_examination_date?->format('Y-m-d')) }}" required class="w-full px-2.5 py-1.5 rounded-lg border border-slate-300 font-en outline-none">
                </div>

                <div>
                    <label for="next_examination_due_date" class="block font-bold text-slate-700 mb-1">{{ __('تاريخ الاستحقاق القادم') }}</label>
                    <input type="date" name="next_examination_due_date" id="next_examination_due_date" value="{{ old('next_examination_due_date', $certificate->next_examination_due_date?->format('Y-m-d')) }}" required class="w-full px-2.5 py-1.5 rounded-lg border border-slate-300 font-en outline-none">
                </div>

                <div>
                    <label for="reference_standard" class="block font-bold text-slate-700 mb-1">{{ __('المواصفة المرجعية') }}</label>
                    <input type="text" name="reference_standard" id="reference_standard" value="{{ old('reference_standard', $certificate->reference_standard) }}" required class="w-full px-2.5 py-1.5 rounded-lg border border-slate-300 font-en outline-none">
                </div>

                <div>
                    <label for="swl" class="block font-bold text-slate-700 mb-1">{{ __('الحمل الآمن (SWL)') }}</label>
                    <input type="text" name="swl" id="swl" value="{{ old('swl', $certificate->swl) }}" required class="w-full px-2.5 py-1.5 rounded-lg border border-slate-300 font-en font-bold text-[#0E4DA4] outline-none">
                </div>
            </div>
        </div>

        <!-- CARD 2: Specialized Specs -->
        <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-2xs space-y-3">
            <div class="flex items-center justify-between pb-2 border-b border-slate-100">
                <div class="flex items-center gap-2">
                    <span class="w-5 h-5 rounded bg-blue-50 text-[#0E4DA4] text-[11px] font-bold flex items-center justify-center">2</span>
                    <h2 class="font-bold text-slate-800 text-xs">{{ __('مواصفات وبيانات المعدة المفحوصة') }}</h2>
                </div>
                <span class="text-[11px] text-slate-400 font-en">Equipment Specs</span>
            </div>

            @if($type === 'crane')
                <input type="hidden" name="quantity" value="{{ old('quantity', $certificate->quantity ?: 1) }}">
                <div class="space-y-3 text-xs">
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div class="sm:col-span-2">
                            <label for="equipment_description" class="block font-bold text-slate-700 mb-1">{{ __('وصف المعدة') }}</label>
                            <input type="text" name="equipment_description" id="equipment_description" value="{{ old('equipment_description', $certificate->equipment_description) }}" required class="w-full px-2.5 py-1.5 rounded-lg border border-slate-300 font-semibold outline-none">
                        </div>
                        <div>
                            <label for="manufacturer" class="block font-bold text-slate-700 mb-1">{{ __('الشركة المصنعة') }}</label>
                            <input type="text" name="manufacturer" id="manufacturer" value="{{ old('manufacturer', $certificate->manufacturer) }}" class="w-full px-2.5 py-1.5 rounded-lg border border-slate-300 font-en outline-none">
                        </div>
                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                        <div>
                            <label for="model" class="block font-bold text-slate-700 mb-1">{{ __('الموديل (Model)') }}</label>
                            <input type="text" name="model" id="model" value="{{ old('model', $certificate->model) }}" class="w-full px-2.5 py-1.5 rounded-lg border border-slate-300 font-en outline-none">
                        </div>
                        <div>
                            <label for="capacity" class="block font-bold text-slate-700 mb-1">{{ __('السعة (Capacity)') }}</label>
                            <input type="text" name="capacity" id="capacity" value="{{ old('capacity', $certificate->capacity) }}" class="w-full px-2.5 py-1.5 rounded-lg border border-slate-300 font-en outline-none">
                        </div>
                        <div>
                            <label for="chassis_no" class="block font-bold text-slate-700 mb-1">{{ __('رقم الشاسيه / السيريال') }}</label>
                            <input type="text" name="chassis_no" id="chassis_no" value="{{ old('chassis_no', $certificate->chassis_no) }}" class="w-full px-2.5 py-1.5 rounded-lg border border-slate-300 font-en font-bold outline-none">
                        </div>
                        <div>
                            <label for="date_of_manufacture" class="block font-bold text-slate-700 mb-1">{{ __('سنة الصنع') }}</label>
                            <input type="text" name="date_of_manufacture" id="date_of_manufacture" value="{{ old('date_of_manufacture', $certificate->date_of_manufacture) }}" class="w-full px-2.5 py-1.5 rounded-lg border border-slate-300 font-en outline-none">
                        </div>
                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                        <div>
                            <label for="main_wire" class="block font-bold text-slate-700 mb-1">{{ __('قطر الواير الرئيسي') }}</label>
                            <input type="text" name="main_wire" id="main_wire" value="{{ old('main_wire', $certificate->main_wire) }}" class="w-full px-2.5 py-1.5 rounded-lg border border-slate-300 font-en outline-none">
                        </div>
                        <div>
                            <label for="hook_block" class="block font-bold text-slate-700 mb-1">{{ __('سعة الهوك الرئيسي') }}</label>
                            <input type="text" name="hook_block" id="hook_block" value="{{ old('hook_block', $certificate->hook_block) }}" class="w-full px-2.5 py-1.5 rounded-lg border border-slate-300 font-en outline-none">
                        </div>
                        <div>
                            <label for="load_test_cert_no" class="block font-bold text-slate-700 mb-1">{{ __('رقم شهادة تجربة الحمل') }}</label>
                            <input type="text" name="load_test_cert_no" id="load_test_cert_no" value="{{ old('load_test_cert_no', $certificate->load_test_cert_no) }}" class="w-full px-2.5 py-1.5 rounded-lg border border-slate-300 font-en outline-none">
                        </div>
                        <div>
                            <label for="date_of_load_test" class="block font-bold text-slate-700 mb-1">{{ __('تاريخ تجربة الحمل') }}</label>
                            <input type="date" name="date_of_load_test" id="date_of_load_test" value="{{ old('date_of_load_test', $certificate->date_of_load_test?->format('Y-m-d')) }}" class="w-full px-2.5 py-1.5 rounded-lg border border-slate-300 font-en outline-none">
                        </div>
                    </div>

                    <div>
                        <label for="test_point" class="block font-bold text-slate-700 mb-1">{{ __('مواصفات ونقطة تجربة الحمل') }}</label>
                        <input type="text" name="test_point" id="test_point" value="{{ old('test_point', $certificate->test_point) }}" class="w-full px-2.5 py-1.5 rounded-lg border border-slate-300 font-en outline-none">
                    </div>
                </div>
            @elseif($type === 'accessory')
                <div class="space-y-3 text-xs">
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div class="sm:col-span-2">
                            <label for="equipment_description" class="block font-bold text-slate-700 mb-1">{{ __('وصف المهمات') }}</label>
                            <input type="text" name="equipment_description" id="equipment_description" value="{{ old('equipment_description', $certificate->equipment_description) }}" required class="w-full px-2.5 py-1.5 rounded-lg border border-slate-300 font-semibold outline-none">
                        </div>
                        <div>
                            <label for="manufacturer" class="block font-bold text-slate-700 mb-1">{{ __('جهة التصنيع') }}</label>
                            <input type="text" name="manufacturer" id="manufacturer" value="{{ old('manufacturer', $certificate->manufacturer) }}" class="w-full px-2.5 py-1.5 rounded-lg border border-slate-300 font-en outline-none">
                        </div>
                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                        <div>
                            <label for="safety_factor" class="block font-bold text-slate-700 mb-1">{{ __('معامل الأمان') }}</label>
                            <input type="text" name="safety_factor" id="safety_factor" value="{{ old('safety_factor', $certificate->safety_factor) }}" class="w-full px-2.5 py-1.5 rounded-lg border border-slate-300 font-en font-bold text-emerald-700 outline-none">
                        </div>
                        <div>
                            <label for="length" class="block font-bold text-slate-700 mb-1">{{ __('الطول') }}</label>
                            <input type="text" name="length" id="length" value="{{ old('length', $certificate->length) }}" class="w-full px-2.5 py-1.5 rounded-lg border border-slate-300 font-en outline-none">
                        </div>
                        <div>
                            <label for="quantity" class="block font-bold text-slate-700 mb-1">{{ __('الكمية') }}</label>
                            <input type="number" name="quantity" id="quantity" value="{{ old('quantity', $certificate->quantity) }}" min="1" class="w-full px-2.5 py-1.5 rounded-lg border border-slate-300 font-en outline-none">
                        </div>
                        <div>
                            <label for="equipment_id_range" class="block font-bold text-slate-700 mb-1">{{ __('سيريال / كود المهمات') }}</label>
                            <input type="text" name="equipment_id_range" id="equipment_id_range" value="{{ old('equipment_id_range', $certificate->equipment_id_range) }}" class="w-full px-2.5 py-1.5 rounded-lg border border-slate-300 font-en font-bold text-[#0E4DA4] outline-none">
                        </div>
                    </div>
                </div>
            @else
                <div class="space-y-3 text-xs">
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div class="sm:col-span-2">
                            <label for="equipment_description" class="block font-bold text-slate-700 mb-1">{{ __('وصف المعدة') }}</label>
                            <input type="text" name="equipment_description" id="equipment_description" value="{{ old('equipment_description', $certificate->equipment_description) }}" required class="w-full px-2.5 py-1.5 rounded-lg border border-slate-300 font-semibold outline-none">
                        </div>
                        <div>
                            <label for="date_of_manufacture" class="block font-bold text-slate-700 mb-1">{{ __('سنة الصنع') }}</label>
                            <input type="text" name="date_of_manufacture" id="date_of_manufacture" value="{{ old('date_of_manufacture', $certificate->date_of_manufacture) }}" class="w-full px-2.5 py-1.5 rounded-lg border border-slate-300 font-en outline-none">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div>
                            <label for="dimensions" class="block font-bold text-slate-700 mb-1">{{ __('الأبعاد (Dimensions)') }}</label>
                            <input type="text" name="dimensions" id="dimensions" value="{{ old('dimensions', $certificate->dimensions) }}" class="w-full px-2.5 py-1.5 rounded-lg border border-slate-300 font-en outline-none">
                        </div>
                        <div>
                            <label for="quantity" class="block font-bold text-slate-700 mb-1">{{ __('الكمية') }}</label>
                            <input type="number" name="quantity" id="quantity" value="{{ old('quantity', $certificate->quantity) }}" min="1" class="w-full px-2.5 py-1.5 rounded-lg border border-slate-300 font-en outline-none">
                        </div>
                        <div>
                            <label for="equipment_id_range" class="block font-bold text-slate-700 mb-1">{{ __('ترقيم المعدات') }}</label>
                            <input type="text" name="equipment_id_range" id="equipment_id_range" value="{{ old('equipment_id_range', $certificate->equipment_id_range) }}" class="w-full px-2.5 py-1.5 rounded-lg border border-slate-300 font-en font-bold text-[#0E4DA4] outline-none">
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <!-- CARD 3: CRANE CHECKLIST (When crane) -->
        @if($type === 'crane')
            <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-2xs space-y-3">
                <div class="flex items-center justify-between pb-2 border-b border-slate-100 flex-wrap gap-2">
                    <div class="flex items-center gap-2">
                        <span class="w-5 h-5 rounded bg-blue-50 text-[#0E4DA4] text-[11px] font-bold flex items-center justify-center">3</span>
                        <h2 class="font-bold text-slate-800 text-xs">{{ __('قائمة الفحص الهندسي للونش (28 نقطة)') }}</h2>
                    </div>
                    <div class="flex items-center gap-3 flex-wrap">
                        <!-- Toggle for Include in Certificate -->
                        <label class="inline-flex items-center gap-2 cursor-pointer bg-slate-50 hover:bg-slate-100 px-2.5 py-1 rounded-md border border-slate-200 transition">
                            <input type="checkbox" name="include_checklist" value="1" {{ old('include_checklist', $certificate->include_checklist ?? true) ? 'checked' : '' }} class="rounded border-slate-300 text-[#0E4DA4] focus:ring-[#0E4DA4] w-4 h-4 cursor-pointer">
                            <span class="text-[11px] font-bold text-slate-700 select-none">🖨️ {{ __('طباعة الشيك ليست في الشهادة (صفحة 2)') }}</span>
                        </label>

                        <button type="button" onclick="markAllChecklist('Pass')" class="px-2.5 py-1 rounded-md bg-emerald-50 hover:bg-emerald-100 text-emerald-800 border border-emerald-300 text-[11px] font-bold transition flex items-center gap-1 shadow-2xs">
                            <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            <span>{{ __('تحديد الكل سليم (Pass All)') }}</span>
                        </button>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-x-4 gap-y-2 text-xs">
                    @php $items = $craneChecklist ?? []; @endphp
                    @foreach($items as $idx => $chk)
                        @php
                            $no = $chk['no'] ?? ($idx + 1);
                            $itemName = $chk['item'] ?? $chk['question'] ?? '';
                            $cat = $chk['category'] ?? 'Inspection';
                            $st = $chk['status'] ?? $chk['check'] ?? 'Pass';
                            $rm = $chk['remarks'] ?? $chk['comment'] ?? 'Good condition';
                        @endphp
                        <div class="flex items-center justify-between gap-2 py-1.5 px-2 rounded-lg bg-slate-50/70 border border-slate-200/60 hover:bg-slate-100/70 transition">
                            <div class="flex items-center gap-2 min-w-0">
                                <span class="w-5 h-5 rounded bg-white border border-slate-200 text-slate-500 font-bold text-[10px] flex items-center justify-center shrink-0 font-en">{{ $no }}</span>
                                <div class="truncate">
                                    <span class="font-semibold text-slate-800 block truncate font-en text-[11px]" title="{{ $itemName }}">{{ $itemName }}</span>
                                    <span class="text-[9px] text-slate-400 block truncate">{{ $cat }}</span>
                                </div>
                            </div>

                            <input type="hidden" name="checklist_items[{{ $idx }}][no]" value="{{ $no }}">
                            <input type="hidden" name="checklist_items[{{ $idx }}][item]" value="{{ $itemName }}">
                            <input type="hidden" name="checklist_items[{{ $idx }}][category]" value="{{ $cat }}">

                            <div class="flex items-center gap-1 shrink-0 font-en text-[10px]">
                                <label class="cursor-pointer">
                                    <input type="radio" name="checklist_items[{{ $idx }}][status]" value="Pass" {{ in_array(strtolower($st), ['pass', 'in order']) ? 'checked' : '' }} class="sr-only peer checklist-radio-pass">
                                    <span class="px-2 py-0.5 rounded border border-slate-200 text-slate-600 peer-checked:bg-[#006837] peer-checked:text-white peer-checked:border-[#006837] font-bold block transition">Pass</span>
                                </label>
                                <label class="cursor-pointer">
                                    <input type="radio" name="checklist_items[{{ $idx }}][status]" value="Fail" {{ in_array(strtolower($st), ['fail', 'defect']) ? 'checked' : '' }} class="sr-only peer">
                                    <span class="px-2 py-0.5 rounded border border-slate-200 text-slate-600 peer-checked:bg-red-600 peer-checked:text-white peer-checked:border-red-600 font-bold block transition">Fail</span>
                                </label>
                                <label class="cursor-pointer">
                                    <input type="radio" name="checklist_items[{{ $idx }}][status]" value="N/A" {{ in_array(strtolower($st), ['n/a', 'not applicable']) ? 'checked' : '' }} class="sr-only peer">
                                    <span class="px-2 py-0.5 rounded border border-slate-200 text-slate-600 peer-checked:bg-slate-600 peer-checked:text-white peer-checked:border-slate-600 font-bold block transition">N/A</span>
                                </label>
                                <input type="hidden" name="checklist_items[{{ $idx }}][remarks]" value="{{ $rm }}">
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- CARD 4: STATUTORY QUESTIONS -->
        <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-2xs space-y-3">
            <div class="flex items-center justify-between pb-2 border-b border-slate-100">
                <div class="flex items-center gap-2">
                    <span class="w-5 h-5 rounded bg-blue-50 text-[#0E4DA4] text-[11px] font-bold flex items-center justify-center">{{ $type === 'crane' ? '4' : '3' }}</span>
                    <h2 class="font-bold text-slate-800 text-xs">{{ __('أسئلة الفحص والقرار الفني') }}</h2>
                </div>
                <span class="text-[11px] text-slate-400 font-en">Statutory Findings</span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-2 text-[11px]">
                <div class="flex items-center justify-between p-2 rounded-lg bg-slate-50 border border-slate-200/80">
                    <span class="text-slate-700">{{ __('أول فحص بعد التركيب؟') }}</span>
                    <div class="flex items-center gap-2 font-en font-bold">
                        <label class="cursor-pointer"><input type="radio" name="is_first_examination_after_installation" value="1" {{ old('is_first_examination_after_installation', $certificate->is_first_examination_after_installation) ? 'checked' : '' }}> Yes</label>
                        <label class="cursor-pointer"><input type="radio" name="is_first_examination_after_installation" value="0" {{ !old('is_first_examination_after_installation', $certificate->is_first_examination_after_installation) ? 'checked' : '' }}> No</label>
                    </div>
                </div>

                <div class="flex items-center justify-between p-2 rounded-lg bg-slate-50 border border-slate-200/80">
                    <span class="text-slate-700">{{ __('الفحص خلال 6 أشهر؟') }}</span>
                    <div class="flex items-center gap-2 font-en font-bold text-[#006837]">
                        <label class="cursor-pointer"><input type="radio" name="was_examination_within_6_months" value="1" {{ old('was_examination_within_6_months', $certificate->was_examination_within_6_months) ? 'checked' : '' }}> Yes</label>
                        <label class="cursor-pointer text-slate-600"><input type="radio" name="was_examination_within_6_months" value="0" {{ !old('was_examination_within_6_months', $certificate->was_examination_within_6_months) ? 'checked' : '' }}> No</label>
                    </div>
                </div>

                <div class="flex items-center justify-between p-2 rounded-lg bg-slate-50 border border-slate-200/80">
                    <span class="text-slate-700">{{ __('تم التركيب بشكل سليم؟') }}</span>
                    <div class="flex items-center gap-2 font-en font-bold text-[#006837]">
                        <label class="cursor-pointer"><input type="radio" name="has_equipment_installed_correctly" value="1" {{ old('has_equipment_installed_correctly', $certificate->has_equipment_installed_correctly) ? 'checked' : '' }}> Yes</label>
                        <label class="cursor-pointer text-slate-600"><input type="radio" name="has_equipment_installed_correctly" value="0" {{ !old('has_equipment_installed_correctly', $certificate->has_equipment_installed_correctly) ? 'checked' : '' }}> No</label>
                    </div>
                </div>

                <div class="flex items-center justify-between p-2 rounded-lg bg-slate-50 border border-slate-200/80">
                    <span class="text-slate-700">{{ __('الفحص خلال 12 شهر؟') }}</span>
                    <div class="flex items-center gap-2 font-en font-bold">
                        <label class="cursor-pointer"><input type="radio" name="was_examination_within_12_months" value="1" {{ old('was_examination_within_12_months', $certificate->was_examination_within_12_months) ? 'checked' : '' }}> Yes</label>
                        <label class="cursor-pointer"><input type="radio" name="was_examination_within_12_months" value="0" {{ !old('was_examination_within_12_months', $certificate->was_examination_within_12_months) ? 'checked' : '' }}> No</label>
                    </div>
                </div>

                <div class="flex items-center justify-between p-2 rounded-lg bg-slate-50 border border-slate-200/80">
                    <span class="text-slate-700">{{ __('وفق مخطط الفحص؟') }}</span>
                    <div class="flex items-center gap-2 font-en font-bold text-[#006837]">
                        <label class="cursor-pointer"><input type="radio" name="in_accordance_with_scheme" value="1" {{ old('in_accordance_with_scheme', $certificate->in_accordance_with_scheme) ? 'checked' : '' }}> Yes</label>
                        <label class="cursor-pointer text-slate-600"><input type="radio" name="in_accordance_with_scheme" value="0" {{ !old('in_accordance_with_scheme', $certificate->in_accordance_with_scheme) ? 'checked' : '' }}> No</label>
                    </div>
                </div>

                <div class="flex items-center justify-between p-2 rounded-lg bg-slate-50 border border-slate-200/80">
                    <span class="text-slate-700">{{ __('بعد ظروف استثنائية؟') }}</span>
                    <div class="flex items-center gap-2 font-en font-bold">
                        <label class="cursor-pointer"><input type="radio" name="after_exceptional_circumstances" value="1" {{ old('after_exceptional_circumstances', $certificate->after_exceptional_circumstances) ? 'checked' : '' }}> Yes</label>
                        <label class="cursor-pointer"><input type="radio" name="after_exceptional_circumstances" value="0" {{ !old('after_exceptional_circumstances', $certificate->after_exceptional_circumstances) ? 'checked' : '' }}> No</label>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs pt-1">
                <div>
                    <label for="defect_identification" class="block font-bold text-slate-700 mb-1">{{ __('الأجزاء المعيبة') }}</label>
                    <input type="text" name="defect_identification" id="defect_identification" value="{{ old('defect_identification', $certificate->defect_identification) }}" class="w-full px-2.5 py-1.5 rounded-lg border border-slate-300 font-en outline-none">
                </div>

                <div>
                    <label for="repair_particulars" class="block font-bold text-slate-700 mb-1">{{ __('الإصلاحات المطلوبة') }}</label>
                    <input type="text" name="repair_particulars" id="repair_particulars" value="{{ old('repair_particulars', $certificate->repair_particulars) }}" class="w-full px-2.5 py-1.5 rounded-lg border border-slate-300 font-en outline-none">
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">{{ __('هل العيب يشكل خطورة على العمليات؟') }}</label>
                    <div class="flex items-center gap-3 h-8 px-2 rounded-lg bg-slate-50 border border-slate-200 font-en text-[11px] font-bold">
                        <label class="cursor-pointer text-red-600"><input type="radio" name="is_defect_danger_to_process" value="1" {{ old('is_defect_danger_to_process', $certificate->is_defect_danger_to_process) ? 'checked' : '' }}> Yes</label>
                        <label class="cursor-pointer text-[#006837]"><input type="radio" name="is_defect_danger_to_process" value="0" {{ !old('is_defect_danger_to_process', $certificate->is_defect_danger_to_process) ? 'checked' : '' }}> No</label>
                    </div>
                </div>
            </div>

            <div class="text-xs">
                <label for="tests_carried_out" class="block font-bold text-slate-700 mb-1">{{ __('تفاصيل الفحوصات والاختبارات المنفذة') }}</label>
                <input type="text" name="tests_carried_out" id="tests_carried_out" value="{{ old('tests_carried_out', $certificate->tests_carried_out) }}" required class="w-full px-2.5 py-1.5 rounded-lg border border-slate-300 focus:border-[#0E4DA4] font-en outline-none">
            </div>

            <div class="p-3 rounded-lg border border-emerald-300 bg-emerald-50/50 flex items-center justify-between">
                <div>
                    <span class="block font-bold text-slate-900 text-xs">{{ __('هل المعدة آمنة تماماً للتشغيل؟ (Safe to Operate)') }}</span>
                </div>
                <div class="flex items-center gap-2 font-en text-xs font-bold">
                    <label class="cursor-pointer px-3 py-1.5 rounded-lg bg-white border border-emerald-300 text-[#006837] shadow-2xs">
                        <input type="radio" name="is_safe_to_operate" value="1" {{ old('is_safe_to_operate', $certificate->is_safe_to_operate) ? 'checked' : '' }}>
                        <span>{{ __('YES (آمنة)') }}</span>
                    </label>
                    <label class="cursor-pointer px-3 py-1.5 rounded-lg bg-white border border-red-300 text-red-600 shadow-2xs">
                        <input type="radio" name="is_safe_to_operate" value="0" {{ !old('is_safe_to_operate', $certificate->is_safe_to_operate) ? 'checked' : '' }}>
                        <span>{{ __('NO (غير آمنة)') }}</span>
                    </label>
                </div>
            </div>
        </div>

        <!-- CARD 4.5: EQUIPMENT PHOTOS UPLOAD & PRINT OPTIONS -->
        <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-2xs space-y-3"
             x-data="{
                previews: [],
                photoError: '',
                validateFiles(e) {
                    this.photoError = '';
                    this.previews = [];
                    const files = Array.from(e.target.files || []);
                    if (files.length > 10) {
                        this.photoError = '{{ __('الحد الأقصى المسموح به هو 10 صور فقط.') }}';
                        e.target.value = '';
                        return;
                    }
                    const allowed = ['image/jpeg', 'image/png', 'image/jpg', 'image/webp'];
                    for (const file of files) {
                        if (!allowed.includes(file.type)) {
                            this.photoError = '{{ __('يُسمح فقط برفع صور بصيغة JPG أو PNG أو WEBP.') }}';
                            e.target.value = '';
                            this.previews = [];
                            return;
                        }
                        if (file.size > 4 * 1024 * 1024) {
                            this.photoError = '{{ __('حجم كل صورة يجب ألا يتجاوز 4 ميجابايت.') }}';
                            e.target.value = '';
                            this.previews = [];
                            return;
                        }
                        this.previews.push({ name: file.name, url: URL.createObjectURL(file) });
                    }
                }
             }">
            <div class="flex items-center justify-between pb-2 border-b border-slate-100 flex-wrap gap-2">
                <div class="flex items-center gap-2">
                    <h2 class="font-bold text-slate-800 text-xs">{{ __('صور المعدة الميدانية (اختياري - حتى 10 صور)') }}</h2>
                </div>
                <span class="text-[10px] text-slate-400 font-en">JPG, PNG, WEBP &bull; Max 4MB/photo</span>
            </div>

            @if(!empty($certificate->equipment_photos))
                <div class="grid grid-cols-3 sm:grid-cols-6 gap-2 pb-2">
                    @foreach($certificate->equipment_photos as $photoPath)
                        <label class="relative border border-slate-200 rounded-lg p-1 bg-slate-50 text-center cursor-pointer group">
                            <img src="{{ asset(ltrim($photoPath, '/')) }}" class="w-full h-16 object-cover rounded">
                            <span class="mt-1 inline-flex items-center gap-1 text-[10px] text-red-600 font-bold">
                                <input type="checkbox" name="remove_photos[]" value="{{ $photoPath }}" class="rounded border-slate-300 text-red-600 w-3 h-3">
                                {{ __('حذف') }}
                            </span>
                        </label>
                    @endforeach
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 items-start text-xs">
                <div>
                    <label for="equipment_photos" class="block font-bold text-slate-700 mb-1.5">{{ __('إضافة صور جديدة للمعدة:') }}</label>
                    <input type="file" name="equipment_photos[]" id="equipment_photos" multiple accept="image/jpeg,image/png,image/jpg,image/webp"
                           @change="validateFiles($event)"
                           class="w-full text-xs text-slate-600 file:me-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-blue-50 file:text-[#0E4DA4] hover:file:bg-blue-100 border border-slate-200 rounded-lg p-1.5 cursor-pointer">
                    <p x-show="photoError" x-text="photoError" class="text-red-600 font-bold text-[11px] mt-1"></p>
                    @error('equipment_photos') <p class="text-red-600 font-bold text-[11px] mt-1">{{ $message }}</p> @enderror
                    @error('equipment_photos.*') <p class="text-red-600 font-bold text-[11px] mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="space-y-2 bg-slate-50 p-3 rounded-lg border border-slate-200/80">
                    <span class="block text-[11px] font-bold text-slate-500 mb-1">{{ __('خيارات الطباعة (الافتراضي: لا تُطبع):') }}</span>
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="print_photos_in_certificate" value="1" {{ old('print_photos_in_certificate', $certificate->print_photos_in_certificate) ? 'checked' : '' }}
                               class="rounded border-slate-300 text-[#0E4DA4] focus:ring-[#0E4DA4] w-4 h-4 cursor-pointer">
                        <span class="text-xs font-bold text-slate-700">{{ __('طباعة صور المعدة داخل الشهادة') }}</span>
                    </label>
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="print_photos_in_invoice" value="1" {{ old('print_photos_in_invoice', $certificate->print_photos_in_invoice) ? 'checked' : '' }}
                               class="rounded border-slate-300 text-[#006837] focus:ring-[#006837] w-4 h-4 cursor-pointer">
                        <span class="text-xs font-bold text-slate-700">{{ __('طباعة صور المعدة في الفاتورة المرتبطة') }}</span>
                    </label>
                </div>
            </div>

            <div x-show="previews.length > 0" class="grid grid-cols-3 sm:grid-cols-6 gap-2 pt-2">
                <template x-for="(img, idx) in previews" :key="idx">
                    <div class="border border-slate-200 rounded-lg p-1 bg-slate-50 text-center">
                        <img :src="img.url" class="w-full h-16 object-cover rounded">
                        <span x-text="img.name" class="block text-[9px] text-slate-500 truncate mt-0.5"></span>
                    </div>
                </template>
            </div>
        </div>

        <!-- CARD 5: SIGNATURES -->
        <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-2xs">
            <div class="grid grid-cols-1 sm:grid-cols-4 gap-3 text-xs items-end">
                <div x-data="{
                    customInspector: {{ (old('issuer_name', $certificate->issuer_name) && $inspectors->where('name', old('issuer_name', $certificate->issuer_name))->isEmpty()) ? 'true' : 'false' }},
                    onInspectorChange(e) {
                        const val = e.target.value;
                        if (val === 'custom') {
                            this.customInspector = true;
                            document.getElementById('issuer_name').value = '';
                            document.getElementById('inspector_id_input').value = '';
                            $nextTick(() => document.getElementById('issuer_name').focus());
                        } else if (val) {
                            this.customInspector = false;
                            const opt = e.target.selectedOptions[0];
                            document.getElementById('issuer_name').value = opt.dataset.name;
                            document.getElementById('inspector_id_input').value = val;
                        } else {
                            this.customInspector = false;
                            document.getElementById('issuer_name').value = '{{ $certificate->issuer_name }}';
                            document.getElementById('inspector_id_input').value = '';
                        }
                    }
                }">
                    <div class="flex items-center justify-between mb-1">
                        <label for="inspector_select" class="block font-bold text-slate-700 text-xs">
                            {{ __('مهندس الفحص (Inspector)') }} <span class="text-red-500">*</span>
                        </label>
                        <button type="button" class="text-[10.5px] text-[#0E4DA4] hover:underline font-bold cursor-pointer" @click="customInspector = !customInspector">
                            <span x-show="!customInspector">{{ __('+ شخص آخر قام بالفحص') }}</span>
                            <span x-show="customInspector">{{ __('الرجوع لقائمة المفتشين') }}</span>
                        </button>
                    </div>

                    <input type="hidden" name="inspector_id" id="inspector_id_input" value="{{ old('inspector_id', $certificate->inspector_id) }}">

                    <div x-show="!customInspector">
                        <select id="inspector_select" @change="onInspectorChange($event)" class="w-full px-2.5 py-1.5 rounded-lg border border-slate-300 bg-white font-en text-xs outline-none">
                            <option value="">{{ $certificate->issuer_name }}</option>
                            @foreach($inspectors as $insp)
                                <option value="{{ $insp->id }}" data-name="{{ $insp->name }}" {{ (old('inspector_id', $certificate->inspector_id) == $insp->id || old('issuer_name', $certificate->issuer_name) === $insp->name) ? 'selected' : '' }}>
                                    {{ $insp->name }}
                                </option>
                            @endforeach
                            <option value="custom">&#9998; {{ __('+ شخص آخر (إدخال يدوي)') }}</option>
                        </select>
                    </div>

                    <div :class="customInspector ? 'mt-1' : 'hidden'">
                        <input type="text" name="issuer_name" id="issuer_name" value="{{ old('issuer_name', $certificate->issuer_name) }}" required placeholder="{{ __('اسم مهندس الفحص...') }}" class="w-full px-2.5 py-1.5 rounded-lg border border-amber-300 bg-amber-50/50 font-en text-xs outline-none">
                    </div>
                </div>

                <div>
                    <label for="authenticator_name" class="block font-bold text-slate-700 mb-1">{{ __('معتمد الشهادة') }}</label>
                    <input type="text" name="authenticator_name" id="authenticator_name" value="{{ old('authenticator_name', $certificate->authenticator_name) }}" required class="w-full px-2.5 py-1.5 rounded-lg border border-slate-300 font-en outline-none">
                </div>

                <div>
                    <label for="status" class="block font-bold text-slate-700 mb-1">{{ __('حالة الشهادة') }}</label>
                    <select name="status" id="status" class="w-full px-2.5 py-1.5 rounded-lg border border-slate-300 bg-white outline-none">
                        <option value="issued" {{ old('status', $certificate->status) === 'issued' ? 'selected' : '' }}>{{ __('معتمدة ومصدرة (Issued)') }}</option>
                        <option value="draft" {{ old('status', $certificate->status) === 'draft' ? 'selected' : '' }}>{{ __('مسودة للمراجعة (Draft)') }}</option>
                        <option value="revoked" {{ old('status', $certificate->status) === 'revoked' ? 'selected' : '' }}>{{ __('ملغاة (Revoked)') }}</option>
                    </select>
                </div>

                <div class="flex items-center justify-end gap-2">
                    <a href="{{ route('certificates.show', $certificate) }}" class="px-3.5 py-1.5 rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-50 font-semibold transition">
                        {{ __('إلغاء') }}
                    </a>
                    <button type="submit" class="px-5 py-1.5 rounded-lg bg-[#0E4DA4] hover:bg-[#0a3a7d] text-white font-bold shadow-xs transition flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        <span>{{ __('حفظ التعديلات') }}</span>
                    </button>
                </div>
            </div>
        </div>

    </form>
</div>

@push('scripts')
<script>
    function markAllChecklist(status) {
        const radios = document.querySelectorAll('.checklist-radio-pass');
        radios.forEach(r => {
            r.checked = true;
        });
    }
</script>
@endpush
@endsection
