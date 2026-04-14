@props([
    'title',
    'description',
])

<div class="flex w-full flex-col text-center">
    <p class="text-xs font-semibold uppercase tracking-[0.3em] text-zinc-500 dark:text-zinc-400">Acesso</p>
    <flux:heading size="xl" class="mt-3 !text-zinc-900 dark:!text-zinc-50">{{ $title }}</flux:heading>
    <flux:subheading class="mt-2 !text-zinc-600 dark:!text-zinc-300">{{ $description }}</flux:subheading>
</div>
