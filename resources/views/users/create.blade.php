@extends('layouts.app')

@section('title', 'إضافة مستخدم جديد وتحديد الصلاحيات - New User')

@section('content')
<form method="POST" action="{{ route('users.store') }}" enctype="multipart/form-data" class="space-y-6" x-data="{
    selectedRole: '{{ old('role_id', $roles->first()?->id) }}',
    toggleModule(moduleKey, check) {
        document.querySelectorAll('.perm-module-' + moduleKey).forEach(el => el.checked = check);
    }
}">
    @csrf

    <!-- Odoo Enterprise Form Control Panel -->
    <div class="bg-white border-b border-slate-200 sticky top-12 z-30 shadow-2xs">
      
    </div>

    <!-- Main Form Sheet -->
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

        <!-- Section 1: User Account & Profile Information -->
        <div class="bg-white border border-slate-200 rounded-xl p-6 shadow-xs space-y-6">
            <div class="border-b border-slate-100 pb-3 flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-extrabold text-slate-900">{{ __('البيانات الأساسية للحساب (General Information)') }}</h3>
                    <p class="text-xs text-slate-500">{{ __('معلومات تسجيل الدخول والتواصل الخاصة بالمستخدم أو المهندس الفاحص.') }}</p>
                </div>
                <span class="text-[10px] font-bold px-2.5 py-1 rounded-full bg-purple-50 text-[#714B67] border border-purple-200 font-en">
                    Profile Sheet
                </span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                
                <!-- Full Name -->
                <div>
                    <label for="name" class="block text-xs font-bold text-slate-700 mb-1">
                        الاسم الكامل (Full Name) <span class="text-red-500">*</span>
                    </label>
                    <input type="text" 
                           name="name" 
                           id="name" 
                           value="{{ old('name') }}" 
                           required 
                           placeholder="{{ __('مثال: م. أحمد عبد العزيز') }}" 
                           class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs focus:ring-2 focus:ring-[#714B67] focus:border-[#714B67] outline-hidden transition">
                    @error('name')
                        <p class="text-red-600 text-[11px] mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Email Address -->
                <div>
                    <label for="email" class="block text-xs font-bold text-slate-700 mb-1">
                        البريد الإلكتروني (Email Address) <span class="text-red-500">*</span>
                    </label>
                    <input type="email" 
                           name="email" 
                           id="email" 
                           value="{{ old('email') }}" 
                           required 
                           dir="ltr"
                           placeholder="inspector@safero-eg.com" 
                           class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs focus:ring-2 focus:ring-[#714B67] focus:border-[#714B67] outline-hidden font-en transition text-left">
                    @error('email')
                        <p class="text-red-600 text-[11px] mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password -->
                <div>
                    <label for="password" class="block text-xs font-bold text-slate-700 mb-1">
                        كلمة المرور (Password) <span class="text-red-500">*</span>
                    </label>
                    <input type="password" 
                           name="password" 
                           id="password" 
                           required 
                           dir="ltr"
                           placeholder="••••••••" 
                           class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs focus:ring-2 focus:ring-[#714B67] focus:border-[#714B67] outline-hidden transition text-left">
                    <span class="text-[10px] text-slate-400 mt-1 block">{{ __('8 أحرف على الأقل، تتضمن أحرفاً وأرقاماً.') }}</span>
                    @error('password')
                        <p class="text-red-600 text-[11px] mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password Confirmation -->
                <div>
                    <label for="password_confirmation" class="block text-xs font-bold text-slate-700 mb-1">
                        تأكيد كلمة المرور (Confirm Password) <span class="text-red-500">*</span>
                    </label>
                    <input type="password" 
                           name="password_confirmation" 
                           id="password_confirmation" 
                           required 
                           dir="ltr"
                           placeholder="••••••••" 
                           class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs focus:ring-2 focus:ring-[#714B67] focus:border-[#714B67] outline-hidden transition text-left">
                </div>

                <!-- Phone Number -->
                <div>
                    <label for="phone" class="block text-xs font-bold text-slate-700 mb-1">
                        رقم الهاتف / الجوال (Phone Number)
                    </label>
                    <input type="text" 
                           name="phone" 
                           id="phone" 
                           value="{{ old('phone') }}" 
                           dir="ltr"
                           placeholder="+20 100 000 0000" 
                           class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs focus:ring-2 focus:ring-[#714B67] focus:border-[#714B67] outline-hidden font-en transition text-left">
                </div>

                <!-- Account Active Status -->
                <div class="flex items-center pt-5">
                    <label class="relative flex items-center gap-2.5 cursor-pointer">
                        <input type="checkbox" 
                               name="is_active" 
                               value="1" 
                               {{ old('is_active', '1') == '1' ? 'checked' : '' }}
                               class="rounded border-slate-300 text-[#714B67] focus:ring-[#714B67] w-4 h-4 cursor-pointer">
                        <span class="text-xs font-bold text-slate-800">{{ __('الحساب مفعل وجاهز للتشغيل والولوج الفوري (Active Account)') }}</span>
                    </label>
                </div>

                <!-- Job Title Arabic -->
                <div>
                    <label for="job_title_ar" class="block text-xs font-bold text-slate-700 mb-1">
                        المسمى الوظيفي بالعربية (Job Title - Arabic)
                    </label>
                    <input type="text" 
                           name="job_title_ar" 
                           id="job_title_ar" 
                           value="{{ old('job_title_ar') }}" 
                           placeholder="{{ __('مثال: فاحص معتمد للأوناش والروافع') }}" 
                           class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs focus:ring-2 focus:ring-[#714B67] focus:border-[#714B67] outline-hidden transition">
                </div>

                <!-- Job Title English -->
                <div>
                    <label for="job_title_en" class="block text-xs font-bold text-slate-700 mb-1">
                        المسمى الوظيفي بالإنجليزية (Job Title - English)
                    </label>
                    <input type="text" 
                           name="job_title_en" 
                           id="job_title_en" 
                           value="{{ old('job_title_en') }}" 
                           dir="ltr"
                           placeholder="e.g. Certified LOLER Lifting Inspector" 
                           class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs focus:ring-2 focus:ring-[#714B67] focus:border-[#714B67] outline-hidden font-en transition text-left">
                </div>

                <!-- Inspector Digital Signature Upload -->
                <div class="col-span-1 md:col-span-2 pt-3 border-t border-slate-100" x-data="{ signaturePreview: null }">
                    <label class="block text-xs font-bold text-slate-800 mb-0.5">
                        ✍️ توقيع المهندس الفاحص المعتمد (Inspector Digital Signature)
                    </label>
                    <p class="text-[11px] text-slate-500 mb-2">
                        ارفع صورة توقيع المهندس (PNG بخلفية شفافة مفضلة أو JPG/SVG). يتم وضع هذا التوقيع تلقائياً في خانة توقيع الفاحص بالشهادات عند اختيار هذا المهندس.
                    </p>
                    <div class="flex flex-wrap items-center gap-4">
                        <label class="cursor-pointer inline-flex items-center gap-2 px-3.5 py-2 rounded-lg border border-slate-300 bg-slate-50 hover:bg-slate-100 text-xs font-bold text-slate-700 transition">
                            <svg class="w-4 h-4 text-[#714B67]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                            <span>{{ __('رفع صورة التوقيع...') }}</span>
                            <input type="file" 
                                   name="signature" 
                                   accept="image/png,image/jpeg,image/svg+xml,image/webp" 
                                   class="hidden" 
                                   @change="const file = $event.target.files[0]; if (file) { const reader = new FileReader(); reader.onload = (e) => signaturePreview = e.target.result; reader.readAsDataURL(file); }">
                        </label>
                        <template x-if="signaturePreview">
                            <div class="flex items-center gap-3 p-1.5 bg-emerald-50 border border-emerald-200 rounded-lg">
                                <img :src="signaturePreview" alt="معاينة التوقيع" class="h-10 max-w-[140px] object-contain">
                                <span class="text-[11px] font-bold text-emerald-700">{{ __('جاهز للحفظ') }}</span>
                            </div>
                        </template>
                    </div>
                    @error('signature')
                        <p class="text-red-600 text-[11px] mt-1">{{ $message }}</p>
                    @enderror
                </div>

            </div>
        </div>

        <!-- Section 2: Primary Role Selection -->
        <div class="bg-white border border-slate-200 rounded-xl p-6 shadow-xs space-y-4">
            <div class="border-b border-slate-100 pb-3 flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-extrabold text-slate-900">{{ __('الدور الوظيفي الرئيسي (Predefined System Role)') }}</h3>
                    <p class="text-xs text-slate-500">{{ __('اختر دوراً قياسياً لتطبيق حزمة الصلاحيات القياسية تلقائياً، مع إمكانية التخصيص الإضافي أدناه.') }}</p>
                </div>
                <a href="{{ route('roles.index') }}" target="_blank" class="text-xs font-bold text-[#714B67] hover:underline flex items-center gap-1">
                    <span>{{ __('إدارة حزم الأدوار') }}</span>
                    <svg class="w-3 h-3 rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                @foreach($roles as $role)
                    <label class="relative flex flex-col p-4 rounded-xl border-2 cursor-pointer transition select-none"
                           :class="selectedRole == '{{ $role->id }}' ? 'border-[#714B67] bg-purple-50/50 shadow-xs' : 'border-slate-200 hover:border-slate-300 bg-white'">
                        
                        <div class="flex items-center justify-between mb-1.5">
                            <input type="radio" 
                                   name="role_id" 
                                   value="{{ $role->id }}" 
                                   x-model="selectedRole" 
                                   class="text-[#714B67] focus:ring-[#714B67]">
                            <span class="text-[10px] font-mono font-bold text-slate-400 uppercase">{{ $role->name }}</span>
                        </div>

                        <span class="font-bold text-xs text-slate-900 block mb-0.5">{{ $role->label() }}</span>
                        <span class="text-[10px] text-slate-400 font-en block mb-2">{{ $role->label_en }}</span>
                        <p class="text-[11px] text-slate-600 line-clamp-2 leading-relaxed">{{ $role->description() }}</p>
                    </label>
                @endforeach
            </div>
        </div>

        <!-- Section 3: Dynamic Permissions Matrix (Auto-discovered Modules) -->
        <div class="bg-white border border-slate-200 rounded-xl p-6 shadow-xs space-y-6">
            <div class="border-b border-slate-100 pb-3 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <div>
                    <h3 class="text-sm font-extrabold text-slate-900">{{ __('مصفوفة الصلاحيات المتقدمة (Dynamic Permissions Matrix)') }}</h3>
                    <p class="text-xs text-slate-500">{{ __('يتم قراءة هذه المديولات تلقائياً عبر محرك الاكتشاف. يمكنك منح صلاحيات مخصصة مباشرة لهذا المستخدم.') }}</p>
                </div>
                <div class="flex items-center gap-2 text-xs">
                    <span class="text-slate-400 text-[11px]">المديولات المكتشفة: {{ count($matrix) }} مديول</span>
                </div>
            </div>

            <div class="space-y-6">
                @foreach($matrix as $moduleKey => $module)
                    <div class="border border-slate-200 rounded-xl overflow-hidden bg-slate-50/50">
                        
                        <!-- Module Header Strip -->
                        <div class="p-3.5 bg-white border-b border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                            <div class="flex items-center gap-3">
                                <div class="w-7 h-7 rounded bg-slate-100 p-1 flex items-center justify-center shrink-0 border border-slate-200">
                                    <img src="{{ asset($module['icon']) }}" alt="{{ $module['name_en'] }}" class="w-4 h-4 object-contain">
                                </div>
                                <div>
                                    <span class="text-xs font-extrabold text-slate-900">{{ $module['name_ar'] }}</span>
                                    <span class="text-[10px] text-slate-400 font-en block">{{ $module['name_en'] }}</span>
                                </div>
                            </div>

                            <!-- Module Quick Select / Deselect All -->
                            <div class="flex items-center gap-2 text-xs">
                                <button type="button" 
                                        @click="toggleModule('{{ $moduleKey }}', true)" 
                                        class="px-2 py-0.5 rounded bg-slate-100 hover:bg-slate-200 text-slate-700 text-[11px] font-bold transition">
                                    {{ __('تحديد الكل') }}
                                </button>
                                <button type="button" 
                                        @click="toggleModule('{{ $moduleKey }}', false)" 
                                        class="px-2 py-0.5 rounded bg-slate-100 hover:bg-slate-200 text-slate-700 text-[11px] font-bold transition">
                                    إلغاء التحديد
                                </button>
                            </div>
                        </div>

                        <!-- Permissions Grid for This Module -->
                        <div class="p-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 bg-white">
                            @foreach($module['permissions'] as $perm)
                                <label class="flex items-start gap-2.5 p-2.5 rounded-lg border border-slate-100 hover:border-slate-300 hover:bg-slate-50/80 transition cursor-pointer select-none">
                                    <input type="checkbox" 
                                           name="permissions[]" 
                                           value="{{ $perm['id'] }}" 
                                           {{ in_array($perm['id'], old('permissions', [])) ? 'checked' : '' }}
                                           class="perm-module-{{ $moduleKey }} mt-0.5 rounded border-slate-300 text-[#714B67] focus:ring-[#714B67] w-4 h-4 cursor-pointer">
                                    <div>
                                        <span class="block text-xs font-bold text-slate-800 leading-tight">{{ $perm['label_ar'] }}</span>
                                        <span class="block text-[10px] text-slate-400 font-en mt-0.5">{{ $perm['label_en'] }}</span>
                                        <span class="inline-block mt-1 font-mono text-[9px] text-slate-400 bg-slate-100 px-1.5 py-0.2 rounded">{{ $perm['name'] }}</span>
                                    </div>
                                </label>
                            @endforeach
                        </div>

                    </div>
                @endforeach
            </div>
        </div>

    </div>
</form>
@endsection

