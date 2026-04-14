<div class="mx-auto flex min-h-[calc(100vh-3rem)] w-full max-w-5xl flex-col gap-6">
    <div class="league-panel p-6">
        <p class="text-sm font-semibold uppercase tracking-[0.3em] text-[#5aa53a] dark:text-[#8EDD65]">Admin</p>
        <h1 class="mt-2 text-3xl font-semibold tracking-tight text-zinc-900 dark:text-zinc-100">Criar atividade</h1>
        <p class="mt-2 text-sm text-zinc-600 dark:text-zinc-300">Defina nome, tipo, data de referencia e pontuacao.</p>
    </div>

    <form wire:submit="save" class="league-form-section grid gap-6">
        <div class="rounded-3xl border border-zinc-200 bg-zinc-50/90 p-6 dark:border-zinc-700 dark:bg-zinc-950/80">
            <p class="mb-4 text-xs font-semibold uppercase tracking-[0.25em] text-zinc-500 dark:text-zinc-400">Formulario</p>
            @include('livewire.admin.activities.partials.form-fields')
        </div>

        <div class="mt-auto flex items-center justify-end gap-3 border-t border-zinc-200 pt-5 dark:border-zinc-800">
            <a href="{{ route('admin.activities.index') }}" wire:navigate class="league-button-secondary min-w-36 shadow-sm shadow-zinc-950/10">
                <span>&larr;</span>
                Cancelar
            </a>
            <button type="submit" class="league-button-primary min-w-40 shadow-sm shadow-zinc-950/20">
                <span>&check;</span>
                Salvar atividade
            </button>
        </div>
    </form>
</div>
