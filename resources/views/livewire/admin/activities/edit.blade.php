<div class="mx-auto flex min-h-[calc(100vh-3rem)] w-full max-w-6xl flex-col gap-6">
    <div class="league-panel p-6">
        <p class="text-sm font-semibold uppercase tracking-[0.3em] text-[#5aa53a] dark:text-[#8EDD65]">Admin</p>
        <h1 class="mt-2 text-3xl font-semibold tracking-tight text-zinc-900 dark:text-zinc-100">Editar atividade</h1>
        <p class="mt-2 text-sm text-zinc-600 dark:text-zinc-300">Atualize os dados principais e gerencie os usuarios atribuidos.</p>
    </div>

    @if (session('status'))
        <div class="rounded-2xl border border-[#8EDD65]/40 bg-[#8EDD65]/12 px-4 py-3 text-sm text-[#315526] dark:text-[#b0ee84]">
            {{ session('status') }}
        </div>
    @endif

    <div class="grid gap-6 lg:grid-cols-[1.1fr_0.9fr]">
        <form wire:submit="save" class="league-form-section grid gap-6">
            <div class="rounded-3xl border border-zinc-200 bg-zinc-50/90 p-6 dark:border-zinc-700 dark:bg-zinc-950/80">
                <p class="mb-4 text-xs font-semibold uppercase tracking-[0.25em] text-zinc-500 dark:text-zinc-400">Formulario</p>
                @include('livewire.admin.activities.partials.form-fields')
            </div>

            <div class="mt-auto flex items-center justify-end gap-3 border-t border-zinc-200 pt-5 dark:border-zinc-800">
                <a href="{{ route('admin.activities.index') }}" wire:navigate class="league-button-secondary min-w-32">
                    <span>&larr;</span>
                    Voltar
                </a>
                <button type="submit" class="league-button-primary min-w-44">
                    <span>&check;</span>
                    Salvar alteracoes
                </button>
            </div>
        </form>

        <div class="grid gap-6">
            <div class="league-panel p-6">
                <div class="flex items-end justify-between gap-4">
                    <div>
                        <h2 class="text-lg font-semibold text-zinc-900 dark:text-zinc-100">Atribuir usuarios</h2>
                        <p class="league-muted">Selecione um ou mais participantes ainda nao vinculados.</p>
                    </div>

                    <div class="relative w-56">
                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-zinc-400 dark:text-zinc-500">
                            <svg xmlns="http://www.w3.org/2000/svg" class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35m1.85-5.15a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z" />
                            </svg>
                        </span>
                        <input
                            type="text"
                            wire:model.live.debounce.300ms="userSearch"
                            placeholder="Filtrar usuarios..."
                            class="league-input pl-11"
                        >
                    </div>
                </div>

                <div class="mt-4 max-h-80 space-y-3 overflow-y-auto pr-1">
                    @forelse ($availableUsers as $user)
                        <label class="flex items-center gap-3 rounded-2xl border border-zinc-200 bg-white px-4 py-3 text-sm text-zinc-700 dark:border-zinc-700 dark:bg-zinc-950 dark:text-zinc-200">
                            <input type="checkbox" value="{{ $user->id }}" wire:model="selectedUsers" class="rounded border-zinc-300">
                            <span class="flex-1">
                                <span class="block font-medium text-zinc-900 dark:text-zinc-100">{{ $user->name }}</span>
                                <span class="block text-xs text-zinc-500 dark:text-zinc-400">{{ $user->email }}</span>
                            </span>
                        </label>
                    @empty
                        <p class="rounded-2xl border border-dashed border-zinc-200 px-4 py-6 text-center text-sm text-zinc-500 dark:border-zinc-800 dark:text-zinc-400">
                            Nenhum usuario disponivel para atribuir.
                        </p>
                    @endforelse
                </div>

                @error('selectedUsers.*') <p class="mt-3 text-sm text-red-600">{{ $message }}</p> @enderror

                <button wire:click="assignUsers" type="button" class="league-button-primary mt-4 w-full justify-between shadow-sm shadow-zinc-950/20">
                    <span>&check;</span>
                    Atribuir selecionados
                    <span aria-hidden="true">&rarr;</span>
                </button>
            </div>

            <div class="league-panel p-6">
                <h2 class="text-lg font-semibold text-zinc-900 dark:text-zinc-100">Usuarios atribuidos</h2>
                <div class="mt-4 space-y-3">
                    @forelse ($assignedUsers as $user)
                        <div class="flex items-center justify-between rounded-2xl border border-zinc-200 bg-white px-4 py-3 dark:border-zinc-700 dark:bg-zinc-950">
                            <div>
                                <p class="font-medium text-zinc-900 dark:text-zinc-100">{{ $user->name }}</p>
                                <p class="text-sm text-zinc-500 dark:text-zinc-400">{{ $user->email }}</p>
                            </div>
                            <button wire:click="removeUser({{ $user->id }})" type="button" class="league-button-danger league-button-sm">
                                Remover
                            </button>
                        </div>
                    @empty
                        <p class="rounded-2xl border border-dashed border-zinc-200 px-4 py-6 text-center text-sm text-zinc-500 dark:border-zinc-800 dark:text-zinc-400">
                            Nenhum usuario atribuido.
                        </p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
