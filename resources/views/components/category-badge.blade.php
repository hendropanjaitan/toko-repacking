@props(['category'])

@php
    $map = [
        'ball'        => ['label' => 'Ball',          'class' => 'bg-violet-50 text-violet-700 ring-1 ring-inset ring-violet-200',   'dot' => 'bg-violet-500'],
        'repack_7000' => ['label' => 'Repack Sedang', 'class' => 'bg-emerald-50 text-emerald-700 ring-1 ring-inset ring-emerald-200','dot' => 'bg-emerald-500'],
        'repack_2000' => ['label' => 'Repack Kecil',  'class' => 'bg-amber-50 text-amber-700 ring-1 ring-inset ring-amber-200',      'dot' => 'bg-amber-500'],
    ];
    $c = $map[$category] ?? ['label' => ucfirst((string) $category), 'class' => 'bg-slate-100 text-slate-600 ring-1 ring-inset ring-slate-200', 'dot' => 'bg-slate-400'];
@endphp

<span class="badge {{ $c['class'] }}">
    <span class="h-1.5 w-1.5 rounded-full {{ $c['dot'] }}"></span>
    {{ $c['label'] }}
</span>
