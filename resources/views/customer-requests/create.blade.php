@extends('layouts.app')

@section('title', __('تسجيل طلب عميل جديد - New Customer Request'))

@section('content')
<div class="max-w-4xl mx-auto px-3 sm:px-6 py-4 space-y-4">

    <!-- Top Breadcrumb & Actions Bar -->
    <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-xs flex flex-wrap items-center justify-between gap-3">
        <div class="flex items-center gap-2">
            <a href="{{ route('customer-requests.index') }}" class="text-slate-400 hover:text-slate-600 transition">
                <svg class="w-5 h-5 rtl:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </a>
            <div>
                <h1 class="text-base sm:text-lg font-black text-slate-900">{{ __('تسجيل طلب عميل جديد (New Customer Request)') }}</h1>
                <p class="text-xs text-slate-500">{{ __('الخطوة الأولى في دورة العمل: طلب العميل -> عرض سعر -> أمر شغل -> شهادة -> فاتورة') }}</p>
            </div>
        </div>

        <div class="flex items-center gap-2">
            <button type="submit" form="requestForm" class="px-4 py-2 rounded-lg bg-[#0E4DA4] hover:bg-blue-800 text-white font-bold text-xs sm:text-sm shadow-xs transition flex items-center gap-1.5 active:scale-95 cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                <span>{{ __('حفظ الطلب') }}</span>
            </button>
            <a href="{{ route('customer-requests.index') }}" class="px-3.5 py-2 rounded-lg border border-slate-200 hover:bg-slate-50 text-slate-700 font-bold text-xs transition">
                {{ __('إلغاء') }}
            </a>
        </div>
    </div>

    <!-- Main Request Form -->
    <form id="requestForm" method="POST" action="{{ route('customer-requests.store') }}" class="space-y-4">
        @csrf

        <div class="bg-white rounded-xl border border-slate-200 shadow-xs p-5 sm:p-6 space-y-5">
            <div class="border-b border-slate-100 pb-3 flex items-center justify-between">
                <h2 class="font-extrabold text-sm sm:text-base text-slate-800 flex items-center gap-2">
                    <span class="w-6 h-6 rounded-lg bg-blue-50 text-blue-700 flex items-center justify-center font-bold text-xs">1</span>
                    <span>{{ __('البيانات الأساسية للطلب والعميل') }}</span>
                </h2>
                <span class="text-xs font-mono text-slate-400">Request Header</span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <!-- Customer Selection -->
                <div>
                    <label for="customer_id" class="block text-xs font-bold text-slate-700 mb-1">
                        {{ __('العميل / الشركة') }} <span class="text-red-500">*</span>
                    </label>
                    <select name="customer_id" id="customer_id" required class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs font-semibold focus:border-[#0E4DA4] focus:ring-1 focus:ring-[#0E4DA4] outline-none">
                        <option value="">-- {{ __('اختر العميل') }} --</option>
                        @foreach($customers as $cust)
                            <option value="{{ $cust->id }}" {{ (old('customer_id', $selectedCustomerId) == $cust->id) ? 'selected' : '' }}>
                                {{ $cust->name }} {{ $cust->company_name ? "({$cust->company_name})" : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Subject -->
                <div>
                    <label for="subject" class="block text-xs font-bold text-slate-700 mb-1">
                        {{ __('موضوع الطلب / الغرض') }} <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="subject" id="subject" value="{{ old('subject') }}" required placeholder="{{ __('مثال: فحص دوري سنوي لأوناش المصنع ومهمات الرفع') }}" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs focus:border-[#0E4DA4] focus:ring-1 focus:ring-[#0E4DA4] outline-none font-semibold">
                </div>

                <!-- Service Type -->
                <div>
                    <label for="service_type" class="block text-xs font-bold text-slate-700 mb-1">
                        {{ __('نوع الخدمة المطلوبة') }} <span class="text-red-500">*</span>
                    </label>
                    <select name="service_type" id="service_type" required class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs font-semibold focus:border-[#0E4DA4] outline-none">
                        <option value="inspection" {{ old('service_type', 'inspection') === 'inspection' ? 'selected' : '' }}>{{ __('فحص هندسي ومعايرة (Inspection)') }}</option>
                        <option value="training" {{ old('service_type') === 'training' ? 'selected' : '' }}>{{ __('تدريب مهني واعتماد كفاءة (Training)') }}</option>
                        <option value="consultation" {{ old('service_type') === 'consultation' ? 'selected' : '' }}>{{ __('استشارات واختبارات خاصة (Consultation)') }}</option>
                    </select>
                </div>

                <!-- Priority -->
                <div>
                    <label for="priority" class="block text-xs font-bold text-slate-700 mb-1">
                        {{ __('درجة الأولوية') }} <span class="text-red-500">*</span>
                    </label>
                    <select name="priority" id="priority" required class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs font-semibold focus:border-[#0E4DA4] outline-none">
                        <option value="normal" {{ old('priority', 'normal') === 'normal' ? 'selected' : '' }}>{{ __('عادي (Normal)') }}</option>
                        <option value="high" {{ old('priority') === 'high' ? 'selected' : '' }}>{{ __('مرتفع (High)') }}</option>
                        <option value="urgent" {{ old('priority') === 'urgent' ? 'selected' : '' }}>{{ __('عاجل جداً (Urgent)') }}</option>
                        <option value="low" {{ old('priority') === 'low' ? 'selected' : '' }}>{{ __('منخفض (Low)') }}</option>
                    </select>
                </div>

                <!-- Request Date -->
                <div>
                    <label for="request_date" class="block text-xs font-bold text-slate-700 mb-1">
                        {{ __('تاريخ استلام الطلب') }} <span class="text-red-500">*</span>
                    </label>
                    <input type="date" name="request_date" id="request_date" value="{{ old('request_date', date('Y-m-d')) }}" required class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs font-mono focus:border-[#0E4DA4] outline-none">
                </div>

                <!-- Target Date -->
                <div>
                    <label for="target_date" class="block text-xs font-bold text-slate-700 mb-1">
                        {{ __('التاريخ المستهدف للتنفيذ') }}
                    </label>
                    <input type="date" name="target_date" id="target_date" value="{{ old('target_date') }}" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs font-mono focus:border-[#0E4DA4] outline-none">
                </div>
            </div>

            <!-- Contact & Location -->
            <div class="pt-4 border-t border-slate-100">
                <span class="block text-xs font-bold text-slate-500 mb-3 uppercase tracking-wider">{{ __('بيانات الاتصال وموقع التنفيذ') }}</span>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                    <div>
                        <label for="contact_person" class="block text-[11px] font-bold text-slate-700 mb-1">{{ __('اسم مسؤول الاتصال') }}</label>
                        <input type="text" name="contact_person" id="contact_person" value="{{ old('contact_person') }}" placeholder="{{ __('م. أحمد محمد') }}" class="w-full px-3 py-1.5 rounded-lg border border-slate-300 text-xs focus:border-[#0E4DA4] outline-none">
                    </div>
                    <div>
                        <label for="contact_phone" class="block text-[11px] font-bold text-slate-700 mb-1">{{ __('رقم الهاتف / واتساب') }}</label>
                        <input type="text" name="contact_phone" id="contact_phone" value="{{ old('contact_phone') }}" placeholder="010XXXXXXXX" class="w-full px-3 py-1.5 rounded-lg border border-slate-300 text-xs font-mono focus:border-[#0E4DA4] outline-none">
                    </div>
                    <div>
                        <label for="contact_email" class="block text-[11px] font-bold text-slate-700 mb-1">{{ __('البريد الإلكتروني') }}</label>
                        <input type="email" name="contact_email" id="contact_email" value="{{ old('contact_email') }}" placeholder="client@domain.com" class="w-full px-3 py-1.5 rounded-lg border border-slate-300 text-xs font-mono focus:border-[#0E4DA4] outline-none">
                    </div>
                    <div class="md:col-span-3">
                        <label for="location" class="block text-[11px] font-bold text-slate-700 mb-1">{{ __('موقع العمل / المصنع / الموقع الميداني') }}</label>
                        <input type="text" name="location" id="location" value="{{ old('location') }}" placeholder="{{ __('مثال: موقع حقل السويس - رصيف 4') }}" class="w-full px-3 py-1.5 rounded-lg border border-slate-300 text-xs focus:border-[#0E4DA4] outline-none">
                    </div>
                </div>
            </div>

            <!-- Equipment & Scope Details -->
            <div class="pt-4 border-t border-slate-100 space-y-3">
                <span class="block text-xs font-bold text-slate-500 uppercase tracking-wider">{{ __('تفاصيل المعدات ونطاق الأعمال') }}</span>
                
                <div>
                    <label for="equipment_details" class="block text-[11px] font-bold text-slate-700 mb-1">
                        {{ __('بيان المعدات المطلوب فحصها / أسماء المتدربين') }}
                    </label>
                    <textarea name="equipment_details" id="equipment_details" rows="3" placeholder="مثال: 
1. ونش تلسكوبي 50 طن موديل Tadano
2. ونش شوكة 5 طن Toyota
3. عدد 20 واير صلب ومحبس" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs focus:border-[#0E4DA4] outline-none font-medium">{{ old('equipment_details') }}</textarea>
                </div>

                <div>
                    <label for="scope_of_work" class="block text-[11px] font-bold text-slate-700 mb-1">
                        {{ __('نطاق الأعمال والشروط الفنية (Scope of Work)') }}
                    </label>
                    <textarea name="scope_of_work" id="scope_of_work" rows="2" placeholder="{{ __('فحص بصري كامل، اختبار الأحمال الساكنة والديناميكية طبقا لمواصفة ASME B30.5 وإصدار شهادات معتمدة...') }}" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs focus:border-[#0E4DA4] outline-none">{{ old('scope_of_work') }}</textarea>
                </div>

                <div>
                    <label for="notes" class="block text-[11px] font-bold text-slate-700 mb-1">
                        {{ __('ملاحظات إضافية') }}
                    </label>
                    <textarea name="notes" id="notes" rows="2" placeholder="{{ __('أي تفاصيل أو متطلبات إضافية من العميل...') }}" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs focus:border-[#0E4DA4] outline-none">{{ old('notes') }}</textarea>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
