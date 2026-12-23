<x-layout :title="$title ?? null" noindex class="min-h-screen bg-paper text-ink antialiased dark:text-white dark:bg-linear-to-b dark:from-neutral-950 dark:to-neutral-900">
    <div class="bg-background flex min-h-svh flex-col items-center justify-center gap-6 p-6 md:p-10">
        <div class="flex w-full max-w-sm flex-col gap-2">
            <a href="{{ route('home') }}" class="flex flex-col items-center gap-2 font-medium" wire:navigate>
                <span class="flex h-9 mb-1 items-center justify-center rounded-md">
                    <x-brand-logo :decorative="true" class="h-9 text-ink dark:text-white" />
                </span>
                <span class="sr-only">{{ __('siteTitle') }}</span>
            </a>
            <div class="flex flex-col gap-6 rounded-xl border border-line bg-surface p-6 shadow-paper sm:p-8 dark:border-transparent dark:bg-transparent dark:shadow-none">
                {{ $slot }}
            </div>

            <x-language-switch class="text-center text-sm" />

        </div>
    </div>
</x-layout>
