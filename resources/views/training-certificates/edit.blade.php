@extends('layouts.app')

@section('title', 'تعديل شهادة تدريب - '.$trainingCertificate->certificate_serial)

@section('content')
<div class="max-w-4xl mx-auto space-y-6" x-data="{
    customInstructor: {{ (old('instructor_name', $trainingCertificate->instructor_name) && !in_array(old('instructor_name', $trainingCertificate->instructor_name), array_column($instructors, 'name'))) ? 'true' : 'false' }},
    onInstructorSelect(e) {
        const val = e.target.value;
        if (val === 'custom') {
            this.customInstructor = true;
            document.getElementById('instructor_name_input').value = '';
            document.getElementById('instructor_id_hidden').value = '';
            $nextTick(() => document.getElementById('instructor_name_input').focus());
        } else if (val) {
            this.customInstructor = false;
            const opt = e.target.selectedOptions[0];
            document.getElementById('instructor_name_input').value = opt.dataset.name;
            document.getElementById('instructor_id_hidden').value = opt.dataset.userId || '';
        } else {
            this.customInstructor = false;
            document.getElementById('instructor_name_input').value = '{{ $trainingCertificate->instructor_name }}';
            document.getElementById('instructor_id_hidden').value = '';
        }
    }
}">

    <div class="flex items-center justify-between">
        <div>
            <nav class="flex items-center gap-2 text-xs text-slate-500 mb-1">
                <a href="{{ route('dashboard') }}" class="hover:text-[#0E4DA4]">{{ __('الرئيسية') }}</a>
                <span>/</span>
                <a href="{{ route('training-certificates.index') }}" class="hover:text-[#0E4DA4]">{{ __('شهادات التدريب') }}</a>
                <span>/</span>
                <span class="text-slate-800 font-bold">تعديل #{{ $trainingCertificate->certificate_serial }}</span>
            </nav>
            <h1 class="text-2xl font-black text-slate-900">{{ __('تعديل بيانات شهادة التدريب') }}</h1>
            <p class="text-xs text-slate-500 mt-0.5">{{ __('تحديث بيانات المتدرب والدورة ورقم المسلسل وتواريخ الصلاحية') }}</p>
        </div>
        <a href="{{ route('training-certificates.show', $trainingCertificate) }}" 
           class="px-4 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 font-bold text-xs sm:text-sm transition">
            {{ __('معاينة الشهادة') }}
        </a>
    </div>

    @if($errors->any())
        <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-xs sm:text-sm">
            <span class="font-bold block mb-1">{{ __('يرجى تصحيح الأخطاء التالية:') }}</span>
            <ul class="list-disc list-inside space-y-0.5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('training-certificates.update', $trainingCertificate) }}" class="space-y-6">
        @csrf
        @method('PUT')

        <!-- 1. Trainee Selection & Data -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200/90 shadow-sm space-y-4">
            <h2 class="text-base font-black text-slate-900 flex items-center gap-2 pb-3 border-b border-slate-100">
                <span class="w-2 h-5 bg-[#006837] rounded-full inline-block"></span>
                بيانات المتدرب (Certificate Holder)
            </h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">
                        اختيار من سجل المتدربين (اختياري)
                    </label>
                    <select name="trainee_id" id="trainee_select" 
                            class="w-full px-3 py-2.5 rounded-xl border border-slate-300 focus:border-[#0E4DA4] focus:ring-2 focus:ring-[#0E4DA4]/20 outline-none text-xs sm:text-sm bg-white">
                        <option value="">{{ __('-- متدرب جديد / إدخال يدوي --') }}</option>
                        @foreach($trainees as $t)
                            <option value="{{ $t->id }}" 
                                    data-name="{{ $t->name }}"
                                    {{ old('trainee_id', $trainingCertificate->trainee_id) == $t->id ? 'selected' : '' }}>
                                {{ $t->name }} {{ $t->company ? "({$t->company})" : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">
                        اسم المتدرب المعتمد في الشهادة (Certificate Holder Name) <span class="text-red-500">*</span>
                    </label>
                    <input type="text" 
                           name="trainee_name" 
                           id="trainee_name_input"
                           value="{{ old('trainee_name', $trainingCertificate->trainee_name) }}"
                           required 
                           class="w-full px-3 py-2.5 rounded-xl border border-slate-300 focus:border-[#0E4DA4] focus:ring-2 focus:ring-[#0E4DA4]/20 outline-none text-xs sm:text-sm font-semibold">
                </div>
            </div>
        </div>

        <!-- 2. Course & Program Details -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200/90 shadow-sm space-y-4">
            <h2 class="text-base font-black text-slate-900 flex items-center gap-2 pb-3 border-b border-slate-100">
                <span class="w-2 h-5 bg-[#0E4DA4] rounded-full inline-block"></span>
                تفاصيل البرنامج التدريبي (Training Details)
            </h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">
                        رقم مسلسل الشهادة (Certificate Serial No) <span class="text-red-500">*</span>
                    </label>
                    <input type="text" 
                           name="certificate_serial" 
                           value="{{ old('certificate_serial', $trainingCertificate->certificate_serial) }}"
                           required 
                           class="w-full px-3 py-2.5 rounded-xl border border-slate-300 focus:border-[#0E4DA4] focus:ring-2 focus:ring-[#0E4DA4]/20 outline-none text-xs sm:text-sm font-bold font-en text-[#0E4DA4]">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">
                        مجال التدريب (Training Scope) <span class="text-red-500">*</span>
                    </label>
                    <input type="text" 
                           name="training_scope" 
                           value="{{ old('training_scope', $trainingCertificate->training_scope) }}"
                           required 
                           class="w-full px-3 py-2.5 rounded-xl border border-slate-300 focus:border-[#0E4DA4] focus:ring-2 focus:ring-[#0E4DA4]/20 outline-none text-xs sm:text-sm">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">
                        عنوان البرنامج / الدورة (Program Title / Course) <span class="text-red-500">*</span>
                    </label>
                    <input type="text" 
                           name="program_title" 
                           value="{{ old('program_title', $trainingCertificate->program_title) }}"
                           required 
                           class="w-full px-3 py-2.5 rounded-xl border border-slate-300 focus:border-[#0E4DA4] focus:ring-2 focus:ring-[#0E4DA4]/20 outline-none text-xs sm:text-sm font-bold text-slate-800">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">
                        عدد الساعات التدريبية (No. of Hours) <span class="text-red-500">*</span>
                    </label>
                    <input type="number" 
                           name="hours" 
                           value="{{ old('hours', $trainingCertificate->hours) }}"
                           required 
                           min="1" 
                           max="1000"
                           class="w-full px-3 py-2.5 rounded-xl border border-slate-300 focus:border-[#0E4DA4] outline-none text-xs sm:text-sm font-bold font-en">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">
                        تاريخ الشهادة (Certificate Date) <span class="text-red-500">*</span>
                    </label>
                    <input type="date" 
                           name="issue_date" 
                           value="{{ old('issue_date', $trainingCertificate->issue_date->format('Y-m-d')) }}"
                           required 
                           class="w-full px-3 py-2.5 rounded-xl border border-slate-300 focus:border-[#0E4DA4] outline-none text-xs sm:text-sm font-en">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">
                        تاريخ انتهاء الصلاحية (Expire on)
                    </label>
                    <input type="date" 
                           name="expiry_date" 
                           value="{{ old('expiry_date', $trainingCertificate->expiry_date?->format('Y-m-d')) }}"
                           class="w-full px-3 py-2.5 rounded-xl border border-slate-300 focus:border-[#0E4DA4] outline-none text-xs sm:text-sm font-en">
                </div>
            </div>
        </div>

        <!-- 3. Signatures & Accreditation -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200/90 shadow-sm space-y-4">
            <h2 class="text-base font-black text-slate-900 flex items-center gap-2 pb-3 border-b border-slate-100">
                <span class="w-2 h-5 bg-amber-500 rounded-full inline-block"></span>
                الاعتمادات والتوقيعات (Signatures & Accreditation)
            </h2>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <div class="flex items-center justify-between mb-1">
                        <label class="block text-xs font-bold text-slate-700">
                            {{ __('المدرب المعتمد (Trainer)') }} <span class="text-red-500">*</span>
                        </label>
                        <button type="button" class="text-[10px] text-[#0E4DA4] font-bold hover:underline cursor-pointer" @click="customInstructor = !customInstructor">
                            <span x-show="!customInstructor">{{ __('+ مدرب آخر') }}</span>
                            <span x-show="customInstructor">{{ __('قائمة المدربين') }}</span>
                        </button>
                    </div>

                    <input type="hidden" name="instructor_id" id="instructor_id_hidden" value="{{ old('instructor_id', $trainingCertificate->instructor_id) }}">

                    <div x-show="!customInstructor">
                        <select id="instructor_select" @change="onInstructorSelect($event)" 
                                class="w-full px-3 py-2.5 rounded-xl border border-slate-300 focus:border-[#0E4DA4] outline-none text-xs sm:text-sm bg-white font-bold">
                            <option value="">{{ $trainingCertificate->instructor_name }}</option>
                            <optgroup label="{{ __('قائمة المدربين المعتمدين') }}">
                                @foreach($instructors as $inst)
                                    <option value="{{ $inst['name'] }}" 
                                            data-name="{{ $inst['name'] }}"
                                            {{ old('instructor_name', $trainingCertificate->instructor_name) === $inst['name'] ? 'selected' : '' }}>
                                        {{ $inst['name'] }} &mdash; {{ $inst['title_ar'] }}
                                    </option>
                                @endforeach
                            </optgroup>
                            @if(isset($users) && $users->isNotEmpty())
                                <optgroup label="{{ __('فريق العمل / المستخدمين') }}">
                                    @foreach($users as $u)
                                        <option value="{{ $u->name }}" data-name="{{ $u->name }}" data-user-id="{{ $u->id }}">
                                            {{ $u->name }} ({{ $u->email }})
                                        </option>
                                    @endforeach
                                </optgroup>
                            @endif
                            <option value="custom">&#9998; {{ __('+ مدرب آخر (إدخال يدوي)') }}</option>
                        </select>
                    </div>

                    <div :class="customInstructor ? 'mt-1' : 'hidden'">
                        <input type="text" 
                               name="instructor_name" 
                               id="instructor_name_input"
                               value="{{ old('instructor_name', $trainingCertificate->instructor_name) }}"
                               required 
                               placeholder="{{ __('اكتب اسم المدرب المعتمد...') }}"
                               class="w-full px-3 py-2.5 rounded-xl border border-amber-300 bg-amber-50/50 outline-none text-xs sm:text-sm font-semibold">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">
                        مدير التدريب (Training Manager) <span class="text-red-500">*</span>
                    </label>
                    <input type="text" 
                           name="training_manager_name" 
                           value="{{ old('training_manager_name', $trainingCertificate->training_manager_name) }}"
                           required 
                           class="w-full px-3 py-2.5 rounded-xl border border-slate-300 focus:border-[#0E4DA4] outline-none text-xs sm:text-sm font-semibold">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">
                        حالة الشهادة (Status) <span class="text-red-500">*</span>
                    </label>
                    <select name="status" 
                            class="w-full px-3 py-2.5 rounded-xl border border-slate-300 focus:border-[#0E4DA4] outline-none text-xs sm:text-sm bg-white font-bold">
                        <option value="issued" {{ old('status', $trainingCertificate->status) === 'issued' ? 'selected' : '' }}>{{ __('معتمدة ومصدرة (Issued)') }}</option>
                        <option value="draft" {{ old('status', $trainingCertificate->status) === 'draft' ? 'selected' : '' }}>{{ __('مسودة (Draft)') }}</option>
                        <option value="revoked" {{ old('status', $trainingCertificate->status) === 'revoked' ? 'selected' : '' }}>{{ __('ملغاة (Revoked)') }}</option>
                    </select>
                </div>

                <div class="sm:col-span-3">
                    <label class="block text-xs font-bold text-slate-700 mb-1">
                        نص الاعتماد والجهات المانحة (Accreditation Statement)
                    </label>
                    <textarea name="accreditation_text" 
                              rows="2"
                              class="w-full px-3 py-2 rounded-xl border border-slate-300 focus:border-[#0E4DA4] outline-none text-xs">{{ old('accreditation_text', $trainingCertificate->accreditation_text) }}</textarea>
                </div>
            </div>
        </div>

        <!-- Submit Bar -->
        <div class="flex items-center justify-end gap-3 pt-2">
            <a href="{{ route('training-certificates.show', $trainingCertificate) }}" 
               class="px-5 py-3 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 font-bold text-xs sm:text-sm transition">
                إلغاء
            </a>
            <button type="submit" 
                    class="px-8 py-3 rounded-xl bg-[#0E4DA4] hover:bg-[#0a3a7d] text-white font-black text-sm shadow-lg shadow-[#0E4DA4]/30 transition duration-200 flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                <span>{{ __('حفظ التعديلات') }}</span>
            </button>
        </div>

    </form>

</div>
@endsection

