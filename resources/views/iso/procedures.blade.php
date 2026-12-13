@extends('layouts.app')

@section('title', __('الإجراءات والسياسات وتعليمات العمل'))

@section('content')
@php
    $proceduresJson = $procedures->map(fn ($p) => [
        'id' => $p->id,
        'code' => $p->code,
        'title' => $p->title,
        'category' => $p->category,
        'version' => $p->version,
        'status' => $p->status ?? 'active',
        'owner_role' => $p->owner_role,
        'owner_user_id' => $p->owner_user_id,
        'review_date' => $p->review_date?->format('Y-m-d'),
        'purpose' => $p->purpose,
        'scope' => $p->scope,
        'steps_text' => implode("\n", $p->steps ?? []),
        'controls_text' => implode("\n", $p->controls ?? []),
        'kpis_text' => implode("\n", $p->kpis ?? []),
        'updateUrl' => route('iso.procedures.update', $p),
    ])->keyBy('id');
@endphp

<script>
window.isoProceduresApp = function () {
    return {
        activeTab: 'procedures',
        showAdd: false,
        proceduresById: @json($proceduresJson),
        editingProc: null,
        openEdit(id) {
            const p = this.proceduresById[id];
            if (!p) return;
            this.editingProc = JSON.parse(JSON.stringify(p));
        },
        closeEdit() {
            this.editingProc = null;
        }
    };
};
</script>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-5 pb-10" x-data="isoProceduresApp()">

    @include('iso.partials.nav')

    @if(session('success'))
        <div class="p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-[#006837] text-xs font-bold">{{ session('success') }}</div>
    @endif

    <!-- Header + Selection Tabs + Filters -->
    <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-2xs space-y-3">
        <div class="flex items-center justify-between flex-wrap gap-3">
            <div class="flex items-center gap-1.5 bg-slate-100 p-1 rounded-xl">
                <button type="button" @click="activeTab = 'procedures'"
                        :class="activeTab === 'procedures' ? 'bg-[#0E4DA4] text-white shadow-xs' : 'text-slate-700 hover:bg-white'"
                        class="px-3.5 py-1.5 rounded-lg text-xs font-bold transition">
                    {{ __('الإجراءات') }} ({{ $procedures->count() }})
                </button>
                <button type="button" @click="activeTab = 'policies'"
                        :class="activeTab === 'policies' ? 'bg-[#0E4DA4] text-white shadow-xs' : 'text-slate-700 hover:bg-white'"
                        class="px-3.5 py-1.5 rounded-lg text-xs font-bold transition">
                    {{ __('السياسات') }} ({{ $policies->count() }})
                </button>
                <button type="button" @click="activeTab = 'wi'"
                        :class="activeTab === 'wi' ? 'bg-[#0E4DA4] text-white shadow-xs' : 'text-slate-700 hover:bg-white'"
                        class="px-3.5 py-1.5 rounded-lg text-xs font-bold transition">
                    {{ __('تعليمات العمل') }} ({{ $workInstructions->count() }})
                </button>
            </div>

            <button type="button" @click="showAdd = !showAdd"
                    class="px-3.5 py-2 rounded-xl bg-[#006837] hover:bg-[#00522c] text-white text-xs font-bold shadow-2xs transition">
                + {{ __('إجراء جديد') }}
            </button>
        </div>

        <form method="GET" action="{{ route('iso.procedures') }}" class="flex flex-wrap items-center gap-2 pt-2 border-t border-slate-100 text-xs">
            <input type="text" name="search" value="{{ $search }}" placeholder="{{ __('بحث بالكود أو العنوان...') }}"
                   class="flex-1 min-w-[200px] px-3 py-1.5 rounded-lg border border-slate-300 bg-slate-50 focus:bg-white outline-none focus:border-[#0E4DA4]">
            <select name="package" onchange="this.form.submit()" class="px-3 py-1.5 rounded-lg border border-slate-300 bg-white font-bold text-slate-700">
                <option value="">{{ __('كل الحزم') }}</option>
                <option value="shared" @selected($package === 'shared')>{{ __('مشتركة (Shared)') }}</option>
                <option value="specialized" @selected($package === 'specialized')>{{ __('تخصصية (Specialized)') }}</option>
                <option value="hr" @selected($package === 'hr')>{{ __('موارد بشرية (HR)') }}</option>
            </select>
            <select name="standard" onchange="this.form.submit()" class="px-3 py-1.5 rounded-lg border border-slate-300 bg-white font-bold text-slate-700 font-en">
                <option value="">{{ __('كل المواصفات') }}</option>
                @foreach($standards as $st)
                    <option value="{{ $st->code }}" @selected($standard === $st->code)>{{ $st->code }}</option>
                @endforeach
            </select>
            <button type="submit" class="px-4 py-1.5 rounded-lg bg-[#0E4DA4] text-white font-bold">{{ __('تصفية') }}</button>
            @if($search || $package || $standard)
                <a href="{{ route('iso.procedures') }}" class="px-3 py-1.5 rounded-lg bg-slate-100 text-slate-600 font-bold">{{ __('إلغاء') }}</a>
            @endif
        </form>
    </div>

    <!-- Add Procedure Form -->
    <form x-show="showAdd" x-cloak method="POST" action="{{ route('iso.procedures.store') }}"
          class="bg-white rounded-xl border border-slate-200 p-4 shadow-2xs space-y-3 text-xs">
        @csrf
        <div class="grid grid-cols-1 sm:grid-cols-4 gap-3">
            <div>
                <label class="block font-bold text-slate-700 mb-1">{{ __('كود الإجراء *') }}</label>
                <input type="text" name="code" required placeholder="SAF-P-44" class="w-full px-3 py-1.5 rounded-lg border border-slate-300 font-en outline-none">
            </div>
            <div class="sm:col-span-2">
                <label class="block font-bold text-slate-700 mb-1">{{ __('عنوان الإجراء *') }}</label>
                <input type="text" name="title" required class="w-full px-3 py-1.5 rounded-lg border border-slate-300 outline-none">
            </div>
            <div>
                <label class="block font-bold text-slate-700 mb-1">{{ __('المسؤول / المالك') }}</label>
                <select name="owner_user_id" class="w-full px-3 py-1.5 rounded-lg border border-slate-300 bg-white outline-none">
                    <option value="">-- {{ __('اختر مسؤولاً') }} --</option>
                    @foreach($users as $u)
                        <option value="{{ $u->id }}">{{ $u->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            <div>
                <label class="block font-bold text-slate-700 mb-1">{{ __('الفئة') }}</label>
                <input type="text" name="category" placeholder="التفتيش / الجودة" class="w-full px-3 py-1.5 rounded-lg border border-slate-300 outline-none">
            </div>
            <div>
                <label class="block font-bold text-slate-700 mb-1">{{ __('تاريخ المراجعة القادمة') }}</label>
                <input type="date" name="review_date" value="{{ now()->addYear()->format('Y-m-d') }}" class="w-full px-3 py-1.5 rounded-lg border border-slate-300 font-en outline-none">
            </div>
            <div>
                <label class="block font-bold text-slate-700 mb-1">{{ __('الإصدار') }}</label>
                <input type="text" name="version" value="01" class="w-full px-3 py-1.5 rounded-lg border border-slate-300 font-en outline-none">
            </div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
                <label class="block font-bold text-slate-700 mb-1">{{ __('الغرض والنطاق') }}</label>
                <textarea name="purpose" rows="2" class="w-full px-3 py-1.5 rounded-lg border border-slate-300 outline-none"></textarea>
            </div>
            <div>
                <label class="block font-bold text-slate-700 mb-1">{{ __('خطوات التنفيذ (سطر لكل خطوة)') }}</label>
                <textarea name="steps_text" rows="2" class="w-full px-3 py-1.5 rounded-lg border border-slate-300 outline-none"></textarea>
            </div>
        </div>
        <div class="flex justify-end">
            <button type="submit" class="px-5 py-2 rounded-lg bg-[#006837] hover:bg-[#00522c] text-white font-bold transition">{{ __('حفظ الإجراء') }}</button>
        </div>
    </form>

    <!-- 1. Procedures Table -->
    <div x-show="activeTab === 'procedures'" class="bg-white rounded-xl border border-slate-200 shadow-2xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-xs text-right">
                <thead class="bg-slate-50 text-slate-600 font-bold border-b border-slate-200">
                    <tr>
                        <th class="px-4 py-3">{{ __('الكود') }}</th>
                        <th class="px-4 py-3">{{ __('عنوان الإجراء') }}</th>
                        <th class="px-4 py-3">{{ __('المواصفات') }}</th>
                        <th class="px-4 py-3">{{ __('المسؤول') }}</th>
                        <th class="px-4 py-3 text-center">{{ __('تاريخ المراجعة') }}</th>
                        <th class="px-4 py-3 text-center">{{ __('طباعة PDF') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($procedures as $proc)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-4 py-3 font-mono font-bold text-[#0E4DA4] whitespace-nowrap">{{ $proc->code }}</td>
                            <td class="px-4 py-3">
                                <div class="font-bold text-slate-900">{{ $proc->title }}</div>
                                <div class="text-[11px] text-slate-500">{{ $proc->category }}</div>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex flex-wrap gap-1">
                                    @foreach($proc->standards ?? [] as $s)
                                        <span class="px-1.5 py-0.5 rounded bg-slate-100 text-slate-700 font-en text-[10px] font-bold">{{ $s }}</span>
                                    @endforeach
                                </div>
                            </td>
                            <td class="px-4 py-3 text-slate-700">{{ $proc->ownerUser?->name ?? $proc->owner_role }}</td>
                            <td class="px-4 py-3 text-center font-en {{ $proc->review_date?->isPast() ? 'text-red-600 font-bold' : 'text-slate-600' }}">
                                {{ $proc->review_date?->format('Y-m-d') ?: '—' }}
                            </td>
                            <td class="px-4 py-3 text-center">
                                <div class="inline-flex items-center gap-1.5">
                                    <button type="button" @click="openEdit({{ $proc->id }})"
                                            class="px-2.5 py-1 rounded-lg bg-blue-50 hover:bg-blue-100 text-[#0E4DA4] border border-blue-200 font-bold text-[11px] transition">
                                        {{ __('تعديل') }}
                                    </button>
                                    <a href="{{ route('iso.procedures.pdf', $proc) }}" target="_blank"
                                       class="px-2.5 py-1 rounded-lg border border-slate-200 hover:bg-slate-100 text-slate-700 font-bold text-[11px] transition">
                                        PDF
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-8 text-center text-slate-400">{{ __('لا توجد إجراءات مطابقة.') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- 2. Policies Grid -->
    <div x-show="activeTab === 'policies'" x-cloak class="grid grid-cols-1 md:grid-cols-2 gap-4">
        @foreach($policies as $pol)
            <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-2xs space-y-2">
                <div class="flex items-center justify-between">
                    <span class="px-2 py-0.5 rounded bg-emerald-50 text-[#006837] font-mono font-bold text-[11px]">{{ $pol->code }}</span>
                    <span class="text-[11px] text-slate-400 font-en">{{ $pol->effective_date?->format('Y-m-d') }}</span>
                </div>
                <h3 class="text-sm font-extrabold text-slate-900">{{ $pol->title }}</h3>
                <p class="text-xs text-slate-600">{{ $pol->summary }}</p>
                @if(!empty($pol->commitments))
                    <ul class="list-disc list-inside text-[11px] text-slate-600 space-y-0.5 pt-1 border-t border-slate-100">
                        @foreach($pol->commitments as $c)
                            <li>{{ $c }}</li>
                        @endforeach
                    </ul>
                @endif
            </div>
        @endforeach
    </div>

    <!-- 3. Work Instructions Grid -->
    <div x-show="activeTab === 'wi'" x-cloak class="grid grid-cols-1 md:grid-cols-2 gap-4">
        @foreach($workInstructions as $wi)
            <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-2xs space-y-2.5">
                <div class="flex items-center justify-between">
                    <span class="px-2 py-0.5 rounded bg-blue-50 text-[#0E4DA4] font-mono font-bold text-[11px]">{{ $wi->code }}</span>
                    <span class="text-[11px] text-slate-500 font-semibold">{{ $wi->department }}</span>
                </div>
                <h3 class="text-sm font-extrabold text-slate-900">{{ $wi->title }}</h3>
                @if($wi->safety_notes)
                    <div class="p-2 rounded-lg bg-amber-50 border border-amber-200 text-amber-900 text-[11px] font-semibold">
                        {{ $wi->safety_notes }}
                    </div>
                @endif
                @if(!empty($wi->steps))
                    <ol class="list-decimal list-inside text-xs text-slate-600 space-y-1">
                        @foreach($wi->steps as $step)
                            <li>{{ $step }}</li>
                        @endforeach
                    </ol>
                @endif
            </div>
        @endforeach
    </div>

    <!-- Edit Procedure Modal -->
    <div x-show="editingProc !== null" x-cloak
         class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4 overflow-y-auto">
        <div class="bg-white rounded-2xl border border-slate-200 shadow-xl max-w-4xl w-full max-h-[90vh] overflow-y-auto p-5 space-y-4" @click.away="closeEdit()">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <div>
                    <span class="px-2 py-0.5 rounded bg-blue-50 text-[#0E4DA4] font-mono font-bold text-xs" x-text="editingProc?.code"></span>
                    <h2 class="text-base font-black text-slate-900 mt-1">{{ __('تعديل الإجراء وكتابته') }}</h2>
                </div>
                <button type="button" @click="closeEdit()" class="w-8 h-8 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold">✕</button>
            </div>

            <form method="POST" :action="editingProc ? editingProc.updateUrl : '#'" class="space-y-3 text-xs">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 sm:grid-cols-4 gap-3">
                    <div class="sm:col-span-2">
                        <label class="block font-bold text-slate-700 mb-1">{{ __('عنوان الإجراء') }}</label>
                        <input type="text" name="title" x-model="editingProc.title" required class="w-full px-3 py-2 rounded-lg border border-slate-300 outline-none focus:border-[#0E4DA4] font-bold">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">{{ __('الإصدار') }}</label>
                        <input type="text" name="version" x-model="editingProc.version" class="w-full px-3 py-2 rounded-lg border border-slate-300 outline-none focus:border-[#0E4DA4] font-en">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">{{ __('الحالة') }}</label>
                        <select name="status" x-model="editingProc.status" class="w-full px-3 py-2 rounded-lg border border-slate-300 outline-none focus:border-[#0E4DA4]">
                            <option value="active">{{ __('معتمد (Active)') }}</option>
                            <option value="draft">{{ __('مسودة (Draft)') }}</option>
                            <option value="archived">{{ __('مؤرشف (Archived)') }}</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">{{ __('التصنيف') }}</label>
                        <input type="text" name="category" x-model="editingProc.category" class="w-full px-3 py-2 rounded-lg border border-slate-300 outline-none focus:border-[#0E4DA4]">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">{{ __('المسؤول / الإدارة المالكة') }}</label>
                        <input type="text" name="owner_role" x-model="editingProc.owner_role" class="w-full px-3 py-2 rounded-lg border border-slate-300 outline-none focus:border-[#0E4DA4]">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">{{ __('تاريخ المراجعة القادمة') }}</label>
                        <input type="date" name="review_date" x-model="editingProc.review_date" class="w-full px-3 py-2 rounded-lg border border-slate-300 outline-none focus:border-[#0E4DA4] font-en">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">{{ __('الهدف (Purpose)') }}</label>
                        <textarea name="purpose" rows="3" x-model="editingProc.purpose" class="w-full px-3 py-2 rounded-lg border border-slate-300 outline-none focus:border-[#0E4DA4]"></textarea>
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">{{ __('النطاق (Scope)') }}</label>
                        <textarea name="scope" rows="3" x-model="editingProc.scope" class="w-full px-3 py-2 rounded-lg border border-slate-300 outline-none focus:border-[#0E4DA4]"></textarea>
                    </div>
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">{{ __('خطوات التنفيذ (كل خطوة في سطر منفصل)') }}</label>
                    <textarea name="steps_text" rows="5" x-model="editingProc.steps_text" class="w-full px-3 py-2 rounded-lg border border-slate-300 outline-none focus:border-[#0E4DA4] leading-relaxed"></textarea>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">{{ __('الضوابط والمسؤوليات والتعريفات (سطر لكل بند)') }}</label>
                        <textarea name="controls_text" rows="4" x-model="editingProc.controls_text" class="w-full px-3 py-2 rounded-lg border border-slate-300 outline-none focus:border-[#0E4DA4] leading-relaxed"></textarea>
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">{{ __('مؤشرات الأداء KPIs (سطر لكل مؤشر)') }}</label>
                        <textarea name="kpis_text" rows="4" x-model="editingProc.kpis_text" class="w-full px-3 py-2 rounded-lg border border-slate-300 outline-none focus:border-[#0E4DA4] leading-relaxed"></textarea>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
                    <button type="button" @click="closeEdit()" class="px-4 py-2 rounded-xl border border-slate-200 bg-slate-50 hover:bg-slate-100 text-slate-700 font-bold">{{ __('إلغاء') }}</button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-[#006837] hover:bg-[#00522c] text-white font-bold shadow-xs transition">{{ __('حفظ تعديلات الإجراء') }}</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
