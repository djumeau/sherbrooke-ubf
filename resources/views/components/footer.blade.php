{{--
    Public footer: city, the header's page links, social links, language switch, a discreet sign-in cog, and the
    privacy policy link (Law 25) on its own line at the bottom.
    Sunday worship details are on the homepage and the contact page, not here. Social links come from
    config/ministry.php and are hidden until they are filled in.
    The top edge is torn paper, like the event cards; on wider screens the columns sit in one row, equally spaced.
--}}
@php
    $navigationItems = \App\Support\Navigation::items();
    /** @var list<array{name: string, url: string, icon: string}> $socialLinks */
    $socialLinks = array_values(array_filter([
        ['name' => 'Instagram', 'url' => config('ministry.instagram_url'), 'icon' => 'fa-instagram'],
        ['name' => 'WhatsApp', 'url' => config('ministry.whatsapp_url'), 'icon' => 'fa-whatsapp'],
    ], fn (array $link): bool => filled($link['url'])));
    /** @var array{url: string, label: string} $accountLink */
    $accountLink = auth()->check()
        ? ['url' => route('dashboard'), 'label' => __('dashboardLabel')]
        : ['url' => route('login'), 'label' => __('logInLabel')];
    $linkClasses = 'rounded-sm text-ink hover:text-primary-ink focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ink';
    $navigationLinkClasses = "{$linkClasses} underline-offset-4 aria-[current=page]:underline aria-[current=page]:decoration-brick aria-[current=page]:decoration-2";
@endphp
{{-- The mask that tears the top edge would also cut off a box-shadow, so the shadow sits on the <footer>. --}}
<footer class="mt-16 drop-shadow-[0_-1px_3px_rgb(60_48_30_/_0.14)]">
    <div class="paper-torn-top bg-surface pt-2">
        <div class="mx-auto flex max-w-6xl flex-col gap-8 px-4 py-10 text-muted sm:px-6 md:flex-row md:flex-wrap md:justify-between">
            <div class="flex flex-col gap-2">
                <a href="{{ route('home') }}" class="flex items-center gap-3 self-start rounded-sm text-ink focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-ink">
                    <x-brand-logo :decorative="true" class="h-8" />
                    <span class="text-xl font-semibold tracking-wide">Sherbrooke</span>
                </a>
                <p>{{ __('cityAndProvinceLabel') }}</p>
            </div>

            <nav aria-label="{{ __('footerNavigationLabel') }}">
                <ul class="flex flex-col gap-2">
                    @foreach ($navigationItems as $item)
                        <li>
                            <a href="{{ $item['url'] }}" @if ($item['current']) aria-current="page" @endif class="{{ $navigationLinkClasses }}">{{ $item['label'] }}</a>
                        </li>
                    @endforeach
                </ul>
            </nav>

            @if ($socialLinks !== [])
                <div class="flex flex-col gap-2">
                    <h2 class="font-semibold text-ink">{{ __('followUsLabel') }}</h2>
                    <ul class="flex flex-col gap-2">
                        @foreach ($socialLinks as $link)
                            <li>
                                <a href="{{ $link['url'] }}" rel="noopener" class="inline-flex items-center gap-2 {{ $linkClasses }}">
                                    <i class="fa-brands {{ $link['icon'] }} text-lg" aria-hidden="true"></i>
                                    {{ $link['name'] }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- One row: the language button, then the cog, centred on the same line. The cog leads members to
                 their dashboard and visitors to the sign-in page; its name shows on hover and for screen readers. --}}
            <div class="flex items-center gap-3 self-start">
                <x-language-switch compact class="text-ink" />
                <a href="{{ $accountLink['url'] }}" class="inline-flex size-10 items-center justify-center {{ $linkClasses }}" title="{{ $accountLink['label'] }}">
                    <i class="fa-solid fa-gear text-lg" aria-hidden="true"></i>
                    <span class="sr-only">{{ $accountLink['label'] }}</span>
                </a>
            </div>
        </div>

        {{-- Legal line: the Law 25 privacy policy, on every public page. --}}
        <div class="mx-auto max-w-6xl px-4 pb-8 text-sm sm:px-6">
            <a href="{{ route('privacy') }}" @if (request()->routeIs('privacy')) aria-current="page" @endif class="{{ $navigationLinkClasses }}">{{ __('privacyPolicyLabel') }}</a>
        </div>
    </div>
</footer>
