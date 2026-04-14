<div class="mx-auto flex w-full max-w-7xl flex-col gap-6">
    <div class="league-panel p-8">
        <p class="text-sm font-semibold uppercase tracking-[0.3em] text-[#5aa53a] dark:text-[#8EDD65]">Dev</p>
        <h1 class="mt-3 text-3xl font-semibold tracking-tight text-zinc-900 dark:text-zinc-100">
            Gerenciar usuarios
        </h1>
        <p class="mt-3 max-w-2xl text-sm leading-6 text-zinc-600 dark:text-zinc-300">
            Promova usuarios para admin ou remova essa permissao. A role dev nao pode ser alterada por esta tela.
        </p>
    </div>

    @if (session('status'))
        <div class="rounded-2xl border border-[#8EDD65]/40 bg-[#8EDD65]/12 px-4 py-3 text-sm text-[#315526] dark:text-[#b0ee84]">
            {{ session('status') }}
        </div>
    @endif

    <div class="league-panel overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-zinc-200 text-sm dark:divide-zinc-800">
                <thead class="bg-zinc-50 text-left text-zinc-600 dark:bg-zinc-900 dark:text-zinc-300">
                    <tr>
                        <th class="px-5 py-4">Nome</th>
                        <th class="px-5 py-4">Email</th>
                        <th class="px-5 py-4">Role atual</th>
                        <th class="px-5 py-4 text-right">Acao</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100 bg-white dark:divide-zinc-800 dark:bg-zinc-950">
                    @foreach ($users as $user)
                        <tr class="transition hover:bg-zinc-50 dark:hover:bg-zinc-900/60">
                            <td class="px-5 py-4 font-semibold text-zinc-900 dark:text-zinc-100">{{ $user->name }}</td>
                            <td class="px-5 py-4 text-zinc-600 dark:text-zinc-300">{{ $user->email }}</td>
                            <td class="px-5 py-4 text-zinc-700 dark:text-zinc-200">{{ $user->role->label() }}</td>
                            <td class="px-5 py-4">
                                <div class="flex justify-end gap-2">
                                    @if ($user->isDev())
                                        <span class="rounded-[10px] border border-zinc-200 px-4 py-2 text-xs font-semibold text-zinc-500 dark:border-zinc-800 dark:text-zinc-400">
                                            Protegido
                                        </span>
                                    @elseif ($user->isAdmin())
                                        <button
                                            type="button"
                                            wire:click="demoteToUser({{ $user->id }})"
                                            class="league-button-secondary league-button-sm"
                                        >
                                            <flux:icon name="user-group" class="size-4" />
                                            Tornar user
                                        </button>
                                    @else
                                        <button
                                            type="button"
                                            wire:click="promoteToAdmin({{ $user->id }})"
                                            class="league-button-primary league-button-sm"
                                        >
                                            <flux:icon name="shield-check" class="size-4" />
                                            Tornar admin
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
