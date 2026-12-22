
@php
    $classes = [
        'amber' => 'bg-amber-100 text-amber-800 ring-amber-200',
        'green' => 'bg-emerald-100 text-emerald-800 ring-emerald-200',
        'red'   => 'bg-red-100 text-red-800 ring-red-200',
        'gray'  => 'bg-slate-100 text-slate-700 ring-slate-200',
        'blue'  => 'bg-sky-100 text-sky-800 ring-sky-200',
    ];
@endphp
<span class="inline-flex items-center whitespace-nowrap rounded-full px-2.5 py-0.5 text-xs font-bold ring-1 ring-inset {{ $classes[$color] ?? $classes['gray'] }}">{{ $label }}</span>