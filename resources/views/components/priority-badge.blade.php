@props(['priority'])

@php
    $config = match ($priority) {
        'low' => ['label' => 'Low', 'class' => 'bg-inkMuted-50 text-inkMuted'],
        'medium' => ['label' => 'Medium', 'class' => 'bg-warning-50 text-warning-600'],
        'high' => ['label' => 'High', 'class' => 'bg-danger-50 text-danger-600'],
        default => ['label' => ucfirst((string) $priority), 'class' => 'bg-inkMuted-50 text-inkMuted'],
    };
@endphp

<span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold {{ $config['class'] }}">
    {{ $config['label'] }}
</span>
