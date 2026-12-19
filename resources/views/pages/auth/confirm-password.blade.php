<x-layouts::auth :title="__('confirmPasswordLabel')">
    <div class="flex flex-col gap-6">
        <x-auth-header
            :title="__('confirmPasswordLabel')"
            :description="__('pages/auth/confirm-password.descriptionLabel')"
        />

        <x-auth-session-status class="text-center" :status="session('status')" />

        <x-passkey-verify
            options-route="passkey.confirm-options"
            submit-route="passkey.confirm"
            :label="__('pages/auth/confirm-password.confirmWithPasskeyLabel')"
            :loading-label="__('pages/auth/confirm-password.confirmingLabel')"
            :separator="__('pages/auth/confirm-password.orConfirmWithPasswordLabel')"
        />

        <form method="POST" action="{{ route('password.confirm.store') }}" class="flex flex-col gap-6">
            @csrf

            <flux:input
                name="password"
                :label="__('passwordLabel')"
                type="password"
                required
                autocomplete="current-password"
                :placeholder="__('passwordLabel')"
                viewable
            />

            <flux:button variant="primary" type="submit" class="w-full" data-test="confirm-password-button">
                {{ __('confirmLabel') }}
            </flux:button>
        </form>
    </div>
</x-layouts::auth>
