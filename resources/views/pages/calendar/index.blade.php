{{--
    Placeholder for the events calendar, so the homepage's "View Full Calendar" button leads somewhere
    (owner decision, docs/features/02-homepage.md). Kept out of search engines; replaced in Feature 03.
--}}
<x-layouts::public :title="__('pages/calendar.titleLabel')" noindex>
    <div class="mx-auto max-w-4xl px-4 py-16 sm:px-6">
        <x-ui.heading :level="1" underline="line">{{ __('pages/calendar.titleLabel') }}</x-ui.heading>

        <x-ui.prose class="mt-8">
            <p>{{ __('pages/calendar.comingSoonLabel') }}</p>
        </x-ui.prose>

        <div class="mt-8">
            <x-ui.button :href="route('home').'#what-we-do'" variant="secondary">{{ __('seeWhatWeDoLabel') }}</x-ui.button>
        </div>
    </div>
</x-layouts::public>
