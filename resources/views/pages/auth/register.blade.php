<x-layouts::auth :title="__('pages/auth/register.titleLabel')">
    <div class="flex flex-col gap-6">
        <x-auth-header :title="__('pages/auth/register.createAnAccountLabel')" :description="__('pages/auth/register.descriptionLabel')" />

        <!-- Session Status -->
        <x-auth-session-status class="text-center" :status="session('status')" />

        <form method="POST" action="{{ route('register.store') }}" class="flex flex-col gap-6">
            @csrf
            <!-- Name -->
            <flux:input
                name="name"
                :label="__('nameLabel')"
                :value="old('name')"
                type="text"
                required
                autofocus
                autocomplete="name"
                :placeholder="__('pages/auth/register.fullNameLabel')"
            />

            <!-- Email Address -->
            <flux:input
                name="email"
                :label="__('emailAddressLabel')"
                :value="old('email')"
                type="email"
                required
                autocomplete="email"
                placeholder="email@example.com"
            />

            <!-- Password -->
            <flux:input
                name="password"
                :label="__('passwordLabel')"
                type="password"
                required
                autocomplete="new-password"
                :placeholder="__('passwordLabel')"
                passwordrules="{{ \Illuminate\Validation\Rules\Password::defaults()->toPasswordRulesString() }}"
                viewable
            />

            <!-- Confirm Password -->
            <flux:input
                name="password_confirmation"
                :label="__('confirmPasswordLabel')"
                type="password"
                required
                autocomplete="new-password"
                :placeholder="__('confirmPasswordLabel')"
                passwordrules="{{ \Illuminate\Validation\Rules\Password::defaults()->toPasswordRulesString() }}"
                viewable
            />

            <div class="flex items-center justify-end">
                <flux:button type="submit" variant="primary" class="w-full" data-test="register-user-button">
                    {{ __('pages/auth/register.createAccountLabel') }}
                </flux:button>
            </div>
        </form>

        <div class="space-x-1 rtl:space-x-reverse text-center text-sm text-zinc-600 dark:text-zinc-400">
            <span>{{ __('pages/auth/register.alreadyHaveAccountLabel') }}</span>
            <flux:link :href="route('login')" wire:navigate>{{ __('logInLabel') }}</flux:link>
        </div>
    </div>
</x-layouts::auth>
