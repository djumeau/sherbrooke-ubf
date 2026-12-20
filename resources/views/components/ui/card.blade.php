{{--
    White-paper card on the ivory page (docs/features/01-design-system.md, §3.5).
    - torn: tear the card on all four sides, like deckled paper, as on the event cards.
--}}
@props([
    'torn' => false,
])

@if ($torn)
    {{-- The mask that tears the edges would also cut off a box-shadow, so the shadow sits on this wrapper. --}}
    <div {{ $attributes->class('drop-shadow-[0_2px_4px_rgb(60_48_30_/_0.14)]') }}>
        <div class="paper-torn-sides h-full">
            <div class="paper-torn h-full bg-surface px-6 py-8 sm:px-8">
                {{ $slot }}
            </div>
        </div>
    </div>
@else
    <div {{ $attributes->class('rounded-sm bg-surface p-6 shadow-paper sm:p-8') }}>
        {{ $slot }}
    </div>
@endif
