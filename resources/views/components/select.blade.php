@props(['disabled' => false])

<select @disabled($disabled) {{ $attributes->merge(['class' => 'block w-full rounded-md border-slate-300 bg-white shadow-sm focus:border-signalIndigo-500 focus:ring-signalIndigo-500 sm:text-sm']) }}>
    {{ $slot }}
</select>
