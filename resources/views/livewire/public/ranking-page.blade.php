<div class="min-h-screen bg-zinc-50 text-zinc-900 dark:bg-zinc-950 dark:text-zinc-100">
    <div class="mx-auto flex max-w-7xl flex-col gap-8 px-4 py-10 sm:px-6 lg:px-8">
        <div class="rounded-[2rem] border border-zinc-200/80 bg-white p-8 shadow-sm shadow-zinc-950/5 dark:border-zinc-800 dark:bg-zinc-900/90 dark:shadow-black/20">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.3em] text-[#5aa53a] dark:text-[#8EDD65]">Liga</p>
                <h1 class="mt-3 text-4xl font-semibold tracking-tight text-zinc-900 dark:text-zinc-100">Ranking da Liga</h1>
                <p class="mt-3 max-w-2xl text-sm text-zinc-600 dark:text-zinc-300">
                    Classificacao publica dos participantes, ordenada por pontuacao total, quantidade de atividades e nome.
                </p>
                <div class="mt-6 flex flex-wrap gap-3">
                    <a href="{{ route('home') }}" class="league-button-secondary">
                        <flux:icon name="home" class="size-4" />
                        <span>Pagina inicial</span>
                    </a>
                    @auth
                        <a href="{{ route('dashboard') }}" class="league-button-primary">
                            <flux:icon name="squares-2x2" class="size-4" />
                            <span>Dashboard</span>
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="league-button-primary">
                            <flux:icon name="arrow-right-start-on-rectangle" class="size-4" />
                            <span>Entrar</span>
                        </a>
                    @endauth
                </div>
            </div>
        </div>

        <div class="rounded-[2rem] border border-zinc-200/80 bg-white p-6 shadow-sm shadow-zinc-950/5 dark:border-zinc-800 dark:bg-zinc-900/90 dark:shadow-black/20">
            <div class="flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
                <div>
                    <h2 class="text-xl font-semibold text-zinc-900 dark:text-zinc-100">Tabela principal</h2>
                    <p class="text-sm text-zinc-500 dark:text-zinc-400">Atualizada a partir das atribuicoes registradas na plataforma.</p>
                </div>
                <div class="relative md:w-72">
                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-zinc-500">
                        <svg xmlns="http://www.w3.org/2000/svg" class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35m1.85-5.15a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z" />
                        </svg>
                    </span>
                    <input
                        type="text"
                        wire:model.live.debounce.300ms="search"
                        placeholder="Buscar participante..."
                        class="league-input pl-11"
                    >
                </div>
            </div>

            <div class="mt-6 overflow-hidden rounded-3xl border border-zinc-200 bg-white shadow-sm dark:border-zinc-800 dark:bg-zinc-950">
                <table class="min-w-full divide-y divide-zinc-200 text-sm dark:divide-zinc-800">
                    <thead class="bg-zinc-50 text-left text-zinc-600 dark:bg-zinc-900 dark:text-zinc-300">
                        <tr>
                            <th class="px-4 py-3">Posicao</th>
                            <th class="px-4 py-3">Usuario</th>
                            <th class="px-4 py-3">Total de pontos</th>
                            <th class="px-4 py-3">Atividades</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100 bg-white dark:divide-zinc-800 dark:bg-zinc-950">
                        @forelse ($ranking as $entry)
                            <tr class="transition hover:bg-zinc-50 dark:hover:bg-zinc-900/60">
                                <td class="px-4 py-3 text-zinc-500 dark:text-zinc-400">{{ ($ranking->firstItem() ?? 1) + $loop->index }}</td>
                                <td class="px-4 py-3 font-medium text-zinc-900 dark:text-zinc-100">{{ $entry->name }}</td>
                                <td class="px-4 py-3 font-semibold text-zinc-900 dark:text-zinc-100">{{ (int) $entry->total_points }}</td>
                                <td class="px-4 py-3 font-medium text-zinc-800 dark:text-zinc-200">{{ (int) $entry->activities_count }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-8 text-center text-zinc-500 dark:text-zinc-400">Nenhum participante encontrado.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-6">
                {{ $ranking->links() }}
            </div>
        </div>
    </div>
</div>
