@props([
    'sidebar' => false,
])

@if($sidebar)
    <flux:sidebar.brand name="Liga" {{ $attributes }}>
        <x-slot name="logo" class="flex aspect-square size-9 items-center justify-center rounded-md bg-white text-accent-foreground shadow-sm ring-1 ring-black/5 dark:bg-zinc-900">
            <x-app-logo-icon class="size-6" />
        </x-slot>
    </flux:sidebar.brand>
@else
    <flux:brand name="Liga" {{ $attributes }}>
        <x-slot name="logo" class="flex aspect-square size-9 items-center justify-center rounded-md bg-white text-accent-foreground shadow-sm ring-1 ring-black/5 dark:bg-zinc-900">
            <x-app-logo-icon class="size-6" />
        </x-slot>
    </flux:brand>
@endif
