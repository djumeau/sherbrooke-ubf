{{--
    Where a person tagged in the media gallery allows or refuses its public use, from the private link in their email
    (docs/features/05-media-library.md). Kept out of search engines; opening it changes nothing.
--}}
<x-layouts::public :title="__('pages/media-permission.titleLabel')" noindex>
    <div class="mx-auto max-w-3xl px-4 py-16 sm:px-6">
        <x-ui.heading :level="1" underline="line">{{ __('pages/media-permission.titleLabel') }}</x-ui.heading>

        <livewire:media-permission-form :token="$token" />
    </div>
</x-layouts::public>
