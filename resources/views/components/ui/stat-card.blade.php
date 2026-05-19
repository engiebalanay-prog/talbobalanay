@props(['label', 'value', 'description' => null, 'accent' => 'primary'])

@php
$dotColor = match($accent) {
    'amber'  => 'bg-amber-400',
    'green'  => 'bg-emerald-500',
    'red'    => 'bg-rose-500',
    'orange' => 'bg-orange-500',
    default  => 'bg-primary-500',
};
@endphp

<div {{ $attributes->merge(['class' => 'bg-white rounded-xl shadow-sm border border-gray-200 p-5']) }}>
    <div class="flex items-center gap-2 mb-2">
        <span class="h-2 w-2 rounded-full {{ $dotColor }}"></span>
        <p class="text-sm font-medium text-gray-500">{{ $label }}</p>
    </div>
    <p class="text-3xl font-extrabold text-gray-900">{{ $value }}</p>
    @if($description)
        <p class="text-sm text-gray-400 mt-1">{{ $description }}</p>
    @endif
</div>
