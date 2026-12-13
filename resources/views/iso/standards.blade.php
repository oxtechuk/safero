@extends('layouts.app')

@section('title', __('المواصفات القياسية للأيزو'))

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-5 pb-10" x-data="{ showAdd: false }">

    @include('iso.partials.nav')

    @if(session('success'))
        <div class="p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-[#006837] text-xs font-bold">{{ session('success') }}</div>
    @endif

    <div class="flex items-center justify-between flex-wrap gap-3">
        <div>
            <h1 class="text-lg font-black text-slate-900">{{ __('إدارة المواصفات القياسية والتوسعة') }}</h1>
            <p class="text-xs text-slate-500">{{ __('تفعيل أو إضافة مواصفات الأيزو والبنود المرجعية المطبقة في الشركة') }}</p>
        </div>
        <button type="button" @click="showAdd = !showAdd"
                class="px-4 py-2 rounded-xl bg-[#0E4DA4] hover:bg-[#0a3a7d] text-white text-xs font-bold shadow-2xs transition">
            + {{ __('إضافة مواصفة جديدة') }}
        </button>
    </div>

    <!-- Add Standard Form -->
    <form x-show="showAdd" x-cloak method="POST" action="{{ route('iso.standards.store') }}"
          class="bg-white rounded-xl border border-slate-200 p-4 shadow-2xs grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 text-xs">
        @csrf
        <div>
            <label class="block font-bold text-slate-700 mb-1">{{ __('كود المواصفة *') }}</label>
            <input type="text" name="code" required placeholder="ISO27001" class="w-full px-3 py-1.5 rounded-lg border border-slate-300 font-en outline-none focus:border-[#0E4DA4]">
        </div>
        <div>
            <label class="block font-bold text-slate-700 mb-1">{{ __('الاسم بالعربية *') }}</label>
            <input type="text" name="name_ar" required placeholder="نظام إدارة أمن المعلومات" class="w-full px-3 py-1.5 rounded-lg border border-slate-300 outline-none focus:border-[#0E4DA4]">
        </div>
        <div>
            <label class="block font-bold text-slate-700 mb-1">{{ __('الاسم بالإنجليزية *') }}</label>
            <input type="text" name="name_en" required placeholder="Information Security MS" class="w-full px-3 py-1.5 rounded-lg border border-slate-300 font-en outline-none focus:border-[#0E4DA4]">
        </div>
        <div>
            <label class="block font-bold text-slate-700 mb-1">{{ __('الإصدار') }}</label>
            <input type="text" name="version" value="2026" class="w-full px-3 py-1.5 rounded-lg border border-slate-300 font-en outline-none focus:border-[#0E4DA4]">
        </div>
        <div class="sm:col-span-2 lg:col-span-3">
            <label class="block font-bold text-slate-700 mb-1">{{ __('النطاق') }}</label>
            <input type="text" name="scope" class="w-full px-3 py-1.5 rounded-lg border border-slate-300 outline-none focus:border-[#0E4DA4]">
        </div>
        <div class="flex items-end">
            <button type="submit" class="w-full px-4 py-2 rounded-lg bg-[#006837] hover:bg-[#00522c] text-white font-bold transition">
                {{ __('حفظ المواصفة') }}
            </button>
        </div>
    </form>

    <!-- Standards List -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        @foreach($standards as $std)
            <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-2xs space-y-3">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="px-2.5 py-0.5 rounded bg-blue-50 text-[#0E4DA4] font-en font-extrabold text-xs">{{ $std->code }}</span>
                            <span class="text-[11px] text-slate-400 font-en">{{ $std->version }}</span>
                        </div>
                        <h2 class="text-sm font-extrabold text-slate-900 mt-1.5">{{ $std->name_ar }}</h2>
                        <p class="text-[11px] text-slate-500 font-en">{{ $std->name_en }}</p>
                    </div>
                    <form method="POST" action="{{ route('iso.standards.toggle', $std) }}">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="px-3 py-1 rounded-lg text-xs font-bold transition {{ $std->is_active ? 'bg-emerald-50 text-[#006837] border border-emerald-200' : 'bg-slate-100 text-slate-600 border border-slate-200' }}">
                            {{ $std->is_active ? __('مفعّلة') : __('معطّلة') }}
                        </button>
                    </form>
                </div>

                @if($std->scope)
                    <p class="text-xs text-slate-600 bg-slate-50 p-2.5 rounded-lg border border-slate-100">{{ $std->scope }}</p>
                @endif

                <div class="flex flex-wrap gap-1.5 pt-1">
                    @foreach($std->clauses ?? [] as $cl)
                        <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-700 text-[10px] font-semibold">
                            <strong class="font-en text-[#0E4DA4]">{{ $cl['clause'] ?? '' }}</strong> {{ $cl['title_ar'] ?? '' }}
                        </span>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>

</div>
@endsection
