<x-layouts::auth :title="__('Email verification')">
    <div class="flex flex-col gap-6">
        <x-auth-header
            :title="__('Verifique seu e-mail')"
            :description="__('Clique no link enviado para o seu e-mail antes de continuar.')"
        />

        @if (session('status') == 'verification-link-sent')
            <div class="rounded-2xl border border-[#8EDD65]/40 bg-[#8EDD65]/12 px-4 py-3 text-sm font-medium text-[#315526] dark:text-[#b0ee84]">
                {{ __('A new verification link has been sent to the email address you provided during registration.') }}
            </div>
        @endif

        <div class="rounded-2xl border border-zinc-200/80 bg-zinc-50 px-4 py-4 text-sm leading-6 text-zinc-600 dark:border-zinc-800 dark:bg-zinc-900/70 dark:text-zinc-300">
            {{ __('Please verify your email address by clicking on the link we just emailed to you.') }}
        </div>

        <div class="grid gap-3">
            <form method="POST" action="{{ route('verification.send') }}">
                @csrf
                <flux:button type="submit" variant="primary" class="!league-button-primary !w-full">
                    {{ __('Resend verification email') }}
                </flux:button>
            </form>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <flux:button variant="ghost" type="submit" class="!league-button-secondary !w-full !cursor-pointer !text-sm" data-test="logout-button">
                    {{ __('Log out') }}
                </flux:button>
            </form>
        </div>
    </div>
</x-layouts::auth>
