@extends('layouts.app')

@section('title', __('تعديل طلب عميل: ') . $customerRequest->request_number)

@section('content')
<div class="max-w-4xl mx-auto px-3 sm:px-6 py-4 space-y-4">

    <!-- Top Breadcrumb & Actions Bar -->
    <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-xs flex flex-wrap items-center justify-between gap-3">
        <div class="flex items-center gap-2">
            <a href="{{ route('customer-requests.show', $customerRequest) }}" class="text-slate-400 hover:text-slate-600 transition">
                <svg class="w-5 h-5 rtl:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </a>
            <div>
                <div class="flex items-center gap-2">
                    <h1 class="text-base sm:text-lg font-black text-slate-900">{{ __('تعديل طلب عميل') }}: {{ $customerRequest->request_number }}</h1>
                    <span class="text-xs px-2 py-0.5 rounded-full font-bold {{ $customerRequest->status === 'approved' ? 'bg-emerald-100 text-emerald-800' : ($customerRequest->status === 'quoted' ? 'bg-blue-100 text-blue-800' : 'bg-amber-100 text-amber-800') }}">
                        {{ $customerRequest->status }}
                    </span>
                </div>
                <p class="text-xs text-slate-500">{{ $customerRequest->customer->name ?? '' }}</p>
            </div>
        </div>

        <div class="flex items-center gap-2">
            <button type="submit" form="editRequestForm" class="px-4 py-2 rounded-lg bg-[#0E4DA4] hover:bg-blue-800 text-white font-bold text-xs sm:text-sm shadow-xs transition flex items-center gap-1.5 active:scale-95 cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                <span>{{ __('حفظ التعديلات') }}</span>
            </button>
            <a href="{{ route('customer-requests.show', $customerRequest) }}" class="px-3.5 py-2 rounded-lg border border-slate-200 hover:bg-slate-50 text-slate-700 font-bold text-xs transition">
                {{ __('إلغاء') }}
            </a>
        </div>
    </div>

    <!-- Edit Form -->
    <form id="editRequestForm" method="POST" action="{{ route('customer-requests.update', $customerRequest) }}" class="space-y-4">
        @csrf
        @method('PUT')

        <div class="bg-white rounded-xl border border-slate-200 shadow-xs p-5 sm:p-6 space-y-5">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <!-- Customer Selection -->
                <div class="md:col-span-2">
                    <label for="customer_id" class="block text-xs font-bold text-slate-700 mb-1">
                        {{ __('العميل / الشركة') }} <span class="text-red-500">*</span>
                    </label>
                    <select name="customer_id" id="customer_id" required class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs font-semibold focus:border-[#0E4DA4] outline-none">
                        @foreach($customers as $cust)
                            <option value="{{ $cust->id }}" {{ (old('customer_id', $customerRequest->customer_id) == $cust->id) ? 'selected' : '' }}>
                                {{ $cust->name }} {{ $cust->company_name ? "({$cust->company_name})" : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Status -->
                <div>
                    <label for="status" class="block text-xs font-bold text-slate-700 mb-1">
                        {{ __('حالة الطلب') }} <span class="text-red-500">*</span>
                    </label>
                    <select name="status" id="status" required class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs font-bold focus:border-[#0E4DA4] outline-none">
                        <option value="pending" {{ old('status', $customerRequest->status) === 'pending' ? 'selected' : '' }}>{{ __('قيد المراجعة (Pending)') }}</option>
                        <option value="quoted" {{ old('status', $customerRequest->status) === 'quoted' ? 'selected' : '' }}>{{ __('تم التسعير (Quoted)') }}</option>
                        <option value="approved" {{ old('status', $customerRequest->status) === 'approved' ? 'selected' : '' }}>{{ __('معتمد (Approved)') }}</option>
                        <option value="rejected" {{ old('status', $customerRequest->status) === 'rejected' ? 'selected' : '' }}>{{ __('مرفوض (Rejected)') }}</option>
                        <option value="cancelled" {{ old('status', $customerRequest->status) === 'cancelled' ? 'selected' : '' }}>{{ __('ملغي (Cancelled)') }}</option>
                    </select>
                </div>

                <!-- Subject -->
                <div class="md:col-span-2">
                    <label for="subject" class="block text-xs font-bold text-slate-700 mb-1">
                        {{ __('موضوع الطلب / الغرض') }} <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="subject" id="subject" value="{{ old('subject', $customerRequest->subject) }}" required class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs focus:border-[#0E4DA4] outline-none font-semibold">
                </div>

                <!-- Priority -->
                <div>
                    <label for="priority" class="block text-xs font-bold text-slate-700 mb-1">
                        {{ __('درجة الأولوية') }} <span class="text-red-500">*</span>
                    </label>
                    <select name="priority" id="priority" required class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs font-semibold focus:border-[#0E4DA4] outline-none">
                        <option value="low" {{ old('priority', $customerRequest->priority) === 'low' ? 'selected' : '' }}>{{ __('منخفض') }}</option>
                        <option value="normal" {{ old('priority', $customerRequest->priority) === 'normal' ? 'selected' : '' }}>{{ __('عادي') }}</option>
                        <option value="high" {{ old('priority', $customerRequest->priority) === 'high' ? 'selected' : '' }}>{{ __('مرتفع') }}</option>
                        <option value="urgent" {{ old('priority', $customerRequest->priority) === 'urgent' ? 'selected' : '' }}>{{ __('عاجل جداً') }}</option>
                    </select>
                </div>

                <!-- Service Type -->
                <div>
                    <label for="service_type" class="block text-xs font-bold text-slate-700 mb-1">
                        {{ __('نوع الخدمة المطلوبة') }} <span class="text-red-500">*</span>
                    </label>
                    <select name="service_type" id="service_type" required class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs font-semibold focus:border-[#0E4DA4] outline-none">
                        <option value="inspection" {{ old('service_type', $customerRequest->service_type) === 'inspection' ? 'selected' : '' }}>{{ __('فحص هندسي ومعايرة') }}</option>
                        <option value="training" {{ old('service_type', $customerRequest->service_type) === 'training' ? 'selected' : '' }}>{{ __('تدريب مهني واعتماد') }}</option>
                        <option value="consultation" {{ old('service_type', $customerRequest->service_type) === 'consultation' ? 'selected' : '' }}>{{ __('استشارات خاصة') }}</option>
                    </select>
                </div>

                <!-- Request Date -->
                <div>
                    <label for="request_date" class="block text-xs font-bold text-slate-700 mb-1">
                        {{ __('تاريخ الطلب') }} <span class="text-red-500">*</span>
                    </label>
                    <input type="date" name="request_date" id="request_date" value="{{ old('request_date', $customerRequest->request_date ? $customerRequest->request_date->format('Y-m-d') : '') }}" required class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs font-mono focus:border-[#0E4DA4] outline-none">
                </div>

                <!-- Target Date -->
                <div>
                    <label for="target_date" class="block text-xs font-bold text-slate-700 mb-1">
                        {{ __('التاريخ المستهدف') }}
                    </label>
                    <input type="date" name="target_date" id="target_date" value="{{ old('target_date', $customerRequest->target_date ? $customerRequest->target_date->format('Y-m-d') : '') }}" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs font-mono focus:border-[#0E4DA4] outline-none">
                </div>
            </div>

            <!-- Contact & Location -->
            <div class="pt-4 border-t border-slate-100">
                <span class="block text-xs font-bold text-slate-500 mb-3 uppercase tracking-wider">{{ __('بيانات الاتصال وموقع التنفيذ') }}</span>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                    <div>
                        <label for="contact_person" class="block text-[11px] font-bold text-slate-700 mb-1">{{ __('مسؤول الاتصال') }}</label>
                        <input type="text" name="contact_person" id="contact_person" value="{{ old('contact_person', $customerRequest->contact_person) }}" class="w-full px-3 py-1.5 rounded-lg border border-slate-300 text-xs focus:border-[#0E4DA4] outline-none">
                    </div>
                    <div>
                        <label for="contact_phone" class="block text-[11px] font-bold text-slate-700 mb-1">{{ __('الهاتف') }}</label>
                        <input type="text" name="contact_phone" id="contact_phone" value="{{ old('contact_phone', $customerRequest->contact_phone) }}" class="w-full px-3 py-1.5 rounded-lg border border-slate-300 text-xs font-mono focus:border-[#0E4DA4] outline-none">
                    </div>
                    <div>
                        <label for="contact_email" class="block text-[11px] font-bold text-slate-700 mb-1">{{ __('البريد الإلكتروني') }}</label>
                        <input type="email" name="contact_email" id="contact_email" value="{{ old('contact_email', $customerRequest->contact_email) }}" class="w-full px-3 py-1.5 rounded-lg border border-slate-300 text-xs font-mono focus:border-[#0E4DA4] outline-none">
                    </div>
                    <div class="md:col-span-3">
                        <label for="location" class="block text-[11px] font-bold text-slate-700 mb-1">{{ __('الموقع الميداني') }}</label>
                        <input type="text" name="location" id="location" value="{{ old('location', $customerRequest->location) }}" class="w-full px-3 py-1.5 rounded-lg border border-slate-300 text-xs focus:border-[#0E4DA4] outline-none">
                    </div>
                </div>
            </div>

            <!-- Details -->
            <div class="pt-4 border-t border-slate-100 space-y-3">
                <div>
                    <label for="equipment_details" class="block text-[11px] font-bold text-slate-700 mb-1">{{ __('بيان المعدات') }}</label>
                    <textarea name="equipment_details" id="equipment_details" rows="3" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs focus:border-[#0E4DA4] outline-none">{{ old('equipment_details', $customerRequest->equipment_details) }}</textarea>
                </div>

                <div>
                    <label for="scope_of_work" class="block text-[11px] font-bold text-slate-700 mb-1">{{ __('نطاق الأعمال') }}</label>
                    <textarea name="scope_of_work" id="scope_of_work" rows="2" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs focus:border-[#0E4DA4] outline-none">{{ old('scope_of_work', $customerRequest->scope_of_work) }}</textarea>
                </div>

                <div>
                    <label for="notes" class="block text-[11px] font-bold text-slate-700 mb-1">{{ __('ملاحظات إضافية') }}</label>
                    <textarea name="notes" id="notes" rows="2" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs focus:border-[#0E4DA4] outline-none">{{ old('notes', $customerRequest->notes) }}</textarea>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
