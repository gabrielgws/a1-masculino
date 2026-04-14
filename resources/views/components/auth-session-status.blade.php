@props([
    'status',
])

@if ($status)
    <div {{ $attributes->merge(['class' => 'rounded-2xl border border-[#8EDD65]/40 bg-[#8EDD65]/12 px-4 py-3 text-sm font-medium text-[#315526] dark:text-[#b0ee84]']) }}>
        {{ $status }}
    </div>
@endif
