{{--
    Sunday worship details, in the page language: the day and times, then the venue and its address.
    Each line comes from config/ministry.php and stays hidden until it is filled in; the list itself
    is hidden when nothing is set. Used by the footer and the contact page; extra classes go on the list.
--}}
@php
    $formatTime = fn (?string $time): ?string => filled($time)
        ? \Illuminate\Support\Carbon::createFromFormat('H:i', $time)->isoFormat(__('timeFormat'))
        : null;
    $startTime = $formatTime(config('ministry.sunday_worship_time'));
    $endTime = $formatTime(config('ministry.sunday_worship_end_time'));
    $venue = config('ministry.sunday_worship_venue');
    $streetAddress = config('ministry.sunday_worship_street_address');
    $postalCode = config('ministry.sunday_worship_postal_code');

    $timeLine = match (true) {
        $startTime === null => null,
        $endTime === null => __('everySundayAtTimeLabel', ['time' => $startTime]),
        default => __('everySundayTimeRangeLabel', ['start' => $startTime, 'end' => $endTime]),
    };
    $addressLine = filled($streetAddress)
        ? trim(__('streetAddressLabel', ['street' => $streetAddress, 'postalCode' => $postalCode ?? '']))
        : null;
@endphp

@if ($timeLine !== null || filled($venue) || $addressLine !== null)
    <ul {{ $attributes->class('flex flex-col gap-2') }}>
        @if ($timeLine !== null)
            <li class="flex items-baseline gap-3" data-worship-time>
                <i class="fa-regular fa-clock w-4 shrink-0 text-center text-primary-ink" aria-hidden="true"></i>
                <span>{{ $timeLine }}</span>
            </li>
        @endif
        @if (filled($venue) || $addressLine !== null)
            <li class="flex items-baseline gap-3" data-worship-venue>
                <i class="fa-solid fa-location-dot w-4 shrink-0 text-center text-primary-ink" aria-hidden="true"></i>
                <address class="not-italic">
                    @if (filled($venue))
                        <span class="block font-semibold text-ink">{{ $venue }}</span>
                    @endif
                    @if ($addressLine !== null)
                        <span class="block">{{ $addressLine }}</span>
                    @endif
                </address>
            </li>
        @endif
    </ul>
@endif
