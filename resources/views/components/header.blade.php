{{--
    Public header: logo, main navigation and language switch. On phones the navigation folds into a menu button
    (a <details> element, so it works without JavaScript); the language switch stays visible.
    The navigation is a placeholder until the site map is decided (docs/features/01-design-system.md, §3).
--}}
@php
    /** @var list<array{label: string, url: string, current: bool}> $navigationItems */
    $navigationItems = [
        ['label' => __('Home'), 'url' => route('home'), 'current' => request()->routeIs('home')],
    ];
    $linkClasses = 'rounded-sm underline-offset-4 hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ink aria-[current=page]:underline aria-[current=page]:decoration-brick aria-[current=page]:decoration-2';
@endphp
<header class="relative border-b border-line">
    <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-x-6 gap-y-3 px-4 py-4 sm:px-6">
        <a href="{{ route('home') }}" class="flex items-center gap-3 rounded-sm focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-ink">
            <x-brand-logo :decorative="true" class="h-10 text-ink" />
            <span class="text-2xl font-semibold tracking-wide">Sherbrooke</span>
        </a>

        <div class="flex items-center gap-4 sm:gap-6">
            <nav aria-label="{{ __('Main navigation') }}" class="hidden md:block">
                <ul class="flex items-center gap-6 text-lg">
                    @foreach ($navigationItems as $item)
                        <li>
                            <a href="{{ $item['url'] }}" @if ($item['current']) aria-current="page" @endif class="{{ $linkClasses }}">{{ $item['label'] }}</a>
                        </li>
                    @endforeach
                </ul>
            </nav>

            <x-language-switch class="text-base [&_a]:rounded-sm [&_a]:underline [&_a]:underline-offset-4 [&_a]:hover:text-ink-soft [&_a]:focus-visible:outline-2 [&_a]:focus-visible:outline-offset-2 [&_a]:focus-visible:outline-ink" />

            <details class="group md:hidden">
                <summary class="flex cursor-pointer list-none items-center gap-2 rounded-full border border-line-strong px-4 py-1.5 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ink [&::-webkit-details-marker]:hidden">
                    <i class="fa-solid fa-bars group-open:hidden" aria-hidden="true"></i>
                    <i class="fa-solid fa-xmark hidden group-open:inline" aria-hidden="true"></i>
                    {{ __('Menu') }}
                </summary>
                <nav aria-label="{{ __('Main navigation') }}" class="absolute inset-x-0 z-40 mt-4 border-y border-line bg-surface shadow-paper">
                    <ul class="mx-auto flex max-w-6xl flex-col px-4 py-2 text-lg sm:px-6">
                        @foreach ($navigationItems as $item)
                            <li>
                                <a href="{{ $item['url'] }}" @if ($item['current']) aria-current="page" @endif class="block py-3 {{ $linkClasses }}">{{ $item['label'] }}</a>
                            </li>
                        @endforeach
                    </ul>
                </nav>
            </details>
        </div>
    </div>
</header>
