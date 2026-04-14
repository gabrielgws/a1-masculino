<div class="grid gap-5 md:grid-cols-2">
    <div class="md:col-span-2">
        <label class="mb-2 block text-sm font-medium text-zinc-700 dark:text-zinc-200">Nome da atividade</label>
        <input
            type="text"
            wire:model="form.name"
                class="block w-full rounded-2xl border border-zinc-300 bg-white px-4 py-3 text-sm text-zinc-900 shadow-sm outline-none transition focus:border-[#8EDD65] focus:ring-4 focus:ring-[#8EDD65]/20 dark:border-zinc-600 dark:bg-zinc-900 dark:text-zinc-100 dark:focus:border-[#8EDD65] dark:focus:ring-[#8EDD65]/20"
        >
        @error('form.name') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="mb-2 block text-sm font-medium text-zinc-700 dark:text-zinc-200">Tipo</label>
        <input
            type="text"
            wire:model="form.type"
                class="block w-full rounded-2xl border border-zinc-300 bg-white px-4 py-3 text-sm text-zinc-900 shadow-sm outline-none transition focus:border-[#8EDD65] focus:ring-4 focus:ring-[#8EDD65]/20 dark:border-zinc-600 dark:bg-zinc-900 dark:text-zinc-100 dark:focus:border-[#8EDD65] dark:focus:ring-[#8EDD65]/20"
        >
        @error('form.type') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="mb-2 block text-sm font-medium text-zinc-700 dark:text-zinc-200">Data da atividade</label>
        <input
            type="date"
            wire:model="form.activity_date"
                class="block w-full rounded-2xl border border-zinc-300 bg-white px-4 py-3 text-sm text-zinc-900 shadow-sm outline-none transition focus:border-[#8EDD65] focus:ring-4 focus:ring-[#8EDD65]/20 dark:border-zinc-600 dark:bg-zinc-900 dark:text-zinc-100 dark:focus:border-[#8EDD65] dark:focus:ring-[#8EDD65]/20"
        >
        @error('form.activity_date') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="mb-2 block text-sm font-medium text-zinc-700 dark:text-zinc-200">Pontos</label>
        <input
            type="number"
            min="0"
            wire:model="form.points"
                class="block w-full rounded-2xl border border-zinc-300 bg-white px-4 py-3 text-sm text-zinc-900 shadow-sm outline-none transition focus:border-[#8EDD65] focus:ring-4 focus:ring-[#8EDD65]/20 dark:border-zinc-600 dark:bg-zinc-900 dark:text-zinc-100 dark:focus:border-[#8EDD65] dark:focus:ring-[#8EDD65]/20"
        >
        @error('form.points') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div class="md:col-span-2">
        <label class="mb-2 block text-sm font-medium text-zinc-700 dark:text-zinc-200">Descricao</label>
        <textarea
            wire:model="form.description"
            rows="5"
                class="block min-h-36 w-full resize-y rounded-2xl border border-zinc-300 bg-white px-4 py-3 text-sm text-zinc-900 shadow-sm outline-none transition focus:border-[#8EDD65] focus:ring-4 focus:ring-[#8EDD65]/20 dark:border-zinc-600 dark:bg-zinc-900 dark:text-zinc-100 dark:focus:border-[#8EDD65] dark:focus:ring-[#8EDD65]/20"
        ></textarea>
        @error('form.description') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>
</div>
