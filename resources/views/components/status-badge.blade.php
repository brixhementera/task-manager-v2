@props(['status'])

@php
    $config = match ($status) {
        'todo' => ['label' => 'To do', 'class' => 'bg-inkMuted-50 text-inkMuted'],
        'in_progress' => ['label' => 'In progress', 'class' => 'bg-info-50 text-info-600'],
        'done' => ['label' => 'Done', 'class' => 'bg-success-50 text-success-600'],
        default => ['label' => ucfirst(str_replace('_', ' ', (string) $status)), 'class' => 'bg-warning-50 text-warning-600'],
    };
@endphp

<span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold {{ $config['class'] }}">
    <span class="h-1.5 w-1.5 rounded-full bg-current" aria-hidden="true"></span>
    {{ $config['label'] }}
</span>
