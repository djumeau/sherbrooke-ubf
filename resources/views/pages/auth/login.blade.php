<x-layouts::auth :title="__('logInLabel')">
    <div class="flex flex-col gap-6">
        <x-auth-header :title="__('pages/auth/login.headingLabel')" :description="__('pages/auth/login.descriptionLabel')" />

        <!-- Session Status -->
        <x-auth-session-status class="text-center" :status="session('status')" />

        <x-passkey-verify />

        <form method="POST" action="{{ route('login.store') }}" class="flex flex-col gap-6">
            @csrf

            <!-- Email Address -->
            <flux:input
                name="email"
                :label="__('emailAddressLabel')"
                :value="old('email')"
                type="email"
                required
                autofocus
                autocomplete="email"
                placeholder="email@example.com"
            />

            <!-- Password -->
            <div class="relative">
                <flux:input
                    name="password"
                    :label="__('passwordLabel')"
                    type="password"
                    required
                    autocomplete="current-password"
                    :placeholder="__('passwordLabel')"
                    viewable
                />

                @if (Route::has('password.request'))
                    <flux:link class="absolute top-0 text-sm end-0" :href="route('password.request')" wire:navigate>
                        {{ __('pages/auth/login.forgotYourPasswordLabel') }}
                    </flux:link>
                @endif
            </div>

            <!-- Remember Me -->
            <flux:checkbox name="remember" :label="__('pages/auth/login.rememberMeLabel')" :checked="old('remember')" />

            <div class="flex items-center justify-end">
                <flux:button variant="primary" type="submit" class="w-full" data-test="login-button">
                    {{ __('logInLabel') }}
                </flux:button>
            </div>
        </form>

        <div class="space-x-1 text-sm text-center rtl:space-x-reverse text-zinc-600 dark:text-zinc-400">
            <span>{{ __('pages/auth/login.noAccountYetLabel') }}</span>
            <flux:link :href="route('register')" wire:navigate>{{ __('pages/auth/login.signUpLabel') }}</flux:link>
        </div>
    </div>
</x-layouts::auth>
