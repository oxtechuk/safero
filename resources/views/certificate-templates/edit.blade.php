@extends('layouts.app')

@section('title', 'تعديل قالب فحص - ' . $certificateTemplate->name)

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 space-y-4" 
     x-data="certificateStudio({
        type: '{{ old('equipment_type', $certificateTemplate->equipment_type) }}',
        specs: {{ json_encode(old('custom_specifications', $certificateTemplate->custom_specifications ?: [])) }},
        checklist: {{ json_encode(old('checklist_items', $certificateTemplate->checklist_items ?: [])) }},
        hiddenFields: {{ json_encode(old('hidden_fields', $certificateTemplate->hidden_fields)) }}
     })">

    <!-- Top Breadcrumb & Actions Bar -->
    <div class="flex items-center justify-between flex-wrap gap-2.5 pb-2 border-b border-slate-200">
        <div class="flex items-center gap-2">
            <a href="{{ route('certificate-templates.index') }}" class="p-1.5 rounded-lg border border-slate-200 hover:bg-slate-100 text-slate-600 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
            </a>
            <div>
                <h1 class="text-sm sm:text-base font-bold text-slate-900 leading-tight">{{ __('تعديل') }}: {{ $certificateTemplate->name }}</h1>
                <p class="text-[11px] text-slate-500 hidden sm:block">{{ __('عدل مواصفات المعدة وأدوات الفحص وبنود الـ Checklist في هذا القالب') }}</p>
            </div>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('certificate-templates.index') }}" class="px-3 py-1.5 rounded-lg border border-slate-200 hover:bg-slate-100 text-slate-700 text-xs font-semibold transition">
                {{ __('إلغاء') }}
            </a>
            <a href="{{ route('certificates.create', ['type' => $certificateTemplate->equipment_type, 'template_id' => $certificateTemplate->id]) }}" 
               class="px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition flex items-center gap-1 shadow-2xs">
                <span>{{ __('استخدام القالب') }}</span>
            </a>
            <button type="submit" form="studioForm" class="px-3.5 py-1.5 rounded-lg bg-[#0E4DA4] hover:bg-[#0a3a7d] text-white text-xs font-bold transition flex items-center gap-1 shadow-2xs">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                <span>{{ __('حفظ التعديلات') }}</span>
            </button>
        </div>
    </div>

    @if ($errors->any())
        <div class="p-3 bg-red-50 border border-red-200 rounded-xl text-xs text-red-700 space-y-1">
            <strong class="block font-bold">{{ __('يرجى تصحيح الأخطاء التالية:') }}</strong>
            <ul class="list-disc list-inside space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('certificate-templates.update', $certificateTemplate) }}" id="studioForm" class="space-y-4">
        @csrf
        @method('PUT')

        <!-- CARD 1: Template Identity -->
        <div class="bg-white rounded-xl border border-slate-200 p-4 sm:p-5 shadow-2xs space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <div class="flex items-center gap-2">
                    <span class="w-6 h-6 rounded-lg bg-slate-100 text-slate-700 text-xs font-bold flex items-center justify-center">1</span>
                    <h2 class="font-bold text-slate-800 text-xs sm:text-sm">{{ __('بيانات وهوية القالب (Template Identity)') }}</h2>
                </div>
                <span class="text-[11px] text-slate-400 font-en">Basic Properties</span>
            </div>

            <!-- Hidden input for equipment_type to preserve compatibility without displaying the bulky category cards -->
            <input type="hidden" name="equipment_type" :value="type">
            <template x-for="(visible, key) in fields" :key="key">
                <template x-if="!visible">
                    <input type="hidden" name="hidden_fields[]" :value="key">
                </template>
            </template>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">
                <div class="sm:col-span-2">
                    <label for="name" class="block font-bold text-slate-700 mb-1">
                        {{ __('اسم القالب (Template Name)') }} <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="name" id="name" value="{{ old('name', $certificateTemplate->name) }}" required 
                           class="w-full px-3 py-2 rounded-xl border border-slate-300 focus:border-[#0E4DA4] focus:ring-1 focus:ring-[#0E4DA4] outline-none font-semibold text-slate-800 text-xs">
                </div>

                <div>
                    <label for="code" class="block font-bold text-slate-700 mb-1">
                        {{ __('كود القالب الاختياري (Template Code)') }}
                    </label>
                    <input type="text" name="code" id="code" value="{{ old('code', $certificateTemplate->code) }}" 
                           class="w-full px-3 py-2 rounded-xl border border-slate-300 focus:border-[#0E4DA4] focus:ring-1 focus:ring-[#0E4DA4] font-mono outline-none text-xs">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">
                <div>
                    <label for="validity_months" class="block font-bold text-slate-700 mb-1">
                        {{ __('دورة الصلاحية الافتراضية (الفحص القادم)') }} <span class="text-red-500">*</span>
                    </label>
                    <select name="validity_months" id="validity_months" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white outline-none font-bold text-slate-800 text-xs">
                        <option value="6" {{ old('validity_months', $certificateTemplate->validity_months) == 6 ? 'selected' : '' }}>{{ __('كل 6 أشهر (نصف سنوي)') }}</option>
                        <option value="12" {{ old('validity_months', $certificateTemplate->validity_months) == 12 ? 'selected' : '' }}>{{ __('كل 12 شهراً (سنوي)') }}</option>
                        <option value="3" {{ old('validity_months', $certificateTemplate->validity_months) == 3 ? 'selected' : '' }}>{{ __('كل 3 أشهر (ربع سنوي)') }}</option>
                        <option value="24" {{ old('validity_months', $certificateTemplate->validity_months) == 24 ? 'selected' : '' }}>{{ __('كل 24 شهراً (سنتين)') }}</option>
                    </select>
                </div>

                <div class="flex items-center gap-3 pt-2 sm:pt-6">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $certificateTemplate->is_active) ? 'checked' : '' }} class="w-4 h-4 rounded text-[#0E4DA4] focus:ring-0">
                        <span class="font-bold text-slate-700 text-xs">{{ __('تفعيل القالب في الاستوديو') }}</span>
                    </label>
                </div>

                <div class="flex items-center gap-3 pt-2 sm:pt-6">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="is_default" value="1" {{ old('is_default', $certificateTemplate->is_default) ? 'checked' : '' }} class="w-4 h-4 rounded text-[#0E4DA4] focus:ring-0">
                        <span class="font-bold text-slate-700 text-xs">{{ __('تعيين كقالب افتراضي') }}</span>
                    </label>
                </div>
            </div>
        </div>

        <!-- CARD 2: Flexible Equipment Specifications & Custom Fields -->
        <div class="bg-white rounded-xl border border-slate-200 p-4 sm:p-5 shadow-2xs space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100 flex-wrap gap-2">
                <div class="flex items-center gap-2">
                    <span class="w-6 h-6 rounded-lg bg-slate-100 text-slate-700 text-xs font-bold flex items-center justify-center">2</span>
                    <div>
                        <h2 class="font-bold text-slate-800 text-xs sm:text-sm">{{ __('المواصفات الفنية للمعدة (Equipment Specifications)') }}</h2>
                        <p class="text-[11px] text-slate-500">{{ __('يمكنك تعديل أي قيمة، إخفاء/حذف الحقول غير المرغوبة، أو إضافة مواصفات مخصصة بحرية تامة') }}</p>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <button type="button" @click="addCustomField()" 
                            class="px-2.5 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition flex items-center gap-1 border border-slate-200">
                        <svg class="w-3.5 h-3.5 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        <span>{{ __('+ إضافة حقل مواصفة') }}</span>
                    </button>
                    <button type="button" @click="showAllFields = !showAllFields" 
                            class="px-2.5 py-1.5 rounded-lg text-slate-500 hover:text-slate-800 text-[11px] font-semibold transition"
                            x-text="showAllFields ? '{{ __('إخفاء الحقول غير النشطة') }}' : '{{ __('عرض جميع الحقول') }}'">
                    </button>
                </div>
            </div>

            <div class="space-y-3 text-xs">
                <div>
                    <label for="equipment_description" class="block font-bold text-slate-700 mb-1">
                        {{ __('وصف المعدة (Equipment Description)') }}
                    </label>
                    <textarea name="equipment_description" id="equipment_description" rows="2"
                              class="w-full px-3 py-2 rounded-xl border border-slate-300 focus:border-[#0E4DA4] focus:ring-1 focus:ring-[#0E4DA4] outline-none font-semibold text-slate-800 text-xs">{{ old('equipment_description', $certificateTemplate->equipment_description) }}</textarea>
                </div>

                <!-- Grid of Standard Specifications with Individual Visibility and Customization -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                    <!-- SWL -->
                    <div x-show="fields.swl || showAllFields" class="p-2.5 rounded-xl border border-slate-200 bg-slate-50/50 relative group">
                        <div class="flex items-center justify-between mb-1">
                            <label for="swl" class="font-bold text-slate-700">{{ __('الحمل الآمن (SWL)') }}</label>
                            <button type="button" @click="removeField('swl')" class="text-slate-400 hover:text-red-500 text-[10px] cursor-pointer" title="{{ __('حذف من الجدول') }}">✕</button>
                        </div>
                        <input type="text" name="swl" id="swl" value="{{ old('swl', $certificateTemplate->swl) }}"
                               class="w-full px-2.5 py-1.5 rounded-lg border border-slate-300 bg-white focus:border-[#0E4DA4] font-bold text-slate-800 outline-none text-xs">
                    </div>

                    <!-- Reference Standard -->
                    <div x-show="fields.reference_standard || showAllFields" class="p-2.5 rounded-xl border border-slate-200 bg-slate-50/50 relative group">
                        <div class="flex items-center justify-between mb-1">
                            <label for="reference_standard" class="font-bold text-slate-700">{{ __('المواصفة المرجعية') }}</label>
                            <button type="button" @click="removeField('reference_standard')" class="text-slate-400 hover:text-red-500 text-[10px] cursor-pointer" title="{{ __('حذف من الجدول') }}">✕</button>
                        </div>
                        <input type="text" name="reference_standard" id="reference_standard" value="{{ old('reference_standard', $certificateTemplate->reference_standard) }}"
                               class="w-full px-2.5 py-1.5 rounded-lg border border-slate-300 bg-white focus:border-[#0E4DA4] font-en outline-none text-xs">
                    </div>

                    <!-- Safety Factor -->
                    <div x-show="fields.safety_factor || showAllFields" class="p-2.5 rounded-xl border border-slate-200 bg-slate-50/50 relative group">
                        <div class="flex items-center justify-between mb-1">
                            <label for="safety_factor" class="font-bold text-slate-700">{{ __('معامل الأمان') }}</label>
                            <button type="button" @click="removeField('safety_factor')" class="text-slate-400 hover:text-red-500 text-[10px] cursor-pointer" title="{{ __('حذف من الجدول') }}">✕</button>
                        </div>
                        <input type="text" name="safety_factor" id="safety_factor" value="{{ old('safety_factor', $certificateTemplate->safety_factor) }}"
                               class="w-full px-2.5 py-1.5 rounded-lg border border-slate-300 bg-white focus:border-[#0E4DA4] font-en outline-none text-xs">
                    </div>

                    <!-- Capacity -->
                    <div x-show="fields.capacity || showAllFields" class="p-2.5 rounded-xl border border-slate-200 bg-slate-50/50 relative group">
                        <div class="flex items-center justify-between mb-1">
                            <label for="capacity" class="font-bold text-slate-700">{{ __('السعة / القدرة') }}</label>
                            <button type="button" @click="removeField('capacity')" class="text-slate-400 hover:text-red-500 text-[10px] cursor-pointer" title="{{ __('حذف من الجدول') }}">✕</button>
                        </div>
                        <input type="text" name="capacity" id="capacity" value="{{ old('capacity', $certificateTemplate->capacity) }}"
                               class="w-full px-2.5 py-1.5 rounded-lg border border-slate-300 bg-white focus:border-[#0E4DA4] font-en outline-none text-xs">
                    </div>

                    <!-- Manufacturer -->
                    <div x-show="fields.manufacturer || showAllFields" class="p-2.5 rounded-xl border border-slate-200 bg-slate-50/50 relative group">
                        <div class="flex items-center justify-between mb-1">
                            <label for="manufacturer" class="font-bold text-slate-700">{{ __('الشركة المصنعة') }}</label>
                            <button type="button" @click="removeField('manufacturer')" class="text-slate-400 hover:text-red-500 text-[10px] cursor-pointer" title="{{ __('حذف من الجدول') }}">✕</button>
                        </div>
                        <input type="text" name="manufacturer" id="manufacturer" value="{{ old('manufacturer', $certificateTemplate->manufacturer) }}"
                               class="w-full px-2.5 py-1.5 rounded-lg border border-slate-300 bg-white focus:border-[#0E4DA4] font-en outline-none text-xs">
                    </div>

                    <!-- Model -->
                    <div x-show="fields.model || showAllFields" class="p-2.5 rounded-xl border border-slate-200 bg-slate-50/50 relative group">
                        <div class="flex items-center justify-between mb-1">
                            <label for="model" class="font-bold text-slate-700">{{ __('الموديل (Model)') }}</label>
                            <button type="button" @click="removeField('model')" class="text-slate-400 hover:text-red-500 text-[10px] cursor-pointer" title="{{ __('حذف من الجدول') }}">✕</button>
                        </div>
                        <input type="text" name="model" id="model" value="{{ old('model', $certificateTemplate->model) }}"
                               class="w-full px-2.5 py-1.5 rounded-lg border border-slate-300 bg-white focus:border-[#0E4DA4] font-en outline-none text-xs">
                    </div>

                    <!-- Dimensions -->
                    <div x-show="fields.dimensions || showAllFields" class="p-2.5 rounded-xl border border-slate-200 bg-slate-50/50 relative group">
                        <div class="flex items-center justify-between mb-1">
                            <label for="dimensions" class="font-bold text-slate-700">{{ __('الأبعاد / القطر') }}</label>
                            <button type="button" @click="removeField('dimensions')" class="text-slate-400 hover:text-red-500 text-[10px] cursor-pointer" title="{{ __('حذف من الجدول') }}">✕</button>
                        </div>
                        <input type="text" name="dimensions" id="dimensions" value="{{ old('dimensions', $certificateTemplate->dimensions) }}"
                               class="w-full px-2.5 py-1.5 rounded-lg border border-slate-300 bg-white focus:border-[#0E4DA4] font-en outline-none text-xs">
                    </div>

                    <!-- Length -->
                    <div x-show="fields.length || showAllFields" class="p-2.5 rounded-xl border border-slate-200 bg-slate-50/50 relative group">
                        <div class="flex items-center justify-between mb-1">
                            <label for="length" class="font-bold text-slate-700">{{ __('الطول الفعال') }}</label>
                            <button type="button" @click="removeField('length')" class="text-slate-400 hover:text-red-500 text-[10px] cursor-pointer" title="{{ __('حذف من الجدول') }}">✕</button>
                        </div>
                        <input type="text" name="length" id="length" value="{{ old('length', $certificateTemplate->length) }}"
                               class="w-full px-2.5 py-1.5 rounded-lg border border-slate-300 bg-white focus:border-[#0E4DA4] font-en outline-none text-xs">
                    </div>
                </div>

                <!-- Custom Additional Fields Dynamically Added by Admin -->
                <div x-show="customFields.length > 0" class="pt-3 border-t border-slate-100 space-y-2">
                    <span class="block text-slate-600 font-bold text-xs">{{ __('مواصفات إضافية مخصصة للمعدة:') }}</span>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2.5">
                        <template x-for="(cField, cIdx) in customFields" :key="cIdx">
                            <div class="p-2.5 rounded-xl border border-slate-200 bg-white shadow-2xs space-y-1.5">
                                <div class="flex items-center justify-between gap-1">
                                    <input type="text" :name="`custom_specifications[${specs.length + cIdx}][name]`" x-model="cField.name" 
                                           placeholder="{{ __('اسم المواصفة (مثال: نوع الواير)') }}" 
                                           class="w-full font-bold text-slate-700 bg-transparent outline-none text-xs border-b border-dashed border-slate-300 pb-0.5">
                                    <input type="hidden" :name="`custom_specifications[${specs.length + cIdx}][type]`" value="spec">
                                    <button type="button" @click="removeCustomField(cIdx)" class="text-slate-400 hover:text-red-500 text-xs p-0.5" title="{{ __('حذف') }}">✕</button>
                                </div>
                                <input type="text" :name="`custom_specifications[${specs.length + cIdx}][value]`" x-model="cField.value" 
                                       placeholder="{{ __('القيمة الافتراضية') }}" 
                                       class="w-full px-2 py-1 rounded border border-slate-200 bg-slate-50 focus:bg-white text-xs outline-none">
                            </div>
                        </template>
                    </div>
                </div>
            </div>
        </div>

        <!-- CARD 3: CMS DYNAMIC CUSTOM SPECIFICATIONS & INSPECTION TOOLS -->
        <div class="bg-white rounded-xl border border-slate-200 p-4 sm:p-5 shadow-2xs space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100 flex-wrap gap-2">
                <div class="flex items-center gap-2">
                    <span class="w-6 h-6 rounded-lg bg-slate-100 text-slate-700 text-xs font-bold flex items-center justify-center">3</span>
                    <div>
                        <h2 class="font-bold text-slate-800 text-xs sm:text-sm">{{ __('أدوات ومعدات الفحص (Inspection Tools & Equipment)') }}</h2>
                        <p class="text-[11px] text-slate-500">{{ __('أجهزة القياس، اختبارات NDT، ومعايير التحقق الخاصة بالقالب') }}</p>
                    </div>
                </div>
                <button type="button" @click="addSpec()" class="px-2.5 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition flex items-center gap-1 border border-slate-200">
                    <span>{{ __('+ إضافة أداة / جهاز') }}</span>
                </button>
            </div>

            <div class="space-y-2">
                <template x-for="(spec, idx) in specs" :key="idx">
                    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2 p-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs">
                        <div class="w-full sm:w-1/3">
                            <input type="text" :name="`custom_specifications[${idx}][name]`" x-model="spec.name" 
                                   placeholder="{{ __('اسم الأداة / المعدة') }}" 
                                   class="w-full px-2.5 py-1.5 rounded-lg border border-slate-300 bg-white font-semibold text-xs">
                        </div>
                        <div class="w-full sm:w-1/4">
                            <select :name="`custom_specifications[${idx}][type]`" x-model="spec.type" class="w-full px-2.5 py-1.5 rounded-lg border border-slate-300 bg-white font-medium text-slate-700 text-xs">
                                <option value="tool">{{ __('أداة قياس (Tool)') }}</option>
                                <option value="equipment">{{ __('جهاز فحص / NDT') }}</option>
                                <option value="standard">{{ __('مواصفة / كود') }}</option>
                                <option value="safety">{{ __('نظام أمان (Safety)') }}</option>
                                <option value="compliance">{{ __('متطلب قانوني') }}</option>
                            </select>
                        </div>
                        <div class="flex-1 flex items-center gap-2">
                            <input type="text" :name="`custom_specifications[${idx}][value]`" x-model="spec.value" 
                                   placeholder="{{ __('القيمة / كود المعايرة / الرقم التسلسلي') }}" 
                                   class="w-full px-2.5 py-1.5 rounded-lg border border-slate-300 bg-white text-xs">
                            <button type="button" @click="removeSpec(idx)" class="p-1.5 rounded-lg hover:bg-red-100 text-slate-400 hover:text-red-600 transition shrink-0" title="{{ __('حذف') }}">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </div>
                    </div>
                </template>

                <div x-show="specs.length === 0" class="text-center py-5 border border-dashed border-slate-200 rounded-xl text-slate-400 text-xs">
                    {{ __('لا توجد أدوات فحص مخصصة مسجلة.') }}
                </div>
            </div>
        </div>

        <!-- CARD 4: INTERACTIVE CHECKLIST BUILDER -->
        <div class="bg-white rounded-xl border border-slate-200 p-4 sm:p-5 shadow-2xs space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100 flex-wrap gap-2">
                <div class="flex items-center gap-2">
                    <span class="w-6 h-6 rounded-lg bg-slate-100 text-slate-700 text-xs font-bold flex items-center justify-center">4</span>
                    <div>
                        <h2 class="font-bold text-slate-800 text-xs sm:text-sm">{{ __('قائمة الفحص المعتمدة للقالب (Checklist Items Manager)') }}</h2>
                        <p class="text-[11px] text-slate-500">{{ __('حدد بنود الفحص المعتمدة التي ستظهر وتُطبع في الشهادة لهذا القالب') }}</p>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <button type="button" @click="addChecklistItem()" class="px-2.5 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition flex items-center gap-1 border border-slate-200">
                        <span>{{ __('+ إضافة بند فحص') }}</span>
                    </button>
                </div>
            </div>
                    <button type="button" @click="addChecklistItem()" class="px-3 py-1.5 rounded-lg bg-blue-50 hover:bg-blue-100 text-[#0E4DA4] text-xs font-bold transition flex items-center gap-1 border border-blue-200">
                        <span>{{ __('+ إضافة بند فحص') }}</span>
                    </button>
                </div>
            </div>

            <div class="overflow-x-auto max-h-96 border border-slate-200 rounded-xl">
                <table class="w-full text-right text-xs border-collapse">
                    <thead class="bg-slate-100 text-slate-700 sticky top-0 font-bold">
                        <tr>
                            <th class="p-2.5 w-10 text-center">#</th>
                            <th class="p-2.5 w-1/4">{{ __('التصنيف (Category)') }}</th>
                            <th class="p-2.5">{{ __('بند الفحص وموضع الاختبار (Item / Question)') }}</th>
                            <th class="p-2.5 w-24 text-center">{{ __('النتيجة الافتراضية') }}</th>
                            <th class="p-2.5 w-1/4">{{ __('ملاحظات الحالة (Remarks)') }}</th>
                            <th class="p-2.5 w-10 text-center">{{ __('حذف') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        <template x-for="(item, idx) in checklist" :key="idx">
                            <tr class="hover:bg-slate-50">
                                <td class="p-2 text-center text-slate-400 font-mono" x-text="idx + 1"></td>
                                <td class="p-2">
                                    <input type="text" :name="`checklist_items[${idx}][category]`" x-model="item.category" 
                                           class="w-full px-2 py-1 rounded border border-slate-300 font-semibold text-slate-800 text-[11px]">
                                </td>
                                <td class="p-2">
                                    <input type="text" :name="`checklist_items[${idx}][question]`" x-model="item.question" 
                                           class="w-full px-2 py-1 rounded border border-slate-300 font-en font-medium text-slate-900 text-[11px]">
                                </td>
                                <td class="p-2 text-center">
                                    <select :name="`checklist_items[${idx}][status]`" x-model="item.status" class="px-2 py-1 rounded border border-slate-300 font-bold text-[11px]">
                                        <option value="Pass">{{ __('Pass (مطابق)') }}</option>
                                        <option value="Fail">{{ __('Fail (معيب)') }}</option>
                                        <option value="N/A">{{ __('N/A (غير منطبق)') }}</option>
                                    </select>
                                </td>
                                <td class="p-2">
                                    <input type="text" :name="`checklist_items[${idx}][remarks]`" x-model="item.remarks" 
                                           class="w-full px-2 py-1 rounded border border-slate-300 text-[11px]">
                                </td>
                                <td class="p-2 text-center">
                                    <button type="button" @click="removeChecklistItem(idx)" class="text-slate-400 hover:text-red-600 p-1">
                                        ✕
                                    </button>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- CARD 5: DEFAULT TESTS & REMARKS -->
        <div class="bg-white rounded-xl border border-slate-200 p-4 sm:p-5 shadow-2xs space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <div class="flex items-center gap-2">
                    <span class="w-6 h-6 rounded-lg bg-slate-100 text-slate-700 text-xs font-bold flex items-center justify-center">5</span>
                    <h2 class="font-bold text-slate-800 text-xs sm:text-sm">{{ __('نصوص الفحوصات المنفذة والملاحظات') }}</h2>
                </div>
            </div>

            <div class="space-y-3 text-xs">
                <div>
                    <label for="tests_carried_out" class="block font-bold text-slate-700 mb-1">{{ __('الفحوصات والاختبارات المنفذة الافتراضية (Tests Carried Out)') }}</label>
                    <textarea name="tests_carried_out" id="tests_carried_out" rows="2"
                              class="w-full px-3 py-2 rounded-xl border border-slate-300 focus:border-[#0E4DA4] outline-none font-en text-xs">{{ old('tests_carried_out', $certificateTemplate->tests_carried_out) }}</textarea>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label for="defect_identification" class="block font-bold text-slate-700 mb-1">{{ __('تعيين العيوب الافتراضي (Defects)') }}</label>
                        <input type="text" name="defect_identification" id="defect_identification" value="{{ old('defect_identification', $certificateTemplate->defect_identification) }}" 
                               class="w-full px-3 py-2 rounded-xl border border-slate-300 focus:border-[#0E4DA4] font-en outline-none text-xs">
                    </div>
                    <div>
                        <label for="repair_particulars" class="block font-bold text-slate-700 mb-1">{{ __('تفاصيل الإصلاحات الافتراضية (Repairs)') }}</label>
                        <input type="text" name="repair_particulars" id="repair_particulars" value="{{ old('repair_particulars', $certificateTemplate->repair_particulars) }}" 
                               class="w-full px-3 py-2 rounded-xl border border-slate-300 focus:border-[#0E4DA4] font-en outline-none text-xs">
                    </div>
                </div>

                <div>
                    <label for="notes" class="block font-bold text-slate-700 mb-1">{{ __('ملاحظات داخلية للقالب (Internal Studio Notes)') }}</label>
                    <textarea name="notes" id="notes" rows="2"
                              class="w-full px-3 py-2 rounded-xl border border-slate-300 focus:border-[#0E4DA4] outline-none text-xs">{{ old('notes', $certificateTemplate->notes) }}</textarea>
                </div>
            </div>
        </div>

        <!-- Sticky Bottom Actions -->
        <div class="sticky bottom-3 bg-white/95 backdrop-blur-md border border-slate-200 text-slate-800 p-3 rounded-xl flex items-center justify-between shadow-lg z-30">
            <div class="flex items-center gap-2 text-xs">
                <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                <span class="font-bold text-slate-700 truncate max-w-[180px] sm:max-w-none">{{ $certificateTemplate->name }}</span>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('certificate-templates.index') }}" class="px-3 py-1.5 rounded-lg border border-slate-200 hover:bg-slate-100 text-slate-600 text-xs font-semibold transition">
                    {{ __('إلغاء') }}
                </a>
                <button type="submit" class="px-4 py-1.5 rounded-lg bg-[#0E4DA4] hover:bg-[#0a3a7d] text-white text-xs font-bold transition flex items-center gap-1.5 shadow-xs">
                    <span>{{ __('حفظ التعديلات') }}</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                </button>
            </div>
        </div>

    </form>
</div>

<script>
function certificateStudio(config) {
    const rawSpecs = config.specs || [];
    // Separate custom specifications (type === 'spec') from tools/testing equipment
    const tools = [];
    const customSpecs = [];

    rawSpecs.forEach(item => {
        if (item.type === 'spec') {
            customSpecs.push(item);
        } else {
            tools.push(item);
        }
    });

    const hiddenArr = Array.isArray(config.hiddenFields) ? config.hiddenFields : null;
    const isVisible = (k, hasVal) => hiddenArr !== null ? !hiddenArr.includes(k) : hasVal;

    return {
        type: config.type || 'crane',
        specs: tools,
        customFields: customSpecs,
        showAllFields: false,
        fields: {
            swl: isVisible('swl', {{ !empty($certificateTemplate->swl) ? 'true' : 'false' }}),
            reference_standard: isVisible('reference_standard', {{ !empty($certificateTemplate->reference_standard) ? 'true' : 'false' }}),
            safety_factor: isVisible('safety_factor', {{ !empty($certificateTemplate->safety_factor) ? 'true' : 'false' }}),
            capacity: isVisible('capacity', {{ !empty($certificateTemplate->capacity) ? 'true' : 'false' }}),
            manufacturer: isVisible('manufacturer', {{ !empty($certificateTemplate->manufacturer) ? 'true' : 'false' }}),
            model: isVisible('model', {{ !empty($certificateTemplate->model) ? 'true' : 'false' }}),
            dimensions: isVisible('dimensions', {{ !empty($certificateTemplate->dimensions) ? 'true' : 'false' }}),
            length: isVisible('length', {{ !empty($certificateTemplate->length) ? 'true' : 'false' }}),
        },
        checklist: config.checklist || [],

        removeField(key) {
            this.fields[key] = false;
            const input = document.getElementById(key);
            if (input) input.value = '';
        },

        addCustomField() {
            this.customFields.push({
                name: '',
                type: 'spec',
                value: ''
            });
        },

        removeCustomField(index) {
            this.customFields.splice(index, 1);
        },

        addSpec() {
            this.specs.push({
                name: '',
                type: 'tool',
                value: ''
            });
        },

        removeSpec(index) {
            this.specs.splice(index, 1);
        },

        addChecklistItem() {
            this.checklist.push({
                category: this.type === 'crane' ? 'Crane Systems' : (this.type === 'accessory' ? 'Visual Examination' : 'General Inspection'),
                question: 'New Inspection Check Item',
                status: 'Pass',
                remarks: 'Accepted'
            });
        },

        removeChecklistItem(index) {
            this.checklist.splice(index, 1);
        }
    };
}
</script>
@endsection
