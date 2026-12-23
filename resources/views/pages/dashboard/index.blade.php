<x-layouts::app :title="Gate::allows('manage-inquiries') ? __('inquiriesLabel') : __('dashboardLabel')">
    {{-- Admins manage contact-form inquiries here (docs/features/07-inquiries.md); other accounts see placeholders until Feature 08. --}}
    @can('manage-inquiries')
        <livewire:inquiry-inbox />
    @else
        <div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl">
            <div class="grid auto-rows-min gap-4 md:grid-cols-3">
                <div class="relative aspect-video overflow-hidden rounded-xl border border-line bg-surface dark:border-neutral-700 dark:bg-transparent">
                    <x-placeholder-pattern class="absolute inset-0 size-full stroke-ink/20 dark:stroke-neutral-100/20" />
                </div>
                <div class="relative aspect-video overflow-hidden rounded-xl border border-line bg-surface dark:border-neutral-700 dark:bg-transparent">
                    <x-placeholder-pattern class="absolute inset-0 size-full stroke-ink/20 dark:stroke-neutral-100/20" />
                </div>
                <div class="relative aspect-video overflow-hidden rounded-xl border border-line bg-surface dark:border-neutral-700 dark:bg-transparent">
                    <x-placeholder-pattern class="absolute inset-0 size-full stroke-ink/20 dark:stroke-neutral-100/20" />
                </div>
            </div>
            <div class="relative h-full flex-1 overflow-hidden rounded-xl border border-line bg-surface dark:border-neutral-700 dark:bg-transparent">
                <x-placeholder-pattern class="absolute inset-0 size-full stroke-ink/20 dark:stroke-neutral-100/20" />
            </div>
        </div>
    @endcan
</x-layouts::app>
