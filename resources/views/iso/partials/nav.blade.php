@php
    $isoTabs = [
        ['route' => 'iso.index', 'label' => __('لوحة الأيزو والتنبيهات')],
        ['route' => 'iso.standards', 'label' => __('المواصفات القياسية')],
        ['route' => 'iso.procedures', 'label' => __('الإجراءات والسياسات')],
        ['route' => 'iso.forms', 'label' => __('النماذج الرقمية')],
        ['route' => 'iso.audits', 'label' => __('التدقيق و CAPA')],
        ['route' => 'iso.risks', 'label' => __('المخاطر والمعايرة')],
        ['route' => 'iso.employees', 'label' => __('كفاءات الموظفين')],
        ['route' => 'iso.alerts', 'label' => __('مركز التنبيهات')],
    ];
@endphp

<div class="bg-white border border-slate-200 rounded-2xl p-2 shadow-2xs flex flex-wrap items-center justify-between gap-2">
    <div class="flex flex-wrap items-center gap-1.5 bg-slate-100/80 p-1 rounded-xl">
        @foreach($isoTabs as $tab)
            @php $isActive = request()->routeIs($tab['route']); @endphp
            <a href="{{ route($tab['route']) }}"
               class="px-3.5 py-1.5 rounded-lg text-xs font-bold transition-all {{ $isActive ? 'bg-[#0E4DA4] text-white shadow-xs' : 'text-slate-600 hover:bg-white hover:text-slate-900' }}">
                {{ $tab['label'] }}
            </a>
        @endforeach
    </div>

    <div class="flex items-center gap-2 px-2">
        <span class="w-2 h-2 rounded-full bg-[#006837]"></span>
        <span class="text-[11px] font-bold text-slate-600 font-en">
            Safero IMS &bull; ISO 9001 / 14001 / 45001 / 21001 / 17020
        </span>
    </div>
</div>
