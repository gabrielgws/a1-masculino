<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')
    </head>
    <body class="league-shell antialiased">
        <div class="mx-auto flex min-h-svh w-full max-w-4xl items-center justify-center px-4 py-8 sm:px-6 lg:px-8">
            <div class="league-panel w-full max-w-xl p-6 sm:p-8">
                <div class="mb-8 flex justify-center">
                    <a href="{{ route('home') }}" class="league-button-quiet inline-flex items-center gap-3 px-4 py-3" wire:navigate>
                        <span class="flex size-12 items-center justify-center rounded-2xl bg-[#8EDD65]/15 text-[#8EDD65] ring-1 ring-[#8EDD65]/25 dark:bg-[#8EDD65]/15 dark:text-[#8EDD65]">
                            <x-app-logo-icon class="size-7" />
                        </span>
                        <span class="text-base font-semibold uppercase tracking-[0.25em] text-zinc-600 dark:text-zinc-200">Liga</span>
                    </a>
                </div>

                {{ $slot }}
            </div>
        </div>
        @fluxScripts
    </body>
</html>
