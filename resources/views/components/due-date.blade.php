@props(['date' => null, 'status' => null])

@php
    $isDone = $status === 'done';
@endphp

@if (! $date)
    <span class="inline-flex items-center gap-1.5 text-sm text-slate-500">
        <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
        </svg>
        No due date
    </span>
@elseif (! $isDone && $date->isToday())
    <span class="inline-flex items-center gap-1.5 text-sm font-semibold text-amber-600">
        <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        Due today
    </span>
@elseif (! $isDone && $date->isPast())
    <span class="inline-flex items-center gap-1.5 text-sm font-semibold text-red-600" title="Due {{ $date->format('M j, Y') }}">
        <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
        </svg>
        Overdue · {{ $date->format('M j') }}
    </span>
@else
    <span class="inline-flex items-center gap-1.5 text-sm text-slate-500">
        <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
        </svg>
        {{ $date->format('M j, Y') }}
    </span>
@endif
