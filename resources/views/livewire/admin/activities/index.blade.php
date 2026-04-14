<div class="mx-auto flex w-full max-w-7xl flex-col gap-6">
    <div class="rounded-[2rem] border border-zinc-200/80 bg-white p-6 shadow-sm shadow-zinc-950/5 dark:border-zinc-800 dark:bg-zinc-900/90 dark:shadow-black/20 md:flex md:items-end md:justify-between">
        <div>
            <p class="text-sm font-semibold uppercase tracking-[0.3em] text-[#5aa53a] dark:text-[#8EDD65]">Admin</p>
            <h1 class="mt-2 text-3xl font-semibold tracking-tight text-zinc-900 dark:text-zinc-100">Atividades</h1>
            <p class="mt-2 text-sm text-zinc-600 dark:text-zinc-300">Cadastre, edite e acompanhe atribuicoes por usuario.</p>
        </div>

        <div class="mt-4 flex flex-col gap-3 md:mt-0 md:flex-row">
            <div class="relative md:w-72">
                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-zinc-400 dark:text-zinc-500">
                    <svg xmlns="http://www.w3.org/2000/svg" class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35m1.85-5.15a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z" />
                    </svg>
                </span>
                <input
                    type="text"
                    wire:model.live.debounce.300ms="search"
                    placeholder="Buscar atividade..."
                    class="league-input pl-11"
                >
            </div>
            <a href="{{ route('admin.activities.create') }}" wire:navigate class="league-button-primary shadow-sm shadow-zinc-950/20">
                <span class="text-base leading-none">+</span>
                <span>Nova atividade</span>
            </a>
        </div>
    </div>

    @if (session('status'))
        <div class="rounded-2xl border border-[#8EDD65]/40 bg-[#8EDD65]/12 px-4 py-3 text-sm text-[#315526] dark:text-[#b0ee84]">
            {{ session('status') }}
        </div>
    @endif

    <div class="overflow-hidden rounded-3xl border border-zinc-200 bg-white shadow-sm dark:border-zinc-800 dark:bg-zinc-950">
        <table class="min-w-full divide-y divide-zinc-200 text-sm dark:divide-zinc-800">
            <thead class="bg-zinc-50 text-left text-zinc-600 dark:bg-zinc-900 dark:text-zinc-300">
                <tr>
                    <th class="px-4 py-3">Nome</th>
                    <th class="px-4 py-3">Tipo</th>
                    <th class="px-4 py-3">Data</th>
                    <th class="px-4 py-3">Pontos</th>
                    <th class="px-4 py-3">Atribuicoes</th>
                    <th class="px-4 py-3">Criado por</th>
                    <th class="px-4 py-3 text-right">Acoes</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-100 bg-white dark:divide-zinc-800 dark:bg-zinc-950">
                @forelse ($activities as $activity)
                    <tr class="transition hover:bg-zinc-50 dark:hover:bg-zinc-900/60">
                        <td class="px-4 py-3 font-medium text-zinc-900 dark:text-zinc-100">{{ $activity->name }}</td>
                        <td class="px-4 py-3 text-zinc-600 dark:text-zinc-300">{{ $activity->type ?? '-' }}</td>
                        <td class="px-4 py-3 text-zinc-600 dark:text-zinc-300">{{ $activity->activity_date->format('d/m/Y') }}</td>
                        <td class="px-4 py-3 font-semibold text-zinc-900 dark:text-zinc-100">{{ $activity->points }}</td>
                        <td class="px-4 py-3 font-medium text-zinc-900 dark:text-zinc-100">{{ $activity->users_count }}</td>
                        <td class="px-4 py-3 text-zinc-600 dark:text-zinc-300">{{ $activity->creator->name }}</td>
                        <td class="px-4 py-3">
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('admin.activities.edit', $activity) }}" wire:navigate class="league-button-quiet league-button-sm">Editar</a>
                                <button wire:click="delete({{ $activity->id }})" wire:confirm="Excluir esta atividade?" class="league-button-danger league-button-sm">
                                    Excluir
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-8 text-center text-zinc-500">Nenhuma atividade encontrada.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $activities->links() }}
</div>
