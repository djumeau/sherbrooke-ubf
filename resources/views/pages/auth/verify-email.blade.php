<x-layouts::auth :title="__('pages/auth/verify-email.titleLabel')">
    <div class="mt-4 flex flex-col gap-6">
        <flux:text class="text-center">
            {{ __('pages/auth/verify-email.promptLabel') }}
        </flux:text>

        @if (session('status') == 'verification-link-sent')
            <flux:text class="text-center font-medium !dark:text-green-400 !text-green-600">
                {{ __('pages/auth/verify-email.verificationLinkResentLabel') }}
            </flux:text>
        @endif

        <div class="flex flex-col items-center justify-between space-y-3">
            <form method="POST" action="{{ route('verification.send') }}">
                @csrf
                <flux:button type="submit" variant="primary" class="w-full">
                    {{ __('pages/auth/verify-email.resendVerificationEmailLabel') }}
                </flux:button>
            </form>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <flux:button variant="ghost" type="submit" class="text-sm cursor-pointer" data-test="logout-button">
                    {{ __('logOutLabel') }}
                </flux:button>
            </form>
        </div>
    </div>
</x-layouts::auth>
