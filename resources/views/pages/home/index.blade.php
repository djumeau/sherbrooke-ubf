{{--
    Homepage (docs/features/02-homepage.md), assembled from the design-system components in components/ui.
    The "What we do" cards and the dated "Events" are written here by hand until the events calendar (Feature 03)
    supplies them. An event is shown until the end of its day in Sherbrooke, then disappears; the section goes with
    the last one.
    They never name a private home or give its address (Feature 02, §2).
--}}
@php
    $formatTime = fn (?string $time): ?string => filled($time)
        ? \Illuminate\Support\Carbon::createFromFormat('H:i', $time)->isoFormat(__('timeFormat'))
        : null;
    $formattedWorshipTime = $formatTime(config('ministry.sunday_worship_time'));
    $formattedWorshipEndTime = $formatTime(config('ministry.sunday_worship_end_time'));
    $worshipHours = $formattedWorshipTime !== null && $formattedWorshipEndTime !== null
        ? __('timeRangeLabel', ['start' => $formattedWorshipTime, 'end' => $formattedWorshipEndTime])
        : $formattedWorshipTime;
    $worshipStreetAddress = config('ministry.sunday_worship_street_address');
    $worshipAddress = filled($worshipStreetAddress)
        ? trim(__('streetAddressLabel', ['street' => $worshipStreetAddress, 'postalCode' => config('ministry.sunday_worship_postal_code') ?? '']))
        : null;
    $worshipVenue = config('ministry.sunday_worship_venue');
    $instagramUrl = config('ministry.instagram_url');

    /** @var list<array{title: string, timing: string, details: list<array{text: string, icon: ?string}>}> $events */
    $events = [
        [
            'title' => __('sundayWorshipLabel'),
            'timing' => __('pages/home.everySundayLabel'),
            'details' => array_values(array_filter([
                filled($worshipHours) ? ['text' => $worshipHours, 'icon' => 'fa-regular fa-clock'] : null,
                filled($worshipVenue) ? ['text' => $worshipVenue, 'icon' => 'fa-solid fa-location-dot'] : null,
                // The address sits under the venue's pin; it takes the pin itself only when there is no venue name.
                filled($worshipAddress) ? ['text' => $worshipAddress, 'icon' => filled($worshipVenue) ? null : 'fa-solid fa-location-dot'] : null,
            ])),
        ],
        [
            'title' => __('pages/home.bibleStudyLabel'),
            'timing' => __('pages/home.everyWednesdayLabel'),
            'details' => [['text' => __('pages/home.inMembersHomeLabel'), 'icon' => 'fa-solid fa-location-dot']],
        ],
    ];

    $timeRange = fn (string $start, string $end): string => __('timeRangeLabel', ['start' => $formatTime($start), 'end' => $formatTime($end)]);
    $sherbrookeToday = now('America/Toronto')->startOfDay();
    $christmasDay = \Illuminate\Support\Carbon::parse('2026-12-20', 'America/Toronto');

    /** @var list<array{title: string, date: \Illuminate\Support\Carbon, details: list<array{text: string, icon: ?string}>}> $specialEvents */
    $specialEvents = array_values(array_filter([
        [
            'title' => __('pages/home.christmasWorshipLabel'),
            'date' => $christmasDay,
            'details' => array_values(array_filter([
                ['text' => $timeRange('09:00', '12:00'), 'icon' => 'fa-regular fa-clock'],
                filled($worshipVenue) ? ['text' => $worshipVenue, 'icon' => 'fa-solid fa-location-dot'] : null,
                filled($worshipAddress) ? ['text' => $worshipAddress, 'icon' => filled($worshipVenue) ? null : 'fa-solid fa-location-dot'] : null,
            ])),
        ],
        [
            'title' => __('pages/home.christmasDinnerLabel'),
            'date' => $christmasDay,
            'details' => [
                ['text' => $timeRange('17:00', '20:00'), 'icon' => 'fa-regular fa-clock'],
                ['text' => __('pages/home.inMembersHomeLabel'), 'icon' => 'fa-solid fa-location-dot'],
            ],
        ],
    ], fn (array $event): bool => $event['date']->gte($sherbrookeToday)));
@endphp

<x-layouts::public :description="__('pages/home.descriptionLabel')" :structured-data="\App\Support\StructuredData::homepage()">
    {{-- Hero --}}
    <section class="px-4 pt-12 text-center sm:px-6 sm:pt-16">
        {{-- The size follows the screen width so "SHERBROOKE" and its ellipse fit a 320 px phone. --}}
        <x-ui.heading :level="1" class="font-display! text-[clamp(1.75rem,9vw,4.5rem)]! tracking-wide uppercase">
            <x-ui.ellipse>{{ __('siteTitle') }}</x-ui.ellipse>
        </x-ui.heading>

        <x-ui.tagline class="mt-4">{{ __('pages/home.bibleCenteredMinistryLabel') }}</x-ui.tagline>

        <x-ui.label
            class="mt-6"
            :items="[
                __('pages/home.worshipLabel'),
                __('pages/home.discipleshipLabel'),
                __('pages/home.communityLabel'),
            ]"
            :highlight="__('pages/home.discipleshipLabel')"
        />
    </section>

    <x-ui.illustration-band loading="eager" class="mt-8" />

    {{-- About Our Ministry --}}
    <section aria-labelledby="about-heading" class="mx-auto max-w-6xl px-4 py-16 sm:px-6">
        <div class="text-center">
            <x-ui.heading id="about-heading" underline="brush">{{ __('pages/home.aboutOurMinistryLabel') }}</x-ui.heading>
            <x-ui.prose class="mx-auto mt-6">
                <p>{{ __('pages/home.ministryIntroductionLabel') }}</p>
            </x-ui.prose>
        </div>

        <x-ui.feature-columns class="mt-10">
            <x-ui.feature-column icon="book-open" :title="__('pages/home.bibleStudyLabel')">
                {{ __('pages/home.bibleStudyDescription') }}
            </x-ui.feature-column>
            <x-ui.feature-column icon="user-group" :title="__('pages/home.fellowshipLabel')">
                {{ __('pages/home.fellowshipDescription') }}
            </x-ui.feature-column>
            <x-ui.feature-column :title="__('pages/home.growthLabel')">
                <x-slot:icon><x-ui.icon-sprout /></x-slot:icon>
                {{ __('pages/home.growthDescription') }}
            </x-ui.feature-column>
        </x-ui.feature-columns>

        <div class="mt-10 text-center">
            <x-ui.button href="#what-we-do" arrow>{{ __('seeWhatWeDoLabel') }}</x-ui.button>
        </div>
    </section>

    {{-- What we do --}}
    <section id="what-we-do" aria-labelledby="what-we-do-heading" class="mx-auto max-w-4xl scroll-mt-8 px-4 py-8 sm:px-6">
        <x-ui.heading id="what-we-do-heading" underline="line">{{ __('pages/home.whatWeDoLabel') }}</x-ui.heading>

        <div class="mt-8 flex flex-col gap-6">
            @foreach ($events as $event)
                <x-ui.event-card
                    :number="str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT)"
                    :title="$event['title']"
                    :timing="$event['timing']"
                    :details="$event['details']"
                />
            @endforeach
        </div>

        <div class="mt-10 text-center">
            <x-ui.button :href="route('calendar')" icon="fa-regular fa-calendar" arrow>{{ __('pages/home.viewFullCalendarLabel') }}</x-ui.button>
        </div>
    </section>

    {{-- Events: dated, one-off gatherings, from the owner's flyers --}}
    @if ($specialEvents !== [])
        <section id="events" aria-labelledby="events-heading" class="mx-auto max-w-4xl scroll-mt-8 px-4 py-16 sm:px-6" data-events>
            <x-ui.heading id="events-heading" underline="line">{{ __('pages/home.eventsLabel') }}</x-ui.heading>

            {{-- Nativity drawing from the owner's Christmas flyer, cut out onto a transparent background. --}}
            <img
                src="{{ asset('images/nativity.webp') }}"
                width="601"
                height="264"
                loading="lazy"
                decoding="async"
                alt="{{ __('pages/home.nativityAltLabel') }}"
                class="mx-auto mt-8 h-auto w-full max-w-[30rem]"
            >

            <figure class="mt-6 text-center">
                <blockquote>
                    <x-ui.tagline>{{ __('pages/home.saviorBornVerseLabel') }}</x-ui.tagline>
                </blockquote>
                <figcaption class="mt-1 text-sm tracking-[0.3em] text-muted uppercase">{{ __('pages/home.saviorBornReferenceLabel') }}</figcaption>
            </figure>

            <div class="mt-8 flex flex-col gap-6">
                @foreach ($specialEvents as $event)
                    <x-ui.event-card
                        :number="str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT)"
                        :title="$event['title']"
                        :timing="\Illuminate\Support\Str::ucfirst($event['date']->isoFormat(__('longDateFormat')))"
                        :details="$event['details']"
                    />
                @endforeach
            </div>

            <p class="mt-8 text-center text-lg text-primary-ink italic">{{ __('pages/home.ridesFromBishopsLabel') }}</p>
        </section>
    @endif

    {{-- Media chosen in the gallery (docs/features/05-media-library.md); nothing while there are none --}}
    <x-featured-media />

    {{-- Invitation --}}
    <section aria-labelledby="visit-heading" class="mx-auto max-w-4xl px-4 py-16 text-center sm:px-6">
        <x-ui.heading id="visit-heading">{{ __('pages/home.comeAndSeeLabel') }}</x-ui.heading>
        <x-ui.prose class="mx-auto mt-4">
            <p>
                @if (filled($formattedWorshipTime))
                    {{ __('pages/home.invitationWithTimeLabel', ['time' => $formattedWorshipTime]) }}
                @else
                    {{ __('pages/home.everyoneWelcomeLabel') }}
                @endif
            </p>
        </x-ui.prose>
        @if (filled($instagramUrl))
            <div class="mt-8">
                <x-ui.button variant="secondary" :href="$instagramUrl" icon="fa-brands fa-instagram" rel="noopener">{{ __('followUsOnInstagramLabel') }}</x-ui.button>
            </div>
        @endif
    </section>
</x-layouts::public>
