<div class="mx-auto flex w-full max-w-7xl flex-col gap-6">
    <div class="league-panel overflow-hidden">
        <div class="rounded-[2rem] bg-linear-to-r from-[#f4fde8] via-white to-[#dff8c9] p-8 dark:from-zinc-900 dark:via-zinc-900 dark:to-[#315526]/35">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.3em] text-[#5aa53a] dark:text-[#8EDD65]">Liga</p>
                <h1 class="mt-3 text-3xl font-semibold tracking-tight text-zinc-900 dark:text-zinc-100">
                    {{ $mode === \App\Enums\UserRole::User ? 'Meu desempenho na liga' : 'Painel de gestao da liga' }}
                </h1>
                <p class="mt-3 max-w-2xl text-sm leading-6 text-zinc-600 dark:text-zinc-300">
                    {{ $mode === \App\Enums\UserRole::User ? 'Veja sua pontuacao, acompanhe sua posicao e consulte suas atividades recentes.' : 'Gerencie participantes, acompanhe o ranking e mantenha a liga organizada.' }}
                </p>
            </div>
        </div>
    </div>

        @if (session('status'))
            <div class="rounded-2xl border border-[#8EDD65]/40 bg-[#8EDD65]/12 px-4 py-3 text-sm text-[#315526] dark:text-[#b0ee84]">
                {{ session('status') }}
            </div>
        @endif

        @if ($mode !== \App\Enums\UserRole::User)
            <div class="grid gap-4 md:grid-cols-3">
                <div class="league-card">
                    <p class="league-muted">Total de usuarios</p>
                    <p class="mt-3 text-3xl font-semibold text-zinc-900 dark:text-zinc-100">{{ $stats['users'] }}</p>
                </div>
                <div class="league-card">
                    <p class="league-muted">Total de atividades</p>
                    <p class="mt-3 text-3xl font-semibold text-zinc-900 dark:text-zinc-100">{{ $stats['activities'] }}</p>
                </div>
                <div class="league-card">
                    <p class="league-muted">Participantes na liga</p>
                    <p class="mt-3 text-3xl font-semibold text-zinc-900 dark:text-zinc-100">{{ $stats['participants'] }}</p>
                </div>
            </div>

            <div class="grid gap-6 lg:grid-cols-[1.3fr_0.9fr]">
                <div class="league-panel p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <h2 class="text-lg font-semibold text-zinc-900 dark:text-zinc-100">Top 5 do ranking</h2>
                            <p class="league-muted">Participantes com maior pontuacao acumulada.</p>
                        </div>
                        <a href="{{ route('ranking') }}" class="league-button-quiet">
                            <flux:icon name="trophy" class="size-4" />
                            Ver ranking completo
                        </a>
                    </div>

                    <div class="mt-6 overflow-hidden rounded-2xl border border-zinc-200 bg-white shadow-sm dark:border-zinc-800 dark:bg-zinc-950">
                        <table class="min-w-full divide-y divide-zinc-200 text-sm dark:divide-zinc-800">
                            <thead class="bg-zinc-50 text-left text-zinc-600 dark:bg-zinc-900 dark:text-zinc-300">
                                <tr>
                                    <th class="px-4 py-3">Posicao</th>
                                    <th class="px-4 py-3">Nome</th>
                                    <th class="px-4 py-3">Pontos</th>
                                    <th class="px-4 py-3">Atividades</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-zinc-100 bg-white dark:divide-zinc-800 dark:bg-zinc-950">
                                @forelse ($topRanking as $entry)
                                    <tr class="transition hover:bg-zinc-50 dark:hover:bg-zinc-900/60">
                                        <td class="px-4 py-3 text-zinc-500 dark:text-zinc-400">{{ $loop->iteration }}</td>
                                        <td class="px-4 py-3 font-medium text-zinc-900 dark:text-zinc-100">{{ $entry->name }}</td>
                                        <td class="px-4 py-3 font-semibold text-zinc-900 dark:text-zinc-100">{{ (int) $entry->total_points }}</td>
                                        <td class="px-4 py-3 font-medium text-zinc-800 dark:text-zinc-200">{{ (int) $entry->activities_count }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-4 py-8">
                                            <div class="rounded-2xl border border-dashed border-zinc-200 bg-zinc-50 px-4 py-6 text-center text-sm font-medium text-zinc-600 dark:border-zinc-800 dark:bg-zinc-900/70 dark:text-zinc-300">
                                                Nenhum participante pontuou ainda.
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="league-panel p-6">
                    <h2 class="text-lg font-semibold text-zinc-900 dark:text-zinc-100">Atalhos rapidos</h2>
                    <p class="league-muted mt-1">Acesse as principais acoes administrativas sem sair do painel.</p>
                    <div class="mt-4 grid gap-3">
                        @if ($mode === \App\Enums\UserRole::Admin)
                            <a href="{{ route('admin.activities.index') }}" wire:navigate class="league-button-secondary w-full justify-between">
                                <span class="inline-flex items-center gap-2">
                                    <flux:icon name="rectangle-stack" class="size-4" />
                                    <span>Listar atividades</span>
                                </span>
                                <flux:icon name="chevron-right" class="size-4" />
                            </a>
                            <a href="{{ route('admin.activities.create') }}" wire:navigate class="league-button-primary w-full justify-between">
                                <span class="inline-flex items-center gap-2">
                                    <flux:icon name="plus" class="size-4" />
                                    <span>Nova atividade</span>
                                </span>
                                <flux:icon name="chevron-right" class="size-4" />
                            </a>
                        @endif

                        <a href="{{ route('admin.league-members.index') }}" wire:navigate class="league-button-secondary w-full justify-between">
                            <span class="inline-flex items-center gap-2">
                                <flux:icon name="user-group" class="size-4" />
                                <span>Gerenciar participantes</span>
                            </span>
                            <flux:icon name="chevron-right" class="size-4" />
                        </a>

                        @if ($mode === \App\Enums\UserRole::Dev)
                            <a href="{{ route('dev.users.index') }}" wire:navigate class="league-button-primary w-full justify-between">
                                <span class="inline-flex items-center gap-2">
                                    <flux:icon name="shield-check" class="size-4" />
                                    <span>Gerenciar roles</span>
                                </span>
                                <flux:icon name="chevron-right" class="size-4" />
                            </a>
                        @endif

                        <a href="{{ route('ranking') }}" class="league-button-success w-full justify-between">
                            <span class="inline-flex items-center gap-2">
                                <flux:icon name="trophy" class="size-4" />
                                <span>Visualizar ranking</span>
                            </span>
                            <flux:icon name="chevron-right" class="size-4" />
                        </a>
                    </div>
                </div>
            </div>
        @else
            <div class="grid gap-4 md:grid-cols-3">
                <div class="league-card">
                    <p class="league-muted">Minha pontuacao total</p>
                    <p class="mt-3 text-3xl font-semibold text-zinc-900 dark:text-zinc-100">{{ $stats['points'] }} pontos</p>
                </div>
                <div class="league-card">
                    <p class="league-muted">Atividades atribuidas</p>
                    <p class="mt-3 text-3xl font-semibold text-zinc-900 dark:text-zinc-100">{{ $stats['activities'] }}</p>
                </div>
                <div class="rounded-2xl bg-[#8EDD65] p-5 text-zinc-950 shadow-sm shadow-[#8EDD65]/20">
                    <p class="text-sm text-zinc-900/75">Minha posicao</p>
                    <p class="mt-3 text-3xl font-semibold">{{ $stats['position'] ?? '-' }}</p>
                </div>
            </div>

            <div class="league-panel p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-lg font-semibold text-zinc-900 dark:text-zinc-100">Ultimas atividades atribuidas</h2>
                        <p class="league-muted">Seu historico mais recente dentro da liga.</p>
                    </div>
                    <a href="{{ route('my-activities') }}" wire:navigate class="league-button-quiet league-button-sm">
                        Ver tudo
                    </a>
                </div>

                    <div class="mt-6 overflow-hidden rounded-2xl border border-zinc-200 bg-white shadow-sm dark:border-zinc-800 dark:bg-zinc-950">
                        <table class="min-w-full divide-y divide-zinc-200 text-sm dark:divide-zinc-800">
                            <thead class="bg-zinc-50 text-left text-zinc-600 dark:bg-zinc-900 dark:text-zinc-300">
                                <tr>
                                    <th class="px-4 py-3">Atividade</th>
                                    <th class="px-4 py-3">Tipo</th>
                                <th class="px-4 py-3">Data</th>
                                    <th class="px-4 py-3">Pontos</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-zinc-100 bg-white dark:divide-zinc-800 dark:bg-zinc-950">
                                @forelse ($latestActivities as $activity)
                                <tr class="transition hover:bg-zinc-50 dark:hover:bg-zinc-900/60">
                                    <td class="px-4 py-3 font-medium text-zinc-900 dark:text-zinc-100">{{ $activity->name }}</td>
                                    <td class="px-4 py-3 text-zinc-600 dark:text-zinc-300">{{ $activity->type ?? '-' }}</td>
                                    <td class="px-4 py-3 text-zinc-600 dark:text-zinc-300">{{ $activity->activity_date->format('d/m/Y') }}</td>
                                    <td class="px-4 py-3 font-semibold text-zinc-900 dark:text-zinc-100">{{ $activity->points }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-4 py-6 text-center text-zinc-500">Nenhuma atividade atribuida ainda.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
</div>
