<x-layouts::auth :title="__('Log in')">
    <div class="flex flex-col gap-6">
        <x-auth-header :title="__('Entrar na plataforma')" :description="__('Use seu e-mail e senha para acessar a liga de atividades.')" />

        <x-auth-session-status class="text-center" :status="session('status')" />

        <form method="POST" action="{{ route('login.store') }}" class="flex flex-col gap-5">
            @csrf

            <div>
                <flux:input
                    name="email"
                    :label="__('Email address')"
                    :value="old('email')"
                    type="email"
                    required
                    autofocus
                    autocomplete="email"
                    placeholder="email@example.com"
                />
            </div>

            <div class="relative">
                <flux:input
                    name="password"
                    :label="__('Password')"
                    type="password"
                    required
                    autocomplete="current-password"
                    :placeholder="__('Password')"
                    viewable
                />

                @if (Route::has('password.request'))
                    <flux:link class="!league-button-quiet !league-button-sm !league-button-pill !cursor-pointer absolute end-0 top-0" :href="route('password.request')" wire:navigate>
                        {{ __('Forgot your password?') }}
                    </flux:link>
                @endif
            </div>

            <div class="flex items-center justify-between rounded-2xl border border-zinc-200/80 bg-zinc-50 px-4 py-3 dark:border-zinc-800 dark:bg-zinc-900/70">
                <flux:checkbox name="remember" :label="__('Remember me')" :checked="old('remember')" />
                <span class="text-xs uppercase tracking-[0.25em] text-zinc-400 dark:text-zinc-500">Secure Access</span>
            </div>

            <flux:button variant="primary" type="submit" class="!league-button-primary !w-full cursor-pointer" data-test="login-button">
                {{ __('Log in') }}
            </flux:button>
        </form>

        @if (Route::has('register'))
            <div class="rounded-2xl border border-zinc-200/80 bg-zinc-50 px-4 py-4 text-center text-sm text-zinc-600 dark:border-zinc-800 dark:bg-zinc-900/70 dark:text-zinc-300">
                <span>{{ __('Don\'t have an account?') }}</span>
                <flux:link class="!league-button-quiet !league-button-sm !league-button-pill !cursor-pointer ms-2" :href="route('register')" wire:navigate>{{ __('Sign up') }}</flux:link>
            </div>
        @endif
    </div>
</x-layouts::auth>
