@props([
    'icon'  => 'inbox',
    'title' => 'Belum ada data',
    'desc'  => null,
    'href'  => null,
    'cta'   => null,
])

<div class="flex flex-col items-center justify-center px-6 py-14 text-center">
    <span class="flex h-16 w-16 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
        <x-icon :name="$icon" class="h-8 w-8" />
    </span>
    <p class="mt-4 text-base font-bold text-slate-700">{{ $title }}</p>
    @if($desc)
        <p class="mt-1 max-w-xs text-sm text-slate-400">{{ $desc }}</p>
    @endif
    @if($href && $cta)
        <a href="{{ $href }}" class="btn-primary mt-5">
            <x-icon name="plus" class="h-4 w-4" width="2.2" />
            {{ $cta }}
        </a>
    @endif
</div>
