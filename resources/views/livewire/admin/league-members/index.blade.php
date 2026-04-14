<div
    x-data="{ toastOpen: false, toastMessage: '' }"
    x-on:league-toast.window="
        toastMessage = $event.detail.message;
        toastOpen = true;
        setTimeout(() => toastOpen = false, 3200);
    "
    class="mx-auto flex w-full max-w-7xl flex-col gap-6"
>
    <div class="league-panel p-8">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.3em] text-[#5aa53a] dark:text-[#8EDD65]">Liga</p>
                <h1 class="mt-3 text-3xl font-semibold tracking-tight text-zinc-900 dark:text-zinc-100">
                    Participantes da liga
                </h1>
                <p class="mt-3 max-w-2xl text-sm leading-6 text-zinc-600 dark:text-zinc-300">
                    Adicione ou remova qualquer usuario da liga e resete as atribuicoes quando quiser iniciar uma nova edicao.
                </p>
            </div>

            <button
                type="button"
                wire:click="resetLeague"
                wire:confirm="Tem certeza que deseja resetar a liga? Isso vai remover todas as atribuicoes e zerar o ranking atual."
                class="league-button-danger"
            >
                <flux:icon name="arrow-path" class="size-4" />
                Resetar liga
            </button>
        </div>
    </div>

    <div
        x-cloak
        x-show="toastOpen"
        x-transition.opacity.duration.200ms
        class="fixed right-6 top-6 z-50 max-w-sm rounded-[1.5rem] border border-[#8EDD65]/40 bg-white px-5 py-4 text-sm font-semibold text-zinc-900 shadow-2xl shadow-black/15 dark:bg-zinc-900 dark:text-zinc-100"
    >
        <div class="flex items-start gap-3">
            <span class="mt-0.5 inline-flex size-8 items-center justify-center rounded-full bg-[#8EDD65]/20 text-[#5aa53a] dark:text-[#8EDD65]">
                <flux:icon name="check" class="size-4" />
            </span>
            <p x-text="toastMessage"></p>
        </div>
    </div>

    <div class="league-panel p-6">
        <div class="relative max-w-xl">
            <flux:icon name="magnifying-glass" class="pointer-events-none absolute left-4 top-1/2 size-4 -translate-y-1/2 text-zinc-400" />
            <input
                type="search"
                wire:model.live.debounce.300ms="search"
                class="league-input pl-11"
                placeholder="Buscar usuario..."
            >
        </div>

        <div class="mt-6 overflow-hidden rounded-3xl border border-zinc-200 bg-white dark:border-zinc-800 dark:bg-zinc-950">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-zinc-200 text-sm dark:divide-zinc-800">
                    <thead class="bg-zinc-50 text-left text-zinc-600 dark:bg-zinc-900 dark:text-zinc-300">
                        <tr>
                            <th class="px-5 py-4">Usuario</th>
                            <th class="px-5 py-4">Role</th>
                            <th class="px-5 py-4">Status na liga</th>
                            <th class="px-5 py-4 text-right">Acao</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100 bg-white dark:divide-zinc-800 dark:bg-zinc-950">
                        @foreach ($users as $user)
                            <tr class="transition hover:bg-zinc-50 dark:hover:bg-zinc-900/60">
                                <td class="px-5 py-4">
                                    <p class="font-semibold text-zinc-900 dark:text-zinc-100">{{ $user->name }}</p>
                                    <p class="text-xs text-zinc-500 dark:text-zinc-400">{{ $user->email }}</p>
                                </td>
                                <td class="px-5 py-4 text-zinc-700 dark:text-zinc-200">{{ $user->role->label() }}</td>
                                <td class="px-5 py-4">
                                    <span @class([
                                        'rounded-[100px] border px-4 py-1.5 text-xs font-semibold',
                                        'border-[#8EDD65]/40 bg-[#8EDD65]/15 text-[#315526] dark:text-[#b0ee84]' => $user->participates_in_league,
                                        'border-zinc-200 bg-zinc-100 text-zinc-600 dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-300' => ! $user->participates_in_league,
                                    ])>
                                        {{ $user->participates_in_league ? 'Participando' : 'Fora da liga' }}
                                    </span>
                                </td>
                                <td class="px-5 py-4">
                                    <div class="flex justify-end">
                                        @if ($user->participates_in_league)
                                            <button
                                                type="button"
                                                wire:click="removeFromLeague({{ $user->id }})"
                                                class="league-button-secondary league-button-sm"
                                            >
                                                <flux:icon name="minus" class="size-4" />
                                                Remover
                                            </button>
                                        @else
                                            <button
                                                type="button"
                                                wire:click="addToLeague({{ $user->id }})"
                                                class="league-button-primary league-button-sm"
                                            >
                                                <flux:icon name="plus" class="size-4" />
                                                Adicionar
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
