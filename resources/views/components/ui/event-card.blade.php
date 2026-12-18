{{--
    Numbered torn-paper event card from the owner's events design (docs/features/01-design-system.md, §2).
    Left: sage number with a short dark-red underline, bold serif title. Right, past a fine divider: the timing in
    sage, then smaller lines for dates, hours and place.
    - number: shown as given, e.g. "01".
    - timing: e.g. "Every Wednesday" or "Sunday, December 20".
    - details: lines under the timing (dates, hours, place). Never a private home's address.
    - headingLevel: rank of the title heading, to fit the page's heading order.
--}}
@props([
    'number',
    'title',
    'timing',
    'details' => [],
    'headingLevel' => 3,
])

<article {{ $attributes }}>
    <x-ui.card torn>
        <div class="grid gap-4 sm:grid-cols-[minmax(0,14rem)_minmax(0,1fr)] sm:gap-0">
            <div class="flex items-start gap-4 sm:pe-6">
                <p class="font-display text-3xl leading-none text-primary-ink" aria-hidden="true">
                    {{ $number }}
                    <span class="mt-2 block h-0.5 w-6 bg-brick"></span>
                </p>
                <x-ui.heading :level="$headingLevel" class="text-xl! sm:text-2xl!">{{ $title }}</x-ui.heading>
            </div>

            <div class="border-line sm:border-s sm:ps-6">
                <p class="font-semibold text-primary-ink">{{ $timing }}</p>
                @foreach ($details as $detail)
                    <p class="mt-1 text-sm text-muted">{{ $detail }}</p>
                @endforeach
            </div>
        </div>
    </x-ui.card>
</article>
