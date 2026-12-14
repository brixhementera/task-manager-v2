@props(['done' => 0, 'total' => 0, 'label' => null])

@php
    $total = max(0, (int) $total);
    $done = max(0, min($total, (int) $done));
    $percent = $total > 0 ? (int) round($done / $total * 100) : 0;
@endphp

<div {{ $attributes->merge(['class' => 'h-2 w-full overflow-hidden rounded-full bg-slate-100']) }}
     role="progressbar"
     aria-valuenow="{{ $percent }}"
     aria-valuemin="0"
     aria-valuemax="100"
     aria-label="{{ $label ?? $done.' of '.$total.' tasks complete' }}">
    @if ($percent > 0)
        <div class="h-full rounded-full bg-success transition-[width] duration-300 ease-out"
             style="width: {{ $percent }}%"></div>
    @endif
</div>
