<div class="mx-auto flex w-full max-w-6xl flex-col gap-6">
    <div class="league-panel p-6">
        <p class="text-sm font-semibold uppercase tracking-[0.3em] text-[#5aa53a] dark:text-[#8EDD65]">Area do participante</p>
        <h1 class="mt-2 text-3xl font-semibold tracking-tight text-zinc-900 dark:text-zinc-100">Minhas atividades</h1>
        <p class="mt-2 text-sm text-zinc-600 dark:text-zinc-300">Acompanhe tudo o que foi atribuido para voce.</p>
    </div>

    <div class="overflow-hidden rounded-3xl border border-zinc-200 bg-white shadow-sm dark:border-zinc-800 dark:bg-zinc-950">
        <table class="min-w-full divide-y divide-zinc-200 text-sm dark:divide-zinc-800">
            <thead class="bg-zinc-50 text-left text-zinc-600 dark:bg-zinc-900 dark:text-zinc-300">
                <tr>
                    <th class="px-4 py-3">Nome</th>
                    <th class="px-4 py-3">Tipo</th>
                    <th class="px-4 py-3">Data</th>
                    <th class="px-4 py-3">Pontos</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-100 bg-white dark:divide-zinc-800 dark:bg-zinc-950">
                @forelse ($activities as $activity)
                    <tr class="transition hover:bg-zinc-50 dark:hover:bg-zinc-900/60">
                        <td class="px-4 py-3 font-medium text-zinc-900 dark:text-zinc-100">{{ $activity->name }}</td>
                        <td class="px-4 py-3 text-zinc-600 dark:text-zinc-300">{{ $activity->type ?? '-' }}</td>
                        <td class="px-4 py-3 text-zinc-600 dark:text-zinc-300">{{ $activity->activity_date->format('d/m/Y') }}</td>
                        <td class="px-4 py-3 font-semibold text-zinc-900 dark:text-zinc-100">{{ $activity->points }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-8 text-center text-zinc-500 dark:text-zinc-400">Nenhuma atividade atribuida.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $activities->links() }}
</div>
