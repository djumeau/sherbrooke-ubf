{{--
    Public header: logo, main navigation and language switch. On phones the navigation folds into a menu button
    (a <details> element, so it works without JavaScript); the language switch stays visible.
    The navigation is a placeholder until the site map is decided (docs/features/01-design-system.md, §3).
--}}
@php
    /** @var list<array{label: string, url: string, current: bool}> $navigationItems */
    $navigationItems = [
        ['label' => __('homeLabel'), 'url' => route('home'), 'current' => request()->routeIs('home')],
        ['label' => __('contactLabel'), 'url' => route('contact'), 'current' => request()->routeIs('contact')],
    ];
    $linkClasses = 'rounded-sm underline-offset-4 hover:text-primary-ink focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ink aria-[current=page]:underline aria-[current=page]:decoration-brick aria-[current=page]:decoration-2';
@endphp
<header class="relative border-b border-line">
    {{-- One row at every width: on phones the logo, name and spacing shrink a little so the language switch
         and menu button fit beside them. --}}
    <div class="mx-auto flex max-w-6xl items-center justify-between gap-3 px-4 py-4 sm:gap-6 sm:px-6">
        <a href="{{ route('home') }}" class="flex min-w-0 items-center gap-2 rounded-sm sm:gap-3 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-ink">
            <x-brand-logo :decorative="true" class="h-8 shrink-0 text-ink sm:h-10" />
            <span class="text-xl font-semibold tracking-wide sm:text-2xl">Sherbrooke</span>
        </a>

        <div class="flex shrink-0 items-center gap-2 sm:gap-6">
            <nav aria-label="{{ __('mainNavigationLabel') }}" class="hidden md:block">
                <ul class="flex items-center gap-6 text-lg">
                    @foreach ($navigationItems as $item)
                        <li>
                            <a href="{{ $item['url'] }}" @if ($item['current']) aria-current="page" @endif class="{{ $linkClasses }}">{{ $item['label'] }}</a>
                        </li>
                    @endforeach
                </ul>
            </nav>

            <x-language-switch compact />

            <details class="group md:hidden">
                {{-- Same outlined square as the language switch. The icons sit in spans: Font Awesome's own
                     display rule would otherwise override "hidden" and show both at once. --}}
                <summary class="flex size-10 cursor-pointer list-none items-center justify-center rounded-md border border-current text-base leading-none hover:text-primary-ink focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ink [&::-webkit-details-marker]:hidden">
                    <span class="group-open:hidden" aria-hidden="true"><i class="fa-solid fa-bars"></i></span>
                    <span class="hidden group-open:inline" aria-hidden="true"><i class="fa-solid fa-xmark"></i></span>
                    <span class="sr-only">{{ __('menuLabel') }}</span>
                </summary>
                <nav aria-label="{{ __('mainNavigationLabel') }}" class="absolute inset-x-0 z-40 mt-4 border-y border-line bg-surface shadow-paper">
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
