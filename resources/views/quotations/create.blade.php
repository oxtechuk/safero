@extends('layouts.app')

@section('title', __('إنشاء عرض سعر جديد - New Quotation'))

@section('content')
<div x-data="quotationForm()" class="max-w-5xl mx-auto px-3 sm:px-6 py-4 space-y-4">

    <!-- Top Action Bar -->
    <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-xs flex flex-wrap items-center justify-between gap-3">
        <div class="flex items-center gap-3">
            <a href="{{ route('quotations.index') }}" class="text-slate-400 hover:text-slate-600 transition">
                <svg class="w-5 h-5 rtl:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </a>
            <div>
                <div class="flex items-center gap-2">
                    <h1 class="text-base sm:text-lg font-black text-slate-900">{{ __('إنشاء عرض سعر جديد') }}</h1>
                    <span class="font-mono text-xs font-bold bg-blue-50 text-[#0E4DA4] px-2 py-0.5 rounded border border-blue-200">{{ $nextQuotationNumber }}</span>
                </div>
                <p class="text-xs text-slate-500">{{ __('المرحلة 2: طلب العميل -> عرض السعر -> أمر الشغل -> الشهادة -> الفاتورة') }}</p>
            </div>
        </div>

        <div class="flex items-center gap-2">
            <button type="submit" form="quotationForm" class="px-4 py-2 rounded-lg bg-[#0E4DA4] hover:bg-blue-800 text-white font-bold text-xs sm:text-sm shadow-xs transition flex items-center gap-1.5 active:scale-95 cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                <span>{{ __('حفظ عرض السعر') }}</span>
            </button>
            <a href="{{ route('quotations.index') }}" class="px-3.5 py-2 rounded-lg border border-slate-200 hover:bg-slate-50 text-slate-700 font-bold text-xs transition">
                {{ __('إلغاء') }}
            </a>
        </div>
    </div>

    @if($customerRequest)
        <!-- Request Reference Alert -->
        <div class="bg-blue-50 border border-blue-200 rounded-xl p-3 flex items-center justify-between text-xs text-blue-900">
            <div class="flex items-center gap-2">
                <span class="w-6 h-6 rounded-full bg-blue-600 text-white font-bold flex items-center justify-center text-[11px]">✓</span>
                <div>
                    <span class="font-bold">{{ __('مرتبط بطلب العميل رقم:') }}</span>
                    <a href="{{ route('customer-requests.show', $customerRequest) }}" class="font-mono font-bold text-blue-700 underline">{{ $customerRequest->request_number }}</a>
                    <span class="text-slate-600">({{ $customerRequest->subject }})</span>
                </div>
            </div>
            <button type="button" @click="loadRequestDetails()" class="px-2.5 py-1 bg-white text-blue-700 border border-blue-300 rounded font-bold hover:bg-blue-100 transition">
                {{ __('نسخ بنود المعدات من الطلب') }}
            </button>
        </div>
    @endif

    <!-- Main Quotation Form -->
    <form id="quotationForm" method="POST" action="{{ route('quotations.store') }}" class="space-y-4">
        @csrf
        @if($customerRequest)
            <input type="hidden" name="customer_request_id" value="{{ $customerRequest->id }}">
        @endif

        <!-- Card 1: Header Information -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-xs p-5 sm:p-6 space-y-4">
            <div class="border-b border-slate-100 pb-2.5 flex items-center justify-between">
                <h2 class="font-extrabold text-sm text-slate-800 flex items-center gap-2">
                    <span class="w-5 h-5 rounded bg-blue-50 text-blue-700 flex items-center justify-center font-bold text-xs">1</span>
                    <span>{{ __('بيانات العرض الأساسية والعميل') }}</span>
                </h2>
                <span class="text-xs font-mono text-slate-400">Header Info</span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-3 text-xs">
                <!-- Customer -->
                <div class="md:col-span-2">
                    <label for="customer_id" class="block font-bold text-slate-700 mb-1">
                        {{ __('العميل / الجهة الطالبة') }} <span class="text-red-500">*</span>
                    </label>
                    <select name="customer_id" id="customer_id" required class="w-full px-3 py-2 rounded-lg border border-slate-300 font-semibold focus:border-[#0E4DA4] outline-none">
                        <option value="">-- {{ __('اختر العميل') }} --</option>
                        @foreach($customers as $cust)
                            <option value="{{ $cust->id }}" {{ (old('customer_id', $selectedCustomerId) == $cust->id) ? 'selected' : '' }}>
                                {{ $cust->name }} {{ $cust->company_name ? "({$cust->company_name})" : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Quotation Date -->
                <div>
                    <label for="quotation_date" class="block font-bold text-slate-700 mb-1">
                        {{ __('تاريخ العرض') }} <span class="text-red-500">*</span>
                    </label>
                    <input type="date" name="quotation_date" id="quotation_date" value="{{ old('quotation_date', date('Y-m-d')) }}" required class="w-full px-3 py-2 rounded-lg border border-slate-300 font-mono focus:border-[#0E4DA4] outline-none">
                </div>

                <!-- Valid Until -->
                <div>
                    <label for="valid_until" class="block font-bold text-slate-700 mb-1">
                        {{ __('صلاحية العرض حتى') }} <span class="text-red-500">*</span>
                    </label>
                    <input type="date" name="valid_until" id="valid_until" value="{{ old('valid_until', date('Y-m-d', strtotime('+' . max(1, (int) setting('quotation_validity_days', 30)) . ' days'))) }}" required class="w-full px-3 py-2 rounded-lg border border-slate-300 font-mono focus:border-[#0E4DA4] outline-none">
                </div>

                <!-- Currency -->
                <div>
                    <label for="currency" class="block font-bold text-slate-700 mb-1">
                        {{ __('العملة') }} <span class="text-red-500">*</span>
                    </label>
                    <select name="currency" id="currency" x-model="currency" required class="w-full px-3 py-2 rounded-lg border border-slate-300 font-bold focus:border-[#0E4DA4] outline-none">
                        <option value="EGP">{{ __('EGP (جنيه مصري)') }}</option>
                        <option value="USD">{{ __('USD (دولار أمريكي)') }}</option>
                        <option value="EUR">{{ __('EUR (يورو)') }}</option>
                        <option value="SAR">{{ __('SAR (ريال سعودي)') }}</option>
                    </select>
                </div>

                <!-- Status -->
                <div>
                    <label for="status" class="block font-bold text-slate-700 mb-1">
                        {{ __('حالة العرض') }} <span class="text-red-500">*</span>
                    </label>
                    <select name="status" id="status" required class="w-full px-3 py-2 rounded-lg border border-slate-300 font-bold focus:border-[#0E4DA4] outline-none">
                        <option value="draft" {{ old('status', 'draft') === 'draft' ? 'selected' : '' }}>{{ __('مسودة (Draft)') }}</option>
                        <option value="sent" {{ old('status') === 'sent' ? 'selected' : '' }}>{{ __('مرسل للعميل (Sent)') }}</option>
                        <option value="accepted" {{ old('status') === 'accepted' ? 'selected' : '' }}>{{ __('مقبول (Accepted)') }}</option>
                    </select>
                </div>

                <!-- Payment Terms -->
                <div class="md:col-span-2">
                    <label for="payment_terms" class="block font-bold text-slate-700 mb-1">
                        {{ __('شروط الدفع') }}
                    </label>
                    <input type="text" name="payment_terms" id="payment_terms" value="{{ old('payment_terms', setting('quotation_default_payment_terms', 'سداد 50% مقدم و 50% عند تسليم الشهادات')) }}" placeholder="{{ __('مثال: نقدا عند تقديم الفاتورة') }}" class="w-full px-3 py-2 rounded-lg border border-slate-300 focus:border-[#0E4DA4] outline-none">
                </div>
            </div>
        </div>

        <!-- Card 2: Items Table (Dynamic with Alpine) -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-xs p-5 sm:p-6 space-y-4">
            <div class="border-b border-slate-100 pb-2.5 flex items-center justify-between">
                <h2 class="font-extrabold text-sm text-slate-800 flex items-center gap-2">
                    <span class="w-5 h-5 rounded bg-blue-50 text-blue-700 flex items-center justify-center font-bold text-xs">2</span>
                    <span>{{ __('بنود الفحص والخدمات المسعرة (Line Items)') }}</span>
                </h2>
                <button type="button" @click="addItem()" class="px-3 py-1.5 rounded-lg bg-blue-50 hover:bg-blue-100 text-[#0E4DA4] font-bold text-xs transition flex items-center gap-1">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    <span>{{ __('+ إضافة بند فحص') }}</span>
                </button>
            </div>

            <div class="overflow-x-auto no-scrollbar scrollbar-none">
                <table class="w-full text-right text-xs">
                    <thead class="bg-slate-50 border-b border-slate-200 text-slate-600 font-bold select-none">
                        <tr>
                            <th class="py-2.5 px-3 min-w-[200px]">{{ __('بيان البند / المعدة') }} <span class="text-red-500">*</span></th>
                            <th class="py-2.5 px-2 min-w-[140px]">{{ __('نوع المعدة / المواصفة') }}</th>
                            <th class="py-2.5 px-2 w-20 text-center">{{ __('الكمية') }} <span class="text-red-500">*</span></th>
                            <th class="py-2.5 px-2 w-28 text-center">{{ __('سعر الوحدة') }} <span class="text-red-500">*</span></th>
                            <th class="py-2.5 px-3 w-28 text-center font-mono">{{ __('الإجمالي') }}</th>
                            <th class="py-2.5 px-1 w-10 text-center"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <template x-for="(item, index) in items" :key="index">
                            <tr class="hover:bg-slate-50/50">
                                <td class="py-2 px-2 space-y-1">
                                    <select x-model="item.template_id"
                                            @change="applyTemplate(index, $event.target.value)"
                                            class="w-full px-2.5 py-1.5 rounded-md border border-blue-200 bg-blue-50/40 text-xs font-bold text-[#0E4DA4] focus:border-[#0E4DA4] outline-none">
                                        <option value="">-- {{ __('اختر من قوالب الفحص المعتمدة (أو اكتب يدوياً)') }} --</option>
                                        <template x-for="tpl in templates" :key="tpl.id">
                                            <option :value="tpl.id" x-text="tpl.name + (tpl.code ? ' (' + tpl.code + ')' : '')"></option>
                                        </template>
                                    </select>
                                    <input type="text" :name="`items[${index}][item_name]`" x-model="item.item_name" required placeholder="{{ __('مثال: فحص ونش علوي 10 طن') }}" class="w-full px-2.5 py-1.5 rounded-md border border-slate-300 font-bold focus:border-[#0E4DA4] outline-none">
                                    <input type="text" :name="`items[${index}][description]`" x-model="item.description" placeholder="{{ __('ملاحظات فنية / كود المعدة...') }}" class="w-full px-2.5 py-1 rounded border border-slate-200 text-[11px] text-slate-600 focus:border-[#0E4DA4] outline-none">
                                </td>
                                <td class="py-2 px-2">
                                    <input type="text" :name="`items[${index}][equipment_type]`" x-model="item.equipment_type" placeholder="Overhead Crane / ASME B30.2" class="w-full px-2.5 py-1.5 rounded-md border border-slate-300 focus:border-[#0E4DA4] outline-none font-en">
                                </td>
                                <td class="py-2 px-2 text-center">
                                    <input type="number" min="1" :name="`items[${index}][quantity]`" x-model.number="item.quantity" required class="w-full px-2 py-1.5 rounded-md border border-slate-300 text-center font-mono font-bold focus:border-[#0E4DA4] outline-none">
                                </td>
                                <td class="py-2 px-2 text-center">
                                    <input type="number" step="0.01" min="0" :name="`items[${index}][unit_price]`" x-model.number="item.unit_price" required class="w-full px-2 py-1.5 rounded-md border border-slate-300 text-center font-mono font-bold focus:border-[#0E4DA4] outline-none">
                                </td>
                                <td class="py-2 px-3 text-center font-mono font-bold text-slate-800">
                                    <span x-text="(item.quantity * item.unit_price).toFixed(2)"></span>
                                </td>
                                <td class="py-2 px-1 text-center">
                                    <button type="button" @click="removeItem(index)" :disabled="items.length <= 1" class="text-slate-300 hover:text-red-600 disabled:opacity-20 transition p-1">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>

            <!-- Financial Calculations Section (Subtotal, Discount, Tax, Grand Total) -->
            <div class="pt-4 border-t border-slate-100 flex flex-col sm:flex-row justify-between gap-6">
                <!-- Scope & Terms on Left -->
                <div class="flex-1 space-y-3 text-xs">
                    <div>
                        <label for="scope_of_work" class="block font-bold text-slate-700 mb-1">{{ __('نطاق العمل ومواصفات الفحص') }}</label>
                        <textarea name="scope_of_work" id="scope_of_work" rows="2" placeholder="{{ __('يشمل الفحص البصري واختبارات التشغيل واختبارات الحمل الساكن والديناميكي...') }}" class="w-full px-3 py-2 rounded-lg border border-slate-300 focus:border-[#0E4DA4] outline-none">{{ old('scope_of_work', $customerRequest->scope_of_work ?? '') }}</textarea>
                    </div>

                    <div>
                        <label for="terms_conditions" class="block font-bold text-slate-700 mb-1">{{ __('الشروط والأحكام العامة') }}</label>
                        <textarea name="terms_conditions" id="terms_conditions" rows="3" class="w-full px-3 py-2 rounded-lg border border-slate-300 focus:border-[#0E4DA4] outline-none">{{ old('terms_conditions', setting('quotation_default_terms', "1. الأسعار سارية لمدة 30 يوما من تاريخه.\n2. تلتزم الشركة بتقديم أوزان المعايرة المعتمدة وسائقين مرخصين أثناء الاختبارات.\n3. تسلم الشهادات خلال 48 ساعة من تاريخ إتمام الفحص واعتماده.")) }}</textarea>
                    </div>
                </div>

                <!-- Totals on Right -->
                <div class="w-full sm:w-80 bg-slate-50 p-4 rounded-xl border border-slate-200 space-y-2.5 text-xs">
                    <!-- Subtotal -->
                    <div class="flex items-center justify-between font-semibold">
                        <span class="text-slate-600">{{ __('المجموع قبل الخصم (Subtotal):') }}</span>
                        <span class="font-mono font-bold text-slate-900" x-text="subtotal().toFixed(2)"></span>
                    </div>

                    <!-- Discount -->
                    <div class="flex items-center justify-between gap-2 pt-2 border-t border-slate-200">
                        <span class="text-slate-600">{{ __('الخصم:') }}</span>
                        <div class="flex items-center gap-1">
                            <input type="number" step="0.01" min="0" name="discount_value" x-model.number="discountValue" class="w-20 px-2 py-1 rounded border border-slate-300 text-center font-mono text-xs focus:border-[#0E4DA4] outline-none">
                            <select name="discount_type" x-model="discountType" class="px-1.5 py-1 rounded border border-slate-300 font-bold text-xs bg-white focus:border-[#0E4DA4] outline-none">
                                <option value="fixed">{{ __('مبلغ ثابت') }}</option>
                                <option value="percentage">%</option>
                            </select>
                        </div>
                    </div>
                    <div class="flex justify-end text-[11px] text-slate-400 font-mono" x-show="discountAmount() > 0">
                        - <span x-text="discountAmount().toFixed(2)"></span>
                    </div>

                    <!-- Tax (VAT) -->
                    <div class="flex items-center justify-between gap-2 pt-2 border-t border-slate-200">
                        <div class="flex items-center gap-1">
                            <span class="text-slate-600">{{ __('ضريبة القيمة المضافة (VAT):') }}</span>
                            <input type="number" step="0.5" min="0" max="100" name="tax_rate" x-model.number="taxRate" class="w-14 px-1.5 py-1 rounded border border-slate-300 text-center font-mono text-xs focus:border-[#0E4DA4] outline-none">%
                        </div>
                        <span class="font-mono font-bold text-slate-900" x-text="taxAmount().toFixed(2)"></span>
                    </div>

                    <!-- Grand Total -->
                    <div class="flex items-center justify-between pt-3 border-t-2 border-slate-300 text-sm font-black">
                        <span class="text-[#0E4DA4]">{{ __('الإجمالي النهائي:') }}</span>
                        <div class="text-end">
                            <span class="font-mono text-base text-[#0E4DA4]" x-text="grandTotal().toFixed(2)"></span>
                            <span class="text-xs font-sans text-slate-500 ms-1" x-text="currency"></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
function quotationForm() {
    return {
        currency: @js(old('currency', setting('app_currency', 'EGP'))),
        discountType: 'fixed',
        discountValue: 0,
        taxRate: {{ (float) old('tax_rate', setting('default_tax_rate', 0)) }},
        templates: @json($templates ?? []),
        items: [
            { template_id: '', item_name: '', description: '', equipment_type: '', quantity: 1, unit_price: 0 }
        ],
        addItem() {
            this.items.push({ template_id: '', item_name: '', description: '', equipment_type: '', quantity: 1, unit_price: 0 });
        },
        applyTemplate(index, templateId) {
            if (!templateId) return;
            const tpl = this.templates.find(t => String(t.id) === String(templateId));
            if (!tpl) return;
            this.items[index].item_name = tpl.name || '';
            this.items[index].equipment_type = tpl.reference_standard || tpl.equipment_type || '';
            const details = [];
            if (tpl.equipment_description) details.push(tpl.equipment_description);
            if (tpl.swl) details.push('SWL: ' + tpl.swl);
            this.items[index].description = details.join(' — ');
        },
        removeItem(index) {
            if (this.items.length > 1) {
                this.items.splice(index, 1);
            }
        },
        subtotal() {
            return this.items.reduce((sum, item) => sum + ((Number(item.quantity) || 0) * (Number(item.unit_price) || 0)), 0);
        },
        discountAmount() {
            const sub = this.subtotal();
            const val = Number(this.discountValue) || 0;
            if (this.discountType === 'percentage') {
                return (sub * val) / 100;
            }
            return Math.min(val, sub);
        },
        taxAmount() {
            const afterDiscount = Math.max(0, this.subtotal() - this.discountAmount());
            const rate = Number(this.taxRate) || 0;
            return (afterDiscount * rate) / 100;
        },
        grandTotal() {
            const afterDiscount = Math.max(0, this.subtotal() - this.discountAmount());
            return afterDiscount + this.taxAmount();
        },
        loadRequestDetails() {
            @if($customerRequest && $customerRequest->equipment_details)
                const text = @json($customerRequest->equipment_details);
                const lines = text.split('\n').filter(l => l.trim().length > 0);
                if (lines.length > 0) {
                    this.items = lines.map(line => ({
                        item_name: line.replace(/^[0-9]+[\.\-\)]\s*/, '').trim(),
                        description: '',
                        equipment_type: '',
                        quantity: 1,
                        unit_price: 0
                    }));
                }
            @endif
        }
    }
}
</script>
@endsection
