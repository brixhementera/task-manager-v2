@props(['title', 'description' => null])

<div class="px-6 py-14 text-center">
    <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100 text-inkSoft">
        {{ $icon ?? '' }}
    </div>

    <h3 class="mt-4 text-sm font-semibold text-slate-900">{{ $title }}</h3>

    @if ($description)
        <p class="mt-1 text-sm text-slate-500">{{ $description }}</p>
    @endif

    @isset($action)
        <div class="mt-5 flex justify-center">{{ $action }}</div>
    @endisset
</div>
