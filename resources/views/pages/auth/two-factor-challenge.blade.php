<x-layouts::auth :title="__('Two-factor authentication')">
    <div class="flex flex-col gap-6">
        <div
            class="relative w-full"
            x-cloak
            x-data="{
                showRecoveryInput: @js($errors->has('recovery_code')),
                code: '',
                recovery_code: '',
                toggleInput() {
                    this.showRecoveryInput = !this.showRecoveryInput;
                    this.code = '';
                    this.recovery_code = '';
                    $dispatch('clear-2fa-auth-code');
                    $nextTick(() => {
                        this.showRecoveryInput
                            ? this.$refs.recovery_code?.focus()
                            : $dispatch('focus-2fa-auth-code');
                    });
                },
            }"
        >
            <div x-show="!showRecoveryInput">
                <x-auth-header
                    :title="__('Codigo do autenticador')"
                    :description="__('Digite o codigo gerado no seu aplicativo autenticador.')"
                />
            </div>

            <div x-show="showRecoveryInput">
                <x-auth-header
                    :title="__('Codigo de recuperacao')"
                    :description="__('Use um codigo de emergencia para concluir o acesso.')"
                />
            </div>

            <form method="POST" action="{{ route('two-factor.login.store') }}" class="mt-6">
                @csrf

                <div class="space-y-5 text-center">
                    <div x-show="!showRecoveryInput" class="rounded-2xl border border-zinc-200/80 bg-zinc-50 px-4 py-5 dark:border-zinc-800 dark:bg-zinc-900/70">
                        <div class="flex items-center justify-center">
                            <flux:otp
                                x-model="code"
                                length="6"
                                name="code"
                                label="OTP Code"
                                label:sr-only
                                class="mx-auto"
                             />
                        </div>
                    </div>

                    <div x-show="showRecoveryInput">
                        <flux:input
                            type="text"
                            name="recovery_code"
                            x-ref="recovery_code"
                            x-bind:required="showRecoveryInput"
                            autocomplete="one-time-code"
                            x-model="recovery_code"
                            :label="__('Recovery code')"
                        />

                        @error('recovery_code')
                            <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <flux:button variant="primary" type="submit" class="!league-button-primary !w-full">
                        {{ __('Continue') }}
                    </flux:button>
                </div>

                <div class="mt-5 text-center text-sm text-zinc-500 dark:text-zinc-400">
                    <span>{{ __('or you can') }}</span>
                    <button type="button" class="ms-1 font-semibold text-zinc-800 underline dark:text-zinc-100" x-show="!showRecoveryInput" @click="toggleInput()">
                        {{ __('login using a recovery code') }}
                    </button>
                    <button type="button" class="ms-1 font-semibold text-zinc-800 underline dark:text-zinc-100" x-show="showRecoveryInput" @click="toggleInput()">
                        {{ __('login using an authentication code') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-layouts::auth>
