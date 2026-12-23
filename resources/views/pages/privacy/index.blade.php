{{--
    Privacy policy required by Quebec's Law 25 (Feature 07): /fr/confidentialite, /en/privacy. Its text is in
    lang/*/pages/privacy.php and must stay true to what the site does. Change its date (privacy_policy_updated in
    config/site-features.php) with every edit: it also clears the "update needed" flags on the Maintenance page.
    The person in charge of protecting personal information comes from config/ministry.php.
--}}
@php
    $lastUpdated = \App\Support\SiteFeatures::privacyPolicyUpdated()->locale(app()->getLocale());

    /** @var list<array{heading: string, text: string, items: list<string>}> $sections */
    $sections = [
        ['heading' => __('pages/privacy.collectedHeadingLabel'), 'text' => __('pages/privacy.collectedIntroductionLabel'), 'items' => __('pages/privacy.collectedItemsLabel')],
        ['heading' => __('pages/privacy.purposesHeadingLabel'), 'text' => __('pages/privacy.purposesIntroductionLabel'), 'items' => __('pages/privacy.purposesItemsLabel')],
        ['heading' => __('pages/privacy.accessHeadingLabel'), 'text' => __('pages/privacy.accessTextLabel'), 'items' => []],
        ['heading' => __('pages/privacy.retentionHeadingLabel'), 'text' => __('pages/privacy.retentionIntroductionLabel'), 'items' => __('pages/privacy.retentionItemsLabel')],
        ['heading' => __('pages/privacy.sharingHeadingLabel'), 'text' => __('pages/privacy.sharingIntroductionLabel'), 'items' => __('pages/privacy.sharingItemsLabel')],
        ['heading' => __('pages/privacy.securityHeadingLabel'), 'text' => __('pages/privacy.securityTextLabel'), 'items' => []],
        ['heading' => __('pages/privacy.rightsHeadingLabel'), 'text' => __('pages/privacy.rightsIntroductionLabel'), 'items' => __('pages/privacy.rightsItemsLabel')],
        ['heading' => __('pages/privacy.changesHeadingLabel'), 'text' => __('pages/privacy.changesTextLabel'), 'items' => []],
        ['heading' => __('pages/privacy.officerHeadingLabel'), 'text' => __('pages/privacy.officerTextLabel'), 'items' => []],
    ];

    $officerEmail = config('ministry.privacy_officer_email');
@endphp

<x-layouts::public :title="__('privacyPolicyLabel')" :description="__('pages/privacy.descriptionLabel')">
    <div class="mx-auto max-w-4xl px-4 py-16 sm:px-6">
        <x-ui.heading :level="1" underline="line">{{ __('privacyPolicyLabel') }}</x-ui.heading>

        <x-ui.prose class="mt-8">
            <p class="text-base text-muted italic">{{ __('pages/privacy.lastUpdatedLabel', ['date' => $lastUpdated->isoFormat('LL')]) }}</p>
            <p>{{ __('pages/privacy.introductionLabel') }}</p>

            @foreach ($sections as $section)
                <section class="mt-10">
                    <x-ui.heading :level="2" class="text-2xl! sm:text-2xl!">{{ $section['heading'] }}</x-ui.heading>
                    <p class="mt-4">{{ $section['text'] }}</p>

                    @if ($section['items'] !== [])
                        <ul class="mt-4 space-y-2">
                            @foreach ($section['items'] as $item)
                                <li>{{ $item }}</li>
                            @endforeach
                        </ul>
                    @endif
                </section>
            @endforeach

            <p class="mt-6" data-test="privacy-officer">
                <strong>{{ config('ministry.privacy_officer_name') }}</strong> ({{ __('pages/privacy.officerTitleLabel') }})<br>
                <a href="mailto:{{ $officerEmail }}">{{ $officerEmail }}</a>
            </p>
        </x-ui.prose>
    </div>
</x-layouts::public>
