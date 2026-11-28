@extends('layouts.app')

@section('title', __('بيانات العميل') . ' - ' . $customer->name)

@section('content')
<div class="space-y-6">

    <!-- Top Breadcrumb & Action Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs text-slate-500 mb-1">
                <a href="{{ route('customers.index') }}" class="hover:text-[#0E4DA4]">{{ __('العملاء') }}</a>
                <span>/</span>
                <span class="text-slate-800 font-bold">{{ __('ملف العميل') }}</span>
            </div>
            <h1 class="text-2xl font-black text-slate-900">{{ $customer->name }}</h1>
        </div>
        <div class="flex items-center gap-2 flex-wrap">
            <a href="{{ route('inspections.start', ['customer_id' => $customer->id]) }}" 
               class="px-3.5 py-2 rounded-xl bg-[#006837] hover:bg-[#00522c] text-white font-bold text-xs sm:text-sm shadow-sm transition flex items-center gap-1.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                <span>{{ __('بدء فحص ميداني') }}</span>
            </a>
            <a href="{{ route('invoices.create', ['customer_id' => $customer->id]) }}" 
               class="px-3.5 py-2 rounded-xl bg-[#0E4DA4] hover:bg-[#0a3a7d] text-white font-bold text-xs sm:text-sm shadow-sm transition flex items-center gap-1.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2z"/></svg>
                <span>{{ __('إنشاء فاتورة') }}</span>
            </a>
            <a href="{{ route('certificates.create', ['customer_id' => $customer->id]) }}" 
               class="px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-800 font-bold text-xs sm:text-sm transition flex items-center gap-1.5">
                <span>{{ __('شهادة فحص مباشرة') }}</span>
            </a>
            <a href="{{ route('customers.edit', $customer) }}" 
               class="px-3 py-2 rounded-xl border border-slate-200 hover:bg-slate-50 text-slate-700 font-bold text-xs sm:text-sm transition flex items-center gap-1.5">
                <span>{{ __('تعديل') }}</span>
            </a>
            <form action="{{ route('customers.destroy', $customer) }}" method="POST" class="inline" onsubmit="return confirm('{{ __('هل أنت متأكد من حذف هذا العميل وجميع سجلاته؟') }}');">
                @csrf
                @method('DELETE')
                <button type="submit" 
                        class="px-3 py-2 rounded-xl border border-red-200 bg-red-50 hover:bg-red-600 text-red-600 hover:text-white font-bold text-xs sm:text-sm transition flex items-center gap-1.5"
                        title="{{ __('حذف العميل') }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    <span>{{ __('حذف') }}</span>
                </button>
            </form>
        </div>
    </div>

    <!-- Customer Info Card -->
    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm p-6 sm:p-7">
        <h2 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-4 pb-2 border-b border-slate-100">
            {{ __('المعلومات الأساسية وموقع الفحص') }}
        </h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-xs">
            <div>
                <span class="text-slate-400 block mb-1">{{ __('الشخص المسؤول') }}</span>
                <span class="font-bold text-slate-800 text-sm block">{{ $customer->contact_person ?? __('غير محدد') }}</span>
            </div>
            <div>
                <span class="text-slate-400 block mb-1">{{ __('الهاتف / الواتساب') }}</span>
                <span class="font-bold text-slate-800 text-sm block font-en">{{ $customer->phone ?? __('غير محدد') }}</span>
            </div>
            <div>
                <span class="text-slate-400 block mb-1">{{ __('البريد الإلكتروني') }}</span>
                <span class="font-bold text-slate-800 text-sm block font-en">{{ $customer->email ?? __('غير محدد') }}</span>
            </div>
            <div>
                <span class="text-slate-400 block mb-1">{{ __('السجل التجاري / البطاقة الضريبية') }}</span>
                <span class="font-bold text-slate-800 text-sm block font-en">{{ $customer->tax_id ?? __('غير محدد') }}</span>
            </div>
            <div class="md:col-span-2">
                <span class="text-slate-400 block mb-1">{{ __('عنوان الفحص وموقع العمل') }}</span>
                <span class="font-bold text-slate-800 text-sm block">{{ $customer->address ?? __('غير محدد') }}</span>
            </div>
        </div>

        @if($customer->notes)
            <div class="mt-4 pt-3 border-t border-slate-100 text-xs">
                <span class="text-slate-400 block mb-1">{{ __('ملاحظات فنية:') }}</span>
                <p class="text-slate-700 leading-relaxed">{{ $customer->notes }}</p>
            </div>
        @endif
    </div>

    <!-- Customer Portal Account Management Card -->
    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm p-6 sm:p-7">
        <div class="flex items-center justify-between pb-3 mb-4 border-b border-slate-100 flex-wrap gap-2">
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 rounded-lg bg-blue-50 text-[#0E4DA4] flex items-center justify-center font-bold">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                </div>
                <div>
                    <h2 class="text-sm font-bold text-slate-900">{{ __('حساب دخول بوابة العميل (Customer Portal Access)') }}</h2>
                    <p class="text-xs text-slate-500">{{ __('يمكن للعميل تسجيل الدخول لرؤية شهادات معداته، ونتائج الفحص، وتحميل الـ PDF والباركود') }}</p>
                </div>
            </div>

            @if($customer->portalUser)
                <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold {{ $customer->portalUser->is_active ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-red-50 text-red-700 border border-red-200' }}">
                    <span class="w-2 h-2 rounded-full {{ $customer->portalUser->is_active ? 'bg-emerald-500' : 'bg-red-500' }}"></span>
                    {{ $customer->portalUser->is_active ? __('حساب البوابة مفعّل') : __('الحساب موقوف') }}
                </span>
            @else
                <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-500 border border-slate-200">
                    {{ __('لم يتم إنشاء حساب دخول بعد') }}
                </span>
            @endif
        </div>

        <form action="{{ route('customers.portal_account', $customer) }}" method="POST" class="space-y-4">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-xs">
                <div>
                    <label class="block text-slate-600 font-bold mb-1">{{ __('بريد تسجيل الدخول للعميل:') }}</label>
                    <input type="email" name="email" value="{{ old('email', $customer->portalUser?->email ?? $customer->email) }}" required
                           class="w-full px-3 py-2 rounded-xl border border-slate-200 focus:border-[#0E4DA4] focus:ring-1 focus:ring-[#0E4DA4] outline-none font-en text-xs">
                </div>

                <div>
                    <label class="block text-slate-600 font-bold mb-1">
                        {{ $customer->portalUser ? __('تغيير كلمة المرور (اتركه فارغاً للإبقاء):') : __('تعيين كلمة المرور:') }}
                    </label>
                    <input type="password" name="password" placeholder="{{ $customer->portalUser ? '••••••••' : 'أدخل كلمة مرور (6 خانات فأكثر)' }}"
                           {{ $customer->portalUser ? '' : 'required' }} minlength="6"
                           class="w-full px-3 py-2 rounded-xl border border-slate-200 focus:border-[#0E4DA4] focus:ring-1 focus:ring-[#0E4DA4] outline-none font-en text-xs">
                </div>

                <div class="flex items-center gap-4 sm:pt-6">
                    <label class="inline-flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $customer->portalUser ? $customer->portalUser->is_active : true) ? 'checked' : '' }}
                               class="rounded border-slate-300 text-[#0E4DA4] focus:ring-[#0E4DA4] w-4 h-4 cursor-pointer">
                        <span class="text-xs font-bold text-slate-700">{{ __('حساب مفعّل ونشط') }}</span>
                    </label>

                    <button type="submit" 
                            class="px-4 py-2 rounded-xl bg-[#0E4DA4] hover:bg-[#0a3a7d] text-white font-bold text-xs transition shadow-xs flex items-center gap-1.5 ms-auto">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        <span>{{ $customer->portalUser ? __('تحديث حساب العميل') : __('إنشاء وتفعيل الحساب') }}</span>
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Customer Certificates -->
    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm overflow-hidden">
        <div class="p-5 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h3 class="font-bold text-slate-900 text-base">{{ __('سجل شهادات الفحص الصادرة للعميل') }}</h3>
                <p class="text-xs text-slate-500">{{ __('كافة تقارير الفحص الشامل الصادرة لمعدات هذا العميل') }}</p>
            </div>
            <span class="px-3 py-1 rounded-full text-xs font-bold bg-[#E6F2FF] text-[#0E4DA4]">
                {{ $customer->certificates->count() }} {{ __('شهادة') }}
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-start text-xs">
                <thead class="bg-slate-50 text-slate-500 border-b border-slate-200">
                    <tr>
                        <th class="p-4 font-bold">{{ __('رقم الشهادة') }}</th>
                        <th class="p-4 font-bold">{{ __('المعدة المفحوصة') }}</th>
                        <th class="p-4 font-bold">{{ __('الحمل الآمن (SWL)') }}</th>
                        <th class="p-4 font-bold">{{ __('الكمية') }}</th>
                        <th class="p-4 font-bold">{{ __('تاريخ الفحص') }}</th>
                        <th class="p-4 font-bold">{{ __('تاريخ الاستحقاق') }}</th>
                        <th class="p-4 font-bold">{{ __('الحالة') }}</th>
                        <th class="p-4 font-bold text-center">{{ __('الإجراءات') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($customer->certificates as $cert)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="p-4 font-bold text-[#0E4DA4] font-en">
                                <a href="{{ route('certificates.show', $cert) }}" class="hover:underline">
                                    {{ $cert->certificate_number }}
                                </a>
                            </td>
                            <td class="p-4 font-semibold text-slate-800">
                                {{ $cert->equipment_description }}
                            </td>
                            <td class="p-4 font-bold text-slate-900 font-en">
                                {{ $cert->swl }}
                            </td>
                            <td class="p-4 font-en">
                                {{ $cert->quantity }}
                            </td>
                            <td class="p-4 text-slate-600 font-en">
                                {{ $cert->thorough_examination_date->format('Y-m-d') }}
                            </td>
                            <td class="p-4 text-slate-600 font-en">
                                {{ $cert->next_examination_due_date->format('Y-m-d') }}
                            </td>
                            <td class="p-4">
                                @if($cert->is_safe_to_operate)
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold bg-[#E8F7EC] text-[#22A447]">
                                        <span class="w-1.5 h-1.5 rounded-full bg-[#22A447]"></span>
                                        {{ __('مقبول') }}
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold bg-red-50 text-red-700">
                                        <span class="w-1.5 h-1.5 rounded-full bg-red-600"></span>
                                        {{ __('مرفوض') }}
                                    </span>
                                @endif
                            </td>
                            <td class="p-4 text-center">
                                <div class="inline-flex items-center gap-1.5">
                                    <a href="{{ route('certificates.show', $cert) }}" 
                                       class="p-1.5 rounded-lg bg-slate-100 hover:bg-[#E6F2FF] text-slate-700 hover:text-[#0E4DA4] transition" 
                                       title="{{ __('معاينة') }}">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    </a>
                                    <a href="{{ route('certificates.pdf', $cert) }}" 
                                       target="_blank"
                                       class="p-1.5 rounded-lg bg-[#E8F7EC] hover:bg-[#22A447] text-[#22A447] hover:text-white transition" 
                                       title="{{ __('تحميل PDF') }}">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="p-8 text-center text-slate-400">
                                {{ __('لم تصدر أي شهادات فحص لهذا العميل حتى الآن.') }}
                                <a href="{{ route('certificates.create', ['customer_id' => $customer->id]) }}" class="text-[#0E4DA4] font-bold hover:underline mr-1">
                                    {{ __('اضغط هنا لإصدار أول شهادة') }}
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
