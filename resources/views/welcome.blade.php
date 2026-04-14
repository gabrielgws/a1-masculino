<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')
        <title>{{ config('app.name', 'Liga') }}</title>
    </head>
    <body class="league-shell">
        <main class="mx-auto flex min-h-screen max-w-4xl items-center justify-center px-4 py-10 sm:px-6 lg:px-8">
            <section class="league-panel flex w-full max-w-2xl flex-col items-center gap-8 p-8 text-center sm:p-12">
                <div class="flex flex-col items-center gap-4">
                    <x-app-logo-icon class="size-24 sm:size-28" />
                    <h1 class="text-4xl font-semibold tracking-tight text-zinc-900 dark:text-zinc-50 sm:text-5xl">Liga</h1>
                </div>

                <div class="flex flex-wrap items-center justify-center gap-3">
                    <a href="{{ route('ranking') }}" class="league-button-primary">
                        <flux:icon name="trophy" class="size-4" />
                        <span>Ver ranking</span>
                    </a>
                    @auth
                        <a href="{{ route('dashboard') }}" class="league-button-secondary">
                            <flux:icon name="squares-2x2" class="size-4" />
                            <span>Abrir dashboard</span>
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="league-button-secondary">
                            <flux:icon name="arrow-right-start-on-rectangle" class="size-4" />
                            <span>Entrar</span>
                        </a>
                    @endauth
                </div>
            </section>
        </main>
    </body>
</html>
